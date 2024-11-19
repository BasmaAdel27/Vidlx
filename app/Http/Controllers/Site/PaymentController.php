<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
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
       $order=Order::find($request->order);
        return response()
            ->view('front.order.payment', compact('order'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, proxy-revalidate')
            ->header('Expires', '0');    }



    public function processPayment(Request $request)
    {
        $request->validate([
            'price' => 'required|integer|min:1',
            'order_id' => 'required|exists:orders,id',
            'email' => 'required|email', // Validate the email
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));
        $order=Order::find($request->order_id);
        if ($order->payment_status === 'succeeded') {
            return response()->json(['error' => 'This order has already been paid.'], 400);
        }
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' =>$request->price,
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
            $order->transaction_num=$request->transaction_id;
            $order->save();

        $creator_phone= ltrim($order->creator->phone, '+');
        $user_phone= ltrim($order->user->phone, '+');
        WhatsappService::sendMessage($creator_phone,'لقد قام '. $order->user->name . 'بتقديم طلب خدمه منك من منصة vidlx برجاء متابعة الطلب ');
        WhatsappService::sendMessage($user_phone,'تم تقديم الطلب لصانع المحتوى '. $order->creator->name . 'من منصة vidlx برجاء الانتظار حتى بتم فحص الطلب والعمل عليه ');

        $creator=User::find($order->creator->id);
        $creator->notify(new CreateOrder($order));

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
