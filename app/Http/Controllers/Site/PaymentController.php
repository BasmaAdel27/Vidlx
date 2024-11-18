<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function showPaymentForm(Request $request)
    {
       $order=Order::find($request->order);
        return view('front.order.payment',compact('order'));
    }



    public function processPayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $order=Order::find($request->order_id);
        if ($order->payment_status === 'succeeded') {
            return response()->json(['error' => 'This order has already been paid.'], 400);
        }
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' =>$request->price,
                'currency' => 'usd',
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

        $phone= ltrim($order->user->phone, '+');
        WhatsappService::sendMessage($phone,'لقد قام '. $order->user->name . 'بطلب الخدمه منك ');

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
