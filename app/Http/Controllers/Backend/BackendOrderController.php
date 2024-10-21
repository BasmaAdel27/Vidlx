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
            ->where(function ($q) use ($request) {
                if ($request->q != null) {
                    $q->where(function ($subQuery) use ($request) {
                        $subQuery->whereHas('user', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->q . '%');
                        })->orWhereHas('creator', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->q . '%');
                        });
                    });
                }
            })->orwhere('id', 'LIKE', '%' . $request->q . '%')
            ->orwhere('product_name', 'LIKE', '%' . $request->q . '%');

        $statusMap = [
            'new' => Order::NEW,
            'creating' => Order::CREATING,
            'editing' => Order::EDITING,
            'delivered' => Order::DELIVERED,
        ];

        // Get the appropriate status from the map or default to 'declined'
        $status = $statusMap[$request->status] ?? Order::DECLINED;
        // Fetch the orders based on the status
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
