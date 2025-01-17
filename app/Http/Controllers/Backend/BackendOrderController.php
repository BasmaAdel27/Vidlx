<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderRequest;
use App\Models\CreatorWallet;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\DeliveredOrder;
use App\Notifications\OrderAtCreator;
use App\Notifications\OrderAtEditor;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BackendOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:orders-read', ['only' => ['show', 'index']]);
        $this->middleware('can:orders-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:orders-delete', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $query = Order::with(['creator', 'user'])->where('payment_status','succeeded')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    })->orWhereHas('creator', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('product_name', 'LIKE', '%' . $request->q . '%');
            });

        $statusMap = [
            'new' => Order::NEW,
            'creating' => Order::CREATING,
            'editing' => Order::EDITING,
            'delivered' => Order::DELIVERED,
            'declined' => Order::DECLINED,
        ];

        $status = $statusMap[$request->status] ?? Order::CANCELED;

// Apply status condition and paginate the results
        $orders = $query->where('status', $status)->latest()->paginate();


        return view('admin.orders.index', compact('orders', 'status'));
    }


    public function show(Request $request, Order $order)
    {
        $status = $request->status;
        return view('admin.orders.show', compact('status', 'order'));
    }

    public function edit(Order $order)
    {
         return view('admin.orders.edit',compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required',
        ]);

        $order->status = $request->status;

        if ( $request->status === 'editing' || $request->status === 'delivered') {
            $request->validate([
                'product_video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg',
            ]);

            if ($request->hasFile('product_video')) {
                $order->clearMediaCollection('product_video');
                $order->addMedia($request->file('product_video'))->toMediaCollection('product_video');
            }


        }
        if (auth()->user()->hasRole('editor')) {
            $order->editor_id = auth()->id();

        }
        // Save the updated order
        $order->save();
         if ($order->status == 'creating'){
             $user=User::find($order->user->id);
             $user->notify(new OrderAtCreator($order));
         }
        elseif ($order->status == 'editing'){
            $creator_wallet=CreatorWallet::where('user_id',$order->creator->id)->first();
            $profit_ratio=Setting::where('key','profit_ratio')->first();
            $profit_value=$order->creator->creator->price * ($profit_ratio->value / 100);
            if (!$creator_wallet) {
                $wallet = CreatorWallet::create([
                    'user_id' => $order->creator->id,
                    'amount' => $order->creator->creator->price - $profit_value,
                ]);
            }else {
                $creator_wallet->update([
                    'amount' =>$creator_wallet->amount + ($order->creator->creator->price - $profit_value)  ,

                ]);
            }

            $phone= ltrim($order->user->phone, '+');
            WhatsappService::sendMessage($phone,'تم الانتهاء من الطلب من قبل صانع المحتوى '. $order->creator->name . ' وجاري العمل على تحسينه من قبل المصمم , منصه vidlx  ');

            $user=User::find($order->user->id);
            $user->notify(new OrderAtEditor($order));

        }elseif ($order->status == 'delivered'){

             $phone= ltrim($order->user->phone, '+');
             WhatsappService::sendMessage($phone,'تم الانتهاء من الطلب الخاص بك المقدم من قبل منصة vidlx برجاء المتابعه ');

             $user=User::find($order->user->id);
             $user->notify(new DeliveredOrder($order));
        }
        // Flash success message
        toastr()->success(__('utils/toastr.successful_process_message'));

        // Redirect to the user's orders
        return redirect()->route('admin.orders.my_orders');
    }


    public function destroy(Order $order, Request $request)
    {
        $order->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.orders.index', ['status', $request->status]);
    }



    //creators and editors orders

    public function orders(Request $request){
        $user=auth()->user();
        $query=Order::with(['creator', 'user','editor'])->where('payment_status','succeeded')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    })->orWhereHas('creator', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%')
                  ->orWhere('product_name', 'LIKE', '%' . $request->q . '%');
            })->where('status','!=','canceled');

        if ($user->hasRole('creator')){
            $orders=$query->where('creator_id',$user->id)->latest()->paginate();
        }else {

            $orders = $query->where('status', 'editing')->latest()->paginate();
        }
        return view('admin.orders.index', compact('orders'));

    }




}
