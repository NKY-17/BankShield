<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\LoanApplication;
use App\Models\LoanDocument;
use App\Models\LoanRepayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    // Customer: View own loan applications
    public function index()
    {
        $customer = auth()->user()->customer;

        $applications = LoanApplication::with([
            'account',
            'documents',
            'repayments',
        ])
            ->where('customer_id', $customer->id)
            ->latest()
            ->get();

        return view('loan-applications.index', compact('applications'));
    }

    // Customer: View a single loan application
    public function show($id)
    {
        $customer = auth()->user()->customer;

        $application = LoanApplication::with([
            'account',
            'documents',
            'repayments',
            'reviewer',
        ])
            ->where('customer_id', $customer->id)
            ->findOrFail($id);

        return view('loan-applications.show', compact('application'));
    }

    // Customer: Display loan application form
    public function create()
    {
        $customer = auth()->user()->customer;

        $accounts = Account::where('customer_id', $customer->id)
            ->where('status', 'active')
            ->get();

        return view('loan-applications.create', compact('accounts'));
    }

    // Customer: Submit a loan application
    public function store(Request $request)
    {
        $customer = auth()->user()->customer;

        $validated = $request->validate([
            'account_id' => [
                'required',
                Rule::exists('accounts', 'id')
                    ->where('customer_id', $customer->id)
                    ->where('status', 'active'),
            ],
            'loan_type' => [
                'required',
                Rule::in(['personal', 'education', 'home', 'business']),
            ],
            'requested_amount' => [
                'required',
                'numeric',
                'min:1000',
                'max:100000000',
            ],
            'duration_months' => [
                'required',
                'integer',
                Rule::in([6, 12, 18, 24, 36, 48, 60]),
            ],
            'purpose' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
            'documents' => [
                'nullable',
                'array',
                'max:5',
            ],
            'documents.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        DB::transaction(function () use ($request, $customer, $validated) {

            $application = LoanApplication::create([
                'customer_id' => $customer->id,
                'account_id' => $validated['account_id'],
                'application_number' => 'LN-' . Str::upper(Str::random(12)),
                'loan_type' => $validated['loan_type'],
                'requested_amount' => $validated['requested_amount'],
                'duration_months' => $validated['duration_months'],
                'purpose' => $validated['purpose'],
                'status' => 'pending',
            ]);

            foreach ($request->file('documents', []) as $file) {

                $filePath = $file->store('loan-documents', 'local');

                if (!$filePath) {
                    throw new \RuntimeException(
                        'Unable to store the uploaded document.'
                    );
                }

                LoanDocument::create([
                    'loan_application_id' => $application->id,
                    'document_type' => 'Supporting Document',
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                ]);
            }
        });

        return redirect()
            ->route('loan-applications.index')
            ->with('success', 'Your loan application has been submitted successfully.');
    }

    // Staff: View all loan applications
    public function staffIndex()
    {
        $applications = LoanApplication::with([
            'customer',
            'account',
            'reviewer',
        ])
            ->latest()
            ->get();

        return view('staff.loan-applications.index', compact('applications'));
    }

    // Staff: View a loan application for review
    public function staffShow($id)
    {
        $application = LoanApplication::with([
            'customer',
            'account',
            'documents',
            'repayments',
            'reviewer',
        ])->findOrFail($id);

        return view('staff.loan-applications.show', compact('application'));
    }

    // Staff: Approve a pending loan and generate EMI schedule
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'approved_amount' => [
                'required',
                'numeric',
                'gt:0',
                'lte:100000000',
            ],
            'annual_interest_rate' => [
                'required',
                'numeric',
                'gt:0',
                'lte:100',
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            $application = LoanApplication::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($application->status !== 'pending') {
                abort(422, 'This loan application has already been reviewed.');
            }

            if (
                (float) $validated['approved_amount'] >
                (float) $application->requested_amount
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'approved_amount' => 'The approved amount cannot exceed the requested amount.',
                ]);
            }

            $application->update([
                'status' => 'approved',
                'approved_amount' => $validated['approved_amount'],
                'annual_interest_rate' => $validated['annual_interest_rate'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            $this->generateRepaymentSchedule($application);
        });

        return redirect()
            ->route('staff.loan-applications.show', $id)
            ->with('success', 'Loan application approved and repayment schedule generated.');
    }

    // Staff: Reject a pending loan
    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            $application = LoanApplication::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($application->status !== 'pending') {
                abort(422, 'This loan application has already been reviewed.');
            }

            $application->update([
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);
        });

        return redirect()
            ->route('staff.loan-applications.show', $id)
            ->with('success', 'Loan application rejected.');
    }

    // Generate monthly reducing-balance EMI schedule
    private function generateRepaymentSchedule(LoanApplication $application)
    {
        $principal = (float) $application->approved_amount;
        $annualRate = (float) $application->annual_interest_rate;
        $monthlyRate = $annualRate / 1200;
        $months = (int) $application->duration_months;

        if ($monthlyRate > 0) {
            $factor = pow(1 + $monthlyRate, $months);

            $emi = $principal *
                $monthlyRate *
                $factor /
                ($factor - 1);
        } else {
            $emi = $principal / $months;
        }

        $emi = round($emi, 2);
        $remainingBalance = $principal;
        $startDate = now();

        for ($month = 1; $month <= $months; $month++) {

            $interest = round(
                $remainingBalance * $monthlyRate,
                2
            );

            $principalPayment = round($emi - $interest, 2);

            // Adjust the final installment to clear the remaining balance
            if ($month === $months) {
                $principalPayment = round($remainingBalance, 2);
            }

            $installmentAmount = round(
                $principalPayment + $interest,
                2
            );

            LoanRepayment::create([
                'loan_application_id' => $application->id,
                'installment_number' => $month,
                'due_date' => $startDate->copy()->addMonthsNoOverflow($month)->toDateString(),
                'principal_amount' => $principalPayment,
                'interest_amount' => $interest,
                'emi_amount' => $installmentAmount,
                'paid_amount' => 0,
                'status' => 'pending',
            ]);

            $remainingBalance = round(
                $remainingBalance - $principalPayment,
                2
            );
        }
    }
    // Download a loan document securely
public function downloadDocument($id)
{
    $document = LoanDocument::with('loanApplication')
        ->findOrFail($id);

    $user = auth()->user();
    $application = $document->loanApplication;

    // Customers can only download documents from their own applications
    if ($user->role === 'customer') {
        $customer = $user->customer;

        if (!$customer || $application->customer_id !== $customer->id) {
            abort(403, 'You are not authorized to download this document.');
        }
    }

    // Only customers, staff, and admins may download documents
    elseif (!in_array($user->role, ['staff', 'admin'])) {
        abort(403, 'You are not authorized to download this document.');
    }

    $disk = Storage::disk('local');

    if (!$disk->exists($document->file_path)) {
        abort(404, 'Document file not found.');
    }

    return $disk->download(
        $document->file_path,
        $document->original_name
    );
}
}
