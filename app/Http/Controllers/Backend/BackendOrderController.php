<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class BackendOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:orders-read', ['only' => ['show', 'index']]);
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


    public function destroy(Order $order, Request $request)
    {
        $order->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.orders.index', ['status', $request->status]);
    }
}
