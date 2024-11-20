<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Http\Resources\Site\OrderResource;
use App\Http\Resources\UserResource;
use App\Models\Creator;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\CancelOrder;
use App\Notifications\CreateOrder;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class OrderController extends Controller
{
    public function orderPage($creator_id)
    {
        $creator = Creator::find($creator_id);
        return view('front.order.order_request', compact('creator'));
    }

    public function storeOrder(StoreOrderRequest $request, Order $order)
    {

        $data = $request->validated();
        $add_video_to_creator = $request->has('add_video_to_creator') ? true : false;

        $order->fill(Arr::except($data, ['product_file', 'product_logo', 'creator_id']));
        $order->user_id = auth()->id();
        $order->creator_id = $data['creator_id'];
        $order->status = Order::NEW;
        $order->add_video_to_creator = $add_video_to_creator;
        $order->save();

        $delivered_time = Setting::where('key', 'delivered_time')->first();
        $delivered_days = $delivered_time?->value;
        $delivered_days = $delivered_days ? $delivered_days . ' days' : '0 days';
        $order->delivery_date = Carbon::parse($order->created_at)->add($delivered_days);
        $order->save();

        if ($request->hasFile('product_file') && $request->file('product_file')->isValid()) {
            // Copy the file to a custom temp directory
            $tempPath = $request->file('product_file')->store('temp_files');
            $file = $order->addMedia(storage_path('app/' . $tempPath))->toMediaCollection('product_file');
            $order->update(['product_file' => $file->id . '/' . $file->file_name]);
        }

        if ($request->hasFile('product_logo') && $request->file('product_logo')->isValid()) {
            $tempPath = $request->file('product_logo')->store('temp_files');
            $image = $order->addMedia(storage_path('app/' . $tempPath))->toMediaCollection('product_logo');
            $order->update(['product_logo' => $image->id . '/' . $image->file_name]);
        }

        $creator = User::find($request->creator_id);
        $creator->notify(new CreateOrder ($order));
        return redirect()->route('payment',['order'=>$order->id]);
    }


    public function allOrders()
    {
        $current_orders=Order::wherein('status',[Order::NEW , Order::CREATING , Order::EDITING])->orderBy('created_at','desc')->paginate('5');
        $last_orders=Order::wherein('status',[Order::DELIVERED , Order::DECLINED, Order::CANCELED])->orderBy('created_at','desc')->paginate('5');
        $count=count($current_orders) + count($last_orders);

        return view('front.order.all_orders',compact('current_orders','last_orders','current_orders','count'));

    }

    public function declineOrder($order_id)
    {
        $order=Order::find($order_id);
        $order->status=Order::CANCELED;
        $order->save();

        $creator=User::find($order->creator->id);
        $creator->notify(new CancelOrder($order));

        $phone= ltrim($creator->phone, '+');
        WhatsappService::sendMessage($phone,'لقد قام '. $order->user->name . 'بإلغاء الطلب المقدم من منصة vidlx');
        return redirect()->back();
    }


    public function showOrder($order_id)
    {
        $order=Order::find($order_id);
        return view('front.order.order_details',compact('order'));
    }
}


