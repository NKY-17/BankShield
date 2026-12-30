<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountOpeningApplication;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AccountOpeningController extends Controller
{
    // Display the public application form.
    public function create()
    {
        return view('account-opening.create');
    }

    // Submit a new account opening application.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:Male,Female,Other',
            'city' => 'required|string|max:100',
            'occupation' => 'required|string|max:150',
            'address' => 'required|string|max:1000',
            'account_type' => 'required|in:savings,current',
            'nid_number' => [
                'required',
                'regex:/^(?:[0-9]{10}|[0-9]{13}|[0-9]{17})$/',
            ],
            'nid_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nid_back' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $frontPath = null;
        $backPath = null;

        try {
            $frontPath = $request->file('nid_front')
                ->store('account-opening/nid', 'local');

            $backPath = $request->file('nid_back')
                ->store('account-opening/nid', 'local');

            $plainToken = Str::random(64);

            DB::transaction(function () use (
                $validated,
                $frontPath,
                $backPath,
                $plainToken
            ) {
                do {
                    $applicationNumber = 'BS-'
                        . now()->format('Ymd')
                        . '-' . Str::upper(Str::random(8));
                } while (
                    AccountOpeningApplication::where(
                        'application_number',
                        $applicationNumber
                    )->exists()
                );

                AccountOpeningApplication::create([
                    'application_number' => $applicationNumber,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'city' => $validated['city'],
                    'occupation' => $validated['occupation'],
                    'address' => $validated['address'],
                    'account_type' => $validated['account_type'],
                    'nid_number' => $validated['nid_number'],
                    'nid_front_path' => $frontPath,
                    'nid_back_path' => $backPath,
                    'status' => 'pending',
                    'kyc_status' => 'pending',
                    'tracking_token' => hash('sha256', $plainToken),
                ]);
            });

            return redirect()->route('account-opening.track', [
                'tracking_token' => $plainToken,
            ]);

        } catch (Throwable $e) {
            if ($frontPath) {
                Storage::disk('local')->delete($frontPath);
            }

            if ($backPath) {
                Storage::disk('local')->delete($backPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'We could not submit your application. Please try again.'
                );
        }
    }

    // Display application status using its secure tracking token.
    public function track(string $tracking_token)
    {
        $application = AccountOpeningApplication::where(
            'tracking_token',
            hash('sha256', $tracking_token)
        )->first();

        if (!$application) {
            abort(404, 'Application not found.');
        }

        return view('account-opening.track', compact('application'));
    }

    // Display all applications for staff.
    public function staffIndex()
    {
        $applications = AccountOpeningApplication::latest()
            ->paginate(15);

        return view(
            'account-opening.staff.index',
            compact('applications')
        );
    }

    // Display one application for staff review.
    public function staffShow($id)
    {
        $application = AccountOpeningApplication::with([
            'reviewer',
            'customer.user',
        ])->findOrFail($id);

        return view(
            'account-opening.staff.show',
            compact('application')
        );
    }

    // Schedule a Google Meet video KYC session.
    public function scheduleMeeting(Request $request, $id)
    {
        $validated = $request->validate([
            'meeting_link' => [
                'required',
                'url',
                function ($attribute, $value, $fail) {
                    $parts = parse_url($value);

                    if (
                        !is_array($parts)
                        || ($parts['scheme'] ?? '') !== 'https'
                        || ($parts['host'] ?? '') !== 'meet.google.com'
                    ) {
                        $fail('Please provide a valid Google Meet HTTPS link.');
                    }
                },
            ],
            'meeting_scheduled_at' => 'required|date|after:now',
        ]);

        $application = AccountOpeningApplication::findOrFail($id);

        if (in_array($application->status, ['approved', 'rejected'])) {
            throw ValidationException::withMessages([
                'meeting_link' => 'This application has already been finalized.',
            ]);
        }

        $application->update([
            'meeting_link' => $validated['meeting_link'],
            'meeting_scheduled_at' => $validated['meeting_scheduled_at'],
            'status' => 'under_review',
        ]);

        try {
            Mail::raw(
                "Dear {$application->first_name},\n\n"
                . "Your BankShield video KYC session has been scheduled.\n\n"
                . "Date and time: "
                . $application->meeting_scheduled_at->format('d M Y, h:i A')
                . "\nGoogle Meet link: {$application->meeting_link}\n\n"
                . "Please join the meeting with your original NID.\n\n"
                . "BankShield Team",
                function ($message) use ($application) {
                    $message->to($application->email)
                        ->subject('BankShield Video KYC Appointment');
                }
            );

            return back()->with(
                'success',
                'Meeting scheduled and email sent to the applicant.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'warning',
                'Meeting saved, but the email could not be sent. Please check mail configuration.'
            );
        }
    }

    // Download an applicant's private NID document.
    public function downloadNid($id, string $side)
    {
        if (!in_array($side, ['front', 'back'])) {
            abort(404);
        }

        $application = AccountOpeningApplication::findOrFail($id);

        $path = $side === 'front'
            ? $application->nid_front_path
            : $application->nid_back_path;

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'NID document not found.');
        }

        return Storage::disk('local')->download($path);
    }

    // Record the staff member's manual KYC decision.
    public function updateKyc(Request $request, $id)
    {
        $validated = $request->validate([
            'kyc_status' => 'required|in:verified,failed',
            'verification_notes' => 'nullable|string|max:2000',
        ]);

        $application = AccountOpeningApplication::findOrFail($id);

        if (in_array($application->status, ['approved', 'rejected'])) {
            throw ValidationException::withMessages([
                'kyc_status' => 'This application has already been finalized.',
            ]);
        }

        if (
            !$application->meeting_link
            || !$application->meeting_scheduled_at
        ) {
            throw ValidationException::withMessages([
                'kyc_status' => 'Schedule a video KYC meeting first.',
            ]);
        }

        $application->update([
            'kyc_status' => $validated['kyc_status'],
            'verification_notes' => $validated['verification_notes'] ?? null,
            'status' => 'under_review',
        ]);

        return back()->with('success', 'KYC decision saved successfully.');
    }

    // Approve an application and create its customer and bank account.
    public function approve($id)
    {
        $result = DB::transaction(function () use ($id) {
            $application = AccountOpeningApplication::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($application->status, ['approved', 'rejected'])) {
                throw ValidationException::withMessages([
                    'application' => 'This application has already been finalized.',
                ]);
            }

            if ($application->kyc_status !== 'verified') {
                throw ValidationException::withMessages([
                    'application' => 'KYC must be verified before approval.',
                ]);
            }

            if ($application->customer_id || $application->account_id) {
                throw ValidationException::withMessages([
                    'application' => 'Customer or account records already exist for this application.',
                ]);
            }

            if (
                User::where('email', $application->email)->exists()
                || Customer::where('email', $application->email)->exists()
            ) {
                throw ValidationException::withMessages([
                    'application' => 'This email already belongs to an existing user or customer.',
                ]);
            }

            // User model automatically hashes this temporary password.
            $temporaryPassword = Str::random(64);

            $user = User::create([
                'name' => $application->first_name . ' ' . $application->last_name,
                'email' => $application->email,
                'password' => $temporaryPassword,
                'role' => 'customer',
            ]);

            do {
                $customerNumber = 'CUS' . Str::upper(Str::random(12));
            } while (
                Customer::where('customer_number', $customerNumber)->exists()
            );

            $customer = Customer::create([
                'customer_number' => $customerNumber,
                'user_id' => $user->id,
                'first_name' => $application->first_name,
                'last_name' => $application->last_name,
                'email' => $application->email,
                'phone' => $application->phone,
                'date_of_birth' => $application->date_of_birth,
                'gender' => $application->gender,
                'address' => $application->address,
                'city' => $application->city,
                'occupation' => $application->occupation,
                'status' => 'active',
                'created_by' => auth()->id(),
            ]);

            do {
                $accountNumber = 'BS'
                    . now()->format('Ymd')
                    . Str::upper(Str::random(10));
            } while (
                Account::where('account_number', $accountNumber)->exists()
            );

            $account = Account::create([
                'customer_id' => $customer->id,
                'account_number' => $accountNumber,
                'account_type' => $application->account_type,
                'balance' => 0,
                'status' => 'active',
                'opened_at' => now()->toDateString(),
            ]);

            $application->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'customer_id' => $customer->id,
                'account_id' => $account->id,
            ]);

            return [
                'application' => $application,
                'user' => $user,
            ];
        });

        // Send the password setup link after the database transaction commits.
        try {
            $token = Password::createToken($result['user']);

            $setupLink = route('account-opening.password.show', [
                'token' => $token,
                'email' => $result['user']->email,
            ]);

            Mail::raw(
                "Dear {$result['application']->first_name},\n\n"
                . "Your BankShield account application has been approved.\n\n"
                . "Please use the secure link below to create your customer login password:\n\n"
                . $setupLink
                . "\n\nThis link expires according to BankShield's password setup policy.\n\n"
                . "BankShield Team",
                function ($message) use ($result) {
                    $message->to($result['user']->email)
                        ->subject('BankShield Account Approved - Set Your Password');
                }
            );

            return redirect()
                ->route('staff.account-opening.show', $id)
                ->with('success', 'Application approved. Customer and account created. Password setup email sent.');

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('staff.account-opening.show', $id)
                ->with('warning', 'Application approved and account created, but the password setup email could not be sent. Please arrange a secure resend.');
        }
    }

    // Resend the password setup link for an approved applicant.
    public function resendPasswordSetup($id)
    {
        $application = AccountOpeningApplication::with('customer.user')
            ->findOrFail($id);

        if ($application->status !== 'approved') {
            throw ValidationException::withMessages([
                'application' => 'Only approved applications can receive a password setup link.',
            ]);
        }

        $user = $application->customer?->user;

        if (!$user) {
            throw ValidationException::withMessages([
                'application' => 'The customer login account could not be found.',
            ]);
        }

        if ($user->email_verified_at !== null) {
            throw ValidationException::withMessages([
                'application' => 'The applicant has already completed password setup.',
            ]);
        }

        try {
            $token = Password::createToken($user);

            $setupLink = route('account-opening.password.show', [
                'token' => $token,
                'email' => $user->email,
            ]);

            Mail::raw(
                "Dear {$application->first_name},\\n\\n"
                . "Your BankShield account has been approved.\\n\\n"
                . "Use this secure link to create your customer login password:\\n\\n"
                . $setupLink
                . "\\n\\nThis link expires according to BankShield's password setup policy.\\n\\n"
                . "BankShield Team",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('BankShield Password Setup Link');
                }
            );

            return back()->with(
                'success',
                'A new password setup link has been sent to the applicant.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'warning',
                'The password setup email could not be sent. Please check the mail configuration and try again.'
            );
        }
    }

    // Reject an application with a recorded reason.
    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $application = AccountOpeningApplication::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($application->status, ['approved', 'rejected'])) {
                throw ValidationException::withMessages([
                    'application' => 'This application has already been finalized.',
                ]);
            }

            $application->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('staff.account-opening.show', $id)
            ->with('success', 'Application rejected successfully.');
    }
}
