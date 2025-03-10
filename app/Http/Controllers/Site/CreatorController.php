<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Gift;
use App\Models\Order;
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
        $creator = Creator::find($creator_id);
        $categories = [];
        if ($creator?->categories) {
            $categories = Category::wherein('id', json_decode($creator->categories))->get();
        }
        $filming_locations = FilmingLocation::wherein('id', json_decode($creator?->filming_locations))->get();
        $videos = $creator->user->getmedia('videos');
        $orders = Order::where('creator_id', $creator->user->id)->where('status', 'completed')->where('add_video_to_creator', true)
            ->with('media')->get();
        $staticPages = Page::where('home', true)->get();
        return view('front.creatorProfile', compact('creator','staticPages', 'categories', 'filming_locations', 'orders', 'videos'));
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

        $phone = ltrim($gift->creator->phone, '+');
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
            ->where('payment_status', 'succeeded')->wherein('status', [Order::CREATING, Order::DECLINED,Order::DELIVERED,Order::CANCELED,Order::COMPLETED])->orderBy('created_at', 'desc')->paginate('5');
        $count = count($current_orders) + count($last_orders);

        return view('front.creator.new_orders', compact('current_orders', 'last_orders', 'current_orders', 'count'));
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
        $user->notify(new DeclineOrder($order));

        $phone = ltrim($user->phone, '+');
        if (auth()->user()->hasRole('creator')) {
            WhatsappService::sendMessage($phone, 'لقد قام ' . $order->creator->name . 'برفض طلبك المقدم من منصة vidlx');
        } else {
            WhatsappService::sendMessage($phone, 'لقد قام مسئول منصة vidlx برفض طلبك المقدم');
        }
        return redirect()->back();
    }

    public function acceptOrder($order_id)
    {
        $order = Order::find($order_id);
        $order->status = Order::CREATING;
        $order->save();

        $user = User::find($order->user->id);
        $user->notify(new OrderAtCreator($order));

        $phone = ltrim($user->phone, '+');
        WhatsappService::sendMessage($phone, 'جاري العمل على الطلب الخاص بك من صانع المحتوى ' . $order->creator->name . 'يرجى الانتظار');
        return redirect()->back();
    }
}
