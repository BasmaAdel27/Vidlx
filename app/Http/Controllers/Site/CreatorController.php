<?php

namespace App\Http\Controllers\Site;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Gift;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Page;
use App\Models\User;
use App\Models\UserWallet;
use App\Notifications\DeclineOrder;
use App\Notifications\OrderAtCreator;
use App\Notifications\SendGift;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class CreatorController extends Controller
{
    public function show($creator_id)
    {
        $settings = (new SettingsHelper)->getAllSettings();
        $creator = Creator::find($creator_id);
        $categories = [];
        $filming_locations = [];
        if ($creator?->categories) {
            $categories = Category::wherein('id', json_decode($creator?->categories))->get();
        }
        if ($creator?->filming_locations) {
            $filming_locations = FilmingLocation::wherein('id', json_decode($creator?->filming_locations))->get();
        }
        if ($creator && $creator->creator_video_editing ) {
            $videos = $creator->user?->getMedia('videos');
        } else {
            $videos = null; // or an empty collection
        }        $orders = Order::where('creator_id', $creator?->user->id)
            ->where('status', 'completed')->where('add_video_to_creator', true)
            ->with('media')->get();
        $staticPages = Page::where('home', true)->get();
        return view('front.creatorProfile', compact('creator', 'settings', 'staticPages', 'categories', 'filming_locations', 'orders', 'videos'));
    }

    public function sendGift(Request $request, Gift $gift)
    {
        $validator = Validator::make($request->all(), [
            'gift_details' => 'required|string|min:20'
        ], [
            'gift_details.required' => 'وصف الهدية مطلوب.',
            'gift_details.string' => 'يجب أن يكون وصف الهدية نصًا.',
            'gift_details.min' => 'يجب أن يحتوي وصف الهدية على الأقل 20 حرفًا.',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $gift->fill($data);
        $gift->creator_id = $request->user_id;
        $gift->user_id = auth()->id();
        $gift->save();

        $phone = str_replace(' ', '', ltrim($gift->creator->phone, '+'));
        WhatsappService::sendMessage($phone, 'لقد تم إرسال هدية لك من ' . $gift->user->name . ' من خلال منصة vidlx ');

        $creator = User::find($gift->creator->id);
        $creator->notify(new SendGift($gift));

        return redirect()->back()->with('send_gift', true);
    }


    public function newOrders()
    {
        $current_orders = Order::where('creator_id', auth()->id())->where('status', Order::NEW)
            ->where('payment_status', 'succeeded')->orderBy('created_at', 'desc')->paginate('5');
        $last_orders = Order::where('creator_id', auth()->id())
            ->where('payment_status', 'succeeded')->wherein('status', [Order::CREATING, Order::DECLINED, Order::DELIVERED, Order::CANCELED, Order::COMPLETED])->orderBy('created_at', 'desc')->paginate('5');
        $count = count($current_orders) + count($last_orders);
        $settings = (new SettingsHelper)->getAllSettings();

        return view('front.creator.new_orders', compact('current_orders', 'settings', 'last_orders', 'current_orders', 'count'));
    }

    public function declineOrder($order_id)
    {
        $order = Order::find($order_id);
        $order->status = Order::DECLINED;
        $order->save();

        $user_wallet = UserWallet::where('user_id', $order->user_id)->first();
        if ($user_wallet) {
            $user_wallet->amount += $order->creator->creator->price;
            $user_wallet->save();
        } else {
            UserWallet::create([
                'user_id' => $order->user_id,
                'amount' => $order->creator->creator->price
            ]);
        }

        $user = User::find($order->user->id);

        $phone = str_replace(' ', '', ltrim($user->phone, '+'));
        $declineOrder_msg = Setting::where('key', 'declineOrder_message')->first();
        $user->notify(new DeclineOrder($order, $declineOrder_msg));

        try {
            WhatsappService::sendMessage($phone, $declineOrder_msg->value . $order->creator->name);

        } catch (\Exception $exception) {
            //
//            return redirect()->back()->with('error', 'حدث خطأ ما');

        }

        return redirect()->back();
    }

    public function acceptOrder($order_id)
    {
        $order = Order::find($order_id);
        $order->status = Order::CREATING;
        $order->save();

        $user = User::find($order->user->id);
        $acceptOrder_msg = Setting::where('key', 'acceptOrder_message')->first();
        $user->notify(new OrderAtCreator($order, $acceptOrder_msg));

        $phone = str_replace(' ', '', ltrim($user->phone, '+'));
        try {
            WhatsappService::sendMessage($phone, $acceptOrder_msg->value . $order->creator->name);

        } catch (\Exception $exception) {
            //
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }
        return redirect()->back();
    }
}
