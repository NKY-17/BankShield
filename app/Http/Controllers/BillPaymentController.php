<?php

namespace App\Http\Controllers;

use App\Models\Biller;
use App\Models\BillPayment;
use App\Models\MobileRecharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillPaymentController extends Controller
{
    // Display bill payment form
    public function showBillPaymentForm()
    {
        $billers = Biller::where('is_active', true)
            ->orderBy('biller_name')
            ->get();

        return view('bill-payments.create', compact('billers'));
    }

    // Process utility bill payment
    public function processBillPayment(Request $request)
    {
        $data = $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'account_number' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1|max:1000000',
            'billing_month' => [
                'required',
                'date_format:Y-m',
            ],
        ]);

        $biller = Biller::where('id', $data['biller_id'])
            ->where('is_active', true)
            ->first();

        if (!$biller) {
            return back()
                ->withErrors(['biller_id' => 'Selected biller is unavailable.'])
                ->withInput();
        }

        try {
            $payment = DB::transaction(function () use ($data, $biller, $request) {

                $billPayment = new BillPayment([
                    'user_id' => $request->user()->id,
                    'biller_id' => $biller->id,
                    'account_number' => $data['account_number'],
                    'amount' => $data['amount'],
                    'billing_month' => $data['billing_month'],
                    'status' => 'pending',
                ]);

                $billPayment->setRelation('biller', $biller);

                if (!$billPayment->validateBill()) {
                    throw new \Exception('Bill validation failed.');
                }

                // Demo payment processing
                $billPayment->status = 'successful';
                $billPayment->payment_date = now();

                $billPayment->save();

                return $billPayment;
            });

            return redirect()->back()->with(
                'success',
                'Bill payment completed successfully! Payment ID: ' . $payment->id
            );

        } catch (\Exception $e) {

            return back()->withErrors([
                'payment' => 'Unable to process bill payment. Please try again.'
            ])->withInput();
        }
    }

    // Display mobile recharge form
    public function showRechargeForm()
    {
        return view('mobile-recharges.create');
    }

    // Process mobile recharge
    public function processRecharge(Request $request)
    {
        $data = $request->validate([
            'mobile_number' => [
                'required',
                'regex:/^01[3-9][0-9]{8}$/',
            ],
            'operator' => 'required|in:Grameenphone,Robi,Banglalink,Airtel,Teletalk',
            'amount' => 'required|numeric|min:10|max:10000',
        ]);

        try {
            $recharge = DB::transaction(function () use ($data, $request) {

                $mobileRecharge = new MobileRecharge([
                    'user_id' => $request->user()->id,
                    'mobile_number' => $data['mobile_number'],
                    'operator' => $data['operator'],
                    'amount' => $data['amount'],
                    'status' => 'pending',
                ]);

                if (!$mobileRecharge->processRecharge()) {
                    throw new \Exception('Recharge validation failed.');
                }

                // Demo recharge processing
                $mobileRecharge->status = 'successful';
                $mobileRecharge->recharge_date = now();

                $mobileRecharge->save();

                return $mobileRecharge;
            });

            return redirect()->back()->with(
                'success',
                'Mobile recharge completed successfully! Recharge ID: ' . $recharge->id
            );

        } catch (\Exception $e) {

            return back()->withErrors([
                'recharge' => 'Unable to process recharge. Please try again.'
            ])->withInput();
        }
    }
}
