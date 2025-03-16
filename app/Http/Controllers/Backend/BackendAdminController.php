<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\Creator;
use App\Models\CreatorWallet;
use App\Models\Order;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;

class BackendAdminController extends Controller
{
    public function index(Request $request)
    {
        $creator = auth()->user()->creator?->step;
        if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('creator') && $creator == '3'
            || auth()->user()->hasRole('editor')) {


            $userCount = User::where('type', User::CLIENT)->count();
            $creatorCount = Creator::where('step', 3)->count();
            $notificationCount = auth()->user()->unreadNotifications->count();
            $newOrders = Order::getOrders(Order::NEW);
            $creatingOrders = Order::getOrders(Order::CREATING);
            $editingOrders = Order::getOrders(Order::EDITING);
            $acceptedOrders = Order::getOrders(Order::ACCEPTED);
            $canceledOrders = Order::getOrders('canceled');

            $creatorOrders = Order::where('creator_id', auth()->id())->count();
            $creatorNewOrders = Order::where('creator_id', auth()->id())
                ->where('status', Order::NEW)->count();

            $withdrawalRequests = WithdrawalRequest::count();

            $wallet = CreatorWallet::where('user_id', auth()->id())->first();
            $creatorWallet = $wallet ? $wallet->amount : 0;

            $orders = Order::where('creator_id', auth()->id())
                ->where('status', Order::COMPLETED)
                ->where('add_video_to_creator', true)
                ->with('media')
                ->get();


            $settings = (new SettingsHelper())->getAllSettings();

            return view('admin.index', compact('settings','userCount', 'creatorCount',
                'notificationCount', 'newOrders', 'creatingOrders', 'creatorWallet','creatorNewOrders',
                'editingOrders', 'acceptedOrders', 'canceledOrders', 'creatorOrders', 'withdrawalRequests','orders'));
        }
        return redirect()->back();
    }

}
