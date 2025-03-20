<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderRequest;
use App\Models\CreatorWallet;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\DeliveredOrder;
use App\Notifications\ModificationVideo;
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
        $statusMap = [
            'new' => Order::NEW,
            'creating' => Order::CREATING,
            'editing' => Order::EDITING,
            'delivered' => Order::DELIVERED,
            'declined' => Order::DECLINED,
            'completed' => Order::COMPLETED,
            'canceled' => Order::CANCELED,
        ];

        $status = $statusMap[$request->status] ?? null;
        $query = Order::where('status', $status)->with(['creator', 'user'])
            ->where('payment_status', 'succeeded')
            ->when($request->q, function ($q) use ($request, $status) {
                $q->where(function ($subQuery) use ($request, $status) {
                    $subQuery->whereHas('user', function ($query) use ($request, $status) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    })->orWhereHas('creator', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                });
            });


        // Paginate the filtered results
        $orders = $query->latest()->paginate(10);

        return view('admin.orders.index', compact('orders', 'status'));
    }


    public function show(Request $request, Order $order)
    {
        $status = $request->status;
        $product_images = $order->getMedia('product_file');
        return view('admin.orders.show', compact('status', 'order', 'product_images'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required',
        ]);

        $order->status = $request->status;

        if ($request->status === 'editing' || $request->status === 'delivered') {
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
        if ($order->status == 'creating') {
            $createOrder_message = Setting::where('key', 'createOrder_message')->first();
            $acceptOrder_msg = $createOrder_message->value;
            $user = User::find($order->user->id);
            $user->notify(new OrderAtCreator($order, $acceptOrder_msg));
            $phone = str_replace(' ', '', ltrim($user->phone, '+'));
            try {
                WhatsappService::sendMessage($phone, $order->creator->name . $acceptOrder_msg->value);

            } catch (\Exception $exception) {
                //
//                return redirect()->back()->with('error', 'حدث خطأ ما');

            }
        } elseif ($order->status == 'editing') {

            $phone = str_replace(' ', '', ltrim($order->user->phone, '+'));
            $editors = User::where('blocked', false)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'editor');
                })
                ->get();
            $forEditor_msg = Setting::where('key', 'forEditor_message')->first();
            foreach ($editors as $editor) {
                if (!empty($editor->phone)) {
                    try {
                        WhatsappService::sendMessage($editor->phone, $forEditor_msg->value);
                    } catch (\Exception $exception) {
                        //
                    }
                }
            }
            $editorOrder_message = Setting::where('key', 'editorOrder_message')->first();
            try {
                WhatsappService::sendMessage($phone, $editorOrder_message->value . $order->creator->name);

            } catch (\Exception $exception) {
                //
//                return redirect()->back()->with('error', 'حدث خطأ ما');

            }

            $user = User::find($order->user->id);
            $user->notify(new OrderAtEditor($order, $editorOrder_message));

        } elseif ($order->status == 'delivered') {

            $phone = str_replace(' ', '', ltrim($order->user->phone, '+'));
            $deliveredOrder_message = Setting::where('key', 'deliveredOrder_message')->first();

            try {
                WhatsappService::sendMessage($phone, $deliveredOrder_message->value);

            } catch (\Exception $exception) {
                //
//                return redirect()->back()->with('error', 'حدث خطأ ما');

            }

            $user = User::find($order->user->id);
            $user->notify(new DeliveredOrder($order, $deliveredOrder_message));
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

    public function orders(Request $request)
    {
        $user = auth()->user();
        $query = Order::with(['creator', 'user', 'editor'])->where('payment_status', 'succeeded')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    })->orWhereHas('creator', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('product_name', 'LIKE', '%' . $request->q . '%');
            })->where('status', '!=', 'canceled');

        if ($user->hasRole('creator')) {
            $orders = $query->where('creator_id', $user->id)->latest()->paginate(10);
        } else {

            $orders = $query->where('status', 'editing')->latest()->paginate(10);
        }
        return view('admin.orders.index', compact('orders'));

    }

    public function modifyOrder(Request $request)
    {
        $orders = Order::where('status', 'modify')->where('modification_note', '!=', null)
            ->with(['creator', 'user'])
            ->where('payment_status', 'succeeded')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    })->orWhereHas('creator', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                });
            })->latest()->paginate(10);
        return view('admin.orders.modify_orders', compact('orders'));
    }

    public function accept_modifyOrder($order_id)
    {
        $order = Order::findorfail($order_id);
        $order->status = Order::CREATING;
        $order->save();
        $creator = User::where('id', $order->creator_id)->first();
        $user_phone = str_replace(' ', '', ltrim($order->user->phone, '+'));;
        $creator_phone = str_replace(' ', '', ltrim($order->creator->phone, '+'));
        $editVideo_message = Setting::where('key', 'editVideo_message')->first();
        $creator->notify(new ModificationVideo($order, $editVideo_message));

        try {
            WhatsappService::sendMessage($user_phone, 'تم قبول طلب التعديل الخاص بك وجاري العمل عليه');
            WhatsappService::sendMessage($creator_phone, $editVideo_message->value . $order->user->name);

        } catch (\Exception $exception) {
        }
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->back();
    }

    public function decline_modifyOrder($order_id)
    {
        $order = Order::findorfail($order_id);
        $order->status = Order::COMPLETED;
        $order->save();
        $user_phone=str_replace(' ', '', ltrim($order->user->phone, '+'));
        $refused_modification=Setting::where('key','refused_modification')->first();
        $deliveredOrder_message=$refused_modification;
        $user=User::where('id',$order->user_id)->first();
        $user->notify(new DeliveredOrder($order,$deliveredOrder_message));
        try {
            WhatsappService::sendMessage($user_phone, $refused_modification);

        } catch (\Exception $exception) {
        }
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->back();
    }
}
