<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Creator;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\CreateOrder;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function showPaymentForm(Request $request)
    {
        $order = Order::find($request->order);
        $creator = Creator::where('user_id', $order->creator->id)->first();
        if ($order) {
            return response()
                ->view('front.order.payment', compact('order','creator'))
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, proxy-revalidate')
                ->header('Expires', '0');
        }
        return redirect()->back();
    }


    public function processPayment(Request $request)
    {
        $stripe_key = Setting::where('key', 'STRIPE_KEY')->first() ?? config('services.stripe.key');
        $stripe_secret = Setting::where('key', 'STRIPE_SECRET')->first()?? config('services.stripe.secret');

        $request->validate([
            'price' => 'required|integer|min:1',
            'order_id' => 'required|exists:orders,id',
            'email' => 'required|email', // Validate the email
        ]);

        Stripe::setApiKey($stripe_secret->value);
        $order = Order::find($request->order_id);
        if ($order->payment_status === 'succeeded') {
            return response()->json(['error' => 'This order has already been paid.'], 400);
        }
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->price,
                'currency' => 'usd',
                'metadata' => [
                    'order_id' => $order->id,
                ],
                'receipt_email' => $request->email, // Send a receipt to the email
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    public function updateOrderStatus(Request $request)
    {
        $order = Order::find($request->order_id);
        if ($order && $order->payment_status == null) {
            $order->payment_status = $request->status;
            $order->transaction_num = $request->transaction_id;
            $order->save();
            $unpaid_orders = Order::where('payment_status', null)->get();
            foreach ($unpaid_orders as $unpaid_order) {
                $unpaid_order->delete();
            }
            $creator_phone = str_replace(' ','',ltrim($order->creator->phone, '+'));
            $user_phone = str_replace(' ','',ltrim($order->user->phone, '+'));
            $createOrder_creator = Setting::where('key', 'createOrder_creator')->first();
            $createOrder_user = Setting::where('key', 'createOrder_user')->first();
            try {
                WhatsappService::sendMessage($creator_phone, $createOrder_creator->value . $order->user->name);
                WhatsappService::sendMessage($user_phone, $createOrder_user->value . $order->creator->name);

            } catch (\Exception $e) {
                //
//                return redirect()->back()->with('error', 'حدث خطأ ما');
            }

            $creator = User::find($order->creator->id);
            $creator->notify(new CreateOrder($order, $createOrder_user));
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Order not found']);
    }

    public function deleteOrder(Request $request)
    {
        $orderId = $request->input('order_id');

        $order = Order::find($orderId);
        if ($order) {
            $order->delete();
            return response()->json(['success' => true, 'message' => 'Order deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }
    }


}
