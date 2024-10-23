<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderRequest;
use App\Models\Order;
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
        $query = Order::with(['creator', 'user'])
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
        ];

        $status = $statusMap[$request->status] ?? Order::DECLINED;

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

        if (auth()->user()->hasRole('editor')) {
            $order->editor_id = auth()->id();
        }

        if (auth()->user()->hasRole('creator') && $request->status === 'editing') {
            $request->validate([
                'product_video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg',
            ]);

            if ($request->hasFile('product_video')) {
                $order->addMedia($request->file('product_video'))->toMediaCollection('product_video');
            }
        }

        // Save the updated order
        $order->save();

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
        $query=Order::with(['creator', 'user','editor'])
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

        if ($user->hasRole('creator')){
            $orders=$query->where('creator_id',$user->id)->latest()->paginate();
        }else {

            $orders = $query->where('status', 'editing')->latest()->paginate();
        }
        return view('admin.orders.index', compact('orders'));

    }



    //videos for creators
    public function videos()
    {
        $user=auth()->user();
        $videos=$user->getmedia('videos');
        $orders=Order::where('creator_id',$user->id)->where('add_video_to_creator',true)
                ->with('media')->get();
        return view('admin.orders.creator_videos', compact('orders','videos'));

    }
}
