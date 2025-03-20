<?php

namespace App\Http\Controllers\Site;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Http\Resources\Site\OrderResource;
use App\Http\Resources\UserResource;
use App\Models\Creator;
use App\Models\CreatorWallet;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserWallet;
use App\Notifications\CancelOrder;
use App\Notifications\CreateOrder;
use App\Notifications\ModificationVideo;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function orderPage($creator_id)
    {
        $creator = Creator::find($creator_id);
        $settings = (new SettingsHelper)->getAllSettings();
        return view('front.order.order_request', compact('creator','settings'));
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

        if ($request->hasFile('product_file')) {
            if ($request->removed_images) {
                $removedIds = json_decode($request->removed_images, true);
                foreach ($removedIds as $id) {
                    $order->media()->find($id)?->delete();
                }
            }
            // Upload New Images
            if ($request->hasFile('product_file')) {
                foreach ($request->file('product_file') as $file) {
                    $order->addMedia($file)->toMediaCollection('product_file');
                }
            }
        }

        if ($request->hasFile('product_logo') && $request->file('product_logo')->isValid()) {
            $tempPath = $request->file('product_logo')->store('temp_files');
            $image = $order->addMedia(storage_path('app/' . $tempPath))->toMediaCollection('product_logo');
            $order->update(['product_logo' => $image->id . '/' . $image->file_name]);
        }

        if ($order->payment_method_type == 'payment') {
            return redirect()->route('payment', ['order' => $order->id]);
        }
        return redirect()->route('show.wallet', ['order' => $order->id]);

    }


    public function allOrders()
    {
        $current_orders = Order::where('user_id', auth()->id())
            ->where('payment_status', 'succeeded')->wherein('status', [Order::NEW, Order::CREATING, Order::EDITING, Order::DELIVERED])->orderBy('created_at', 'desc')->paginate('5');
        $last_orders = Order::where('user_id', auth()->id())
            ->where('payment_status', 'succeeded')->wherein('status', [Order::DECLINED, Order::CANCELED, Order::COMPLETED])->orderBy('created_at', 'desc')->paginate('5');
        $count = count($current_orders) + count($last_orders);
        $settings = (new SettingsHelper)->getAllSettings();

        return view('front.order.all_orders', compact('current_orders','settings', 'last_orders', 'current_orders', 'count'));

    }

    public function declineOrder($order_id)
    {
        $order = Order::find($order_id);
        $order->status = Order::CANCELED;
        $order->save();
        $user_wallet = UserWallet::where('user_id', $order->user_id)->first();
        if ($user_wallet) {
            $user_wallet->amount += $order->creator->creator->price;
            $user_wallet->save();
        } else {
            UserWallet::create([
                'user_id' => $order->user_id,
                'amount' => $order->creator->price
            ]);
        }
        $creator = User::find($order->creator->id);
        $cancelOrder_msg=Setting::where('key','cancelOrder_message')->first();
        $creator->notify(new CancelOrder($order,$cancelOrder_msg));

        $phone = str_replace(' ','',ltrim($creator->phone, '+'));
        try {
            WhatsappService::sendMessage($phone,  $cancelOrder_msg->value . $order->user->name);

        }catch (\Exception $exception){
//            return redirect()->back()->with('error', 'حدث خطأ ما');

        }
        return redirect()->back();
    }


    public function showOrder($order_id)
    {
        $order = Order::find($order_id);
        $settings = (new SettingsHelper)->getAllSettings();
        if ($order->status == 'delivered' || $order->status == 'completed') {
            return view('front.order.order_details', compact('order','settings'));
        }
        return redirect()->back();
    }

    public function showWallet(Request $request)
    {
        $order = Order::find($request->order);
        if ($order) {
            return view('front.order.pay_wallet', compact('order'));
        }
        return redirect()->back();
    }

    public function payByWallet(Request $request, Order $order)
    {
        $user_wallet = UserWallet::where('user_id', auth()->id())->first();
        if (!$order) {
            return redirect()->back();
        }
        if ($user_wallet && $user_wallet->amount >= $order->creator->creator->price) {

            $user_wallet->amount -= $order->creator->creator->price;
            $user_wallet->save();
            $order->payment_status = 'succeeded';
            $order->save();
            $unpaid_orders = Order::where('payment_status', null)->get();
            foreach ($unpaid_orders as $unpaid_order) {
                $unpaid_order->delete();
            }
            $creator = User::find($order->creator->id);

            $creator_phone = str_replace(' ','',ltrim($order->creator->phone, '+'));
            $user_phone = str_replace(' ','',ltrim($order->user->phone, '+'));
            $createOrder_creator=Setting::where('key','createOrder_creator')->first();
            $createOrder_user=Setting::where('key','createOrder_user')->first();
            try {
                WhatsappService::sendMessage($creator_phone,$createOrder_creator->value  . $order->user->name);
                WhatsappService::sendMessage($user_phone,$createOrder_user->value . $order->creator->name);

            }catch(\Exception $e) {
                //
//                return redirect()->back()->with('error', 'حدث خطأ ما');
            }
            $creator->notify(new CreateOrder($order,$createOrder_user));

            return redirect()->route('get.allOrders')->with('success', 'تم الدفع من خلال المحفظه بنجاح');

        }
        $creator = Creator::where('user_id', $order->creator->id)->first();

        if ($creator) {
            $order->delete();
            return redirect()->route('order.page', $creator)->with('error', 'رصيدك في المحفظه غير كافي');
        }

        return redirect()->back()->with('error', 'حدث خطأ غير متوقع.');

    }

    public function AcceptVideo($order_id)
    {
        $order = Order::findOrFail($order_id);

        $order->status = Order::COMPLETED;
        $order->save();

        $creator_wallet = CreatorWallet::where('user_id', $order->creator->id)->first();
        $profit_ratio = Setting::where('key', 'profit_ratio')->first();
        $profit_value = $order->creator->creator->price * ($profit_ratio->value / 100);

        if (!$creator_wallet) {
            CreatorWallet::create([
                'user_id' => $order->creator->id,
                'amount' => $order->creator->creator->price - $profit_value,
            ]);
        } else {
            $creator_wallet->update([
                'amount' => $creator_wallet->amount + ($order->creator->creator->price - $profit_value),
            ]);
        }

        $fileUrl = $order->getFirstMediaUrl('product_video');

        if ($fileUrl && file_exists(public_path($fileUrl))) {
            return redirect()->route('details.order', ['order_id' => $order->id])
                ->with('fileUrl', $fileUrl); // Passing file URL to view
        }

        return redirect()->back()->with('error', 'File not found.');
    }

    public function modificationVideo(Request $request, $order_id)
    {
        $validator = Validator::make($request->all(), [
            'modification_note' => 'nullable|string|min:10|max:500',
        ]);

        // If validation fails, return back with errors
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $order = Order::findOrFail($order_id);
        if ($order) {
            try {
                $order->modification_note = $request->modification_note;
                $order->status = Order::CREATING;
                $order->save();
                $creator = User::find($order->creator->id);
                $phone = str_replace(' ','',ltrim($creator->phone, '+'));
                $editVideo_message=Setting::where('key','editVideo_message')->first();
                try {
                    WhatsappService::sendMessage($phone,   $editVideo_message->value . $order->user->name );

                }catch (\Exception $e) {
//                    return redirect()->back()->with('error', 'حدث خطأ ما');
//
                }
                $creator->notify(new ModificationVideo($order,$editVideo_message));

                return redirect()->route('get.allOrders')->with('success', 'تم إرسال التعديل بنجاح');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'حدث خطاء غير متوقع.');
            }
        }
        return redirect()->back()->with('error', 'هذا الطلب خاطئ');

    }

}


