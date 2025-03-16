<?php

namespace App\Http\Controllers\Site;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\WithdrawRequestUserRequest;
use App\Models\CreatorWallet;
use App\Models\Order;
use App\Models\Setting;
use App\Models\UserWallet;
use App\Models\WithdrawRequestUser;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = UserWallet::where('user_id', auth()->id())->first();
        $withdraw_requests = WithdrawRequestUser::where('user_id', auth()->id())->paginate(10);
        $countries = include database_path('init_data/country.php');
        $settings = (new SettingsHelper)->getAllSettings();

        return view('front.wallet.user_wallet', compact('countries','settings', 'wallet', 'withdraw_requests'));

    }

    public function showPayment(Request $request)
    {
        return response()
            ->view('front.wallet.payment')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, proxy-revalidate')
            ->header('Expires', '0');
    }

    public function processPaymentDeposit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'amount' => 'required|numeric|min:10',
        ]);

        $stripe_key = Setting::where('key', 'STRIPE_KEY')->first() ?? config('services.stripe.key');
        $stripe_secret = Setting::where('key', 'STRIPE_SECRET')->first() ?? config('services.stripe.secret');
        try {
            Stripe::setApiKey($stripe_secret->value);

            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount * 100, // Convert to cents
                'currency' => 'usd',
                'receipt_email' => $request->email,
            ]);

            return response()->json(['clientSecret' => $paymentIntent->client_secret]);
        } catch (\Stripe\Exception\CardException $e) {
            // Handle card errors specifically
            return response()->json(['error' => $e->getError()->message], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to process payment. Please try again.'], 500);
        }
    }

    public function updateDepositStatus(Request $request)
    {
        try {
            $status = $request->status;
            $transactionId = $request->transaction_id;
            $amount = $request->amount;

            if ($status !== 'succeeded') {
                return response()->json(['error' => 'حدث خطأ اثناء عملية الدفع'], 400);
            }

            $data = WithdrawRequestUser::create([
                'user_id' => auth()->id(),
                'amount' => $amount,
                'transaction_num' => $transactionId,
                'payment_status' => $status,
                'deposit' => true,
            ]);

            $userWallet = UserWallet::firstOrCreate(
                ['user_id' => auth()->id()],
                ['amount' => 0]
            );

            $userWallet->increment('amount', $data->amount);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'حدث خطأ اثناء عملية الدفع'], 500);
        }
    }


    public function withdrawRequestUser(WithdrawRequestUserRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['user_type'] = auth()->user()->type;
        $data['status'] = 'pending';
        if ($request->withdraw_type == 'spaceRemit') {
            $data['amount'] = $request->amount1;
            unset($data['amount1']);
        } elseif ($request->withdraw_type == 'cryptocurrencies') {
            $data['amount'] = $request->amount2;
            unset($data['amount2']);
        }
        $withdraw_request = WithdrawRequestUser::where('user_id', auth()->id())->where('status', 'pending')->first();
        $wallet = auth()->user()->type == 'client'
            ? UserWallet::where('user_id', auth()->id())->first()
            : CreatorWallet::where('user_id', auth()->id())->first();

        // Check wallet balance
        if (!$withdraw_request) {

            if ($wallet && $wallet->amount >= $data['amount']) {
                WithdrawRequestUser::create($data);
                return redirect()->back()->with('success_modal', true);
            }
            return redirect()->back()->with('error', 'رصيدك لا يكفي في المحفظه');

        }

        return redirect()->back()->with('error', 'لديك بالفعل طلب سحب قيد الانتظار');

    }


}
