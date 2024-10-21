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
        $status=$request->status;
        $query = Order::with(['creator.user', 'user'])
            ->where(function ($q) use ($request) {
                if ($request->q != null) {
                    $q->where(function ($subQuery) use ($request) {
                        $subQuery->whereHas('user', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->q . '%');
                        })->orWhereHas('creator.user', function ($query) use ($request) {
                                $query->where('name', 'LIKE', '%' . $request->q . '%');
                        });
                    });
                }
            })->orwhere('id','LIKE', '%' . $request->q . '%')
            ->orwhere('product_name','LIKE', '%' . $request->q . '%');

        if ($request->status == 'new'){
            $orders= $query->where('status',Order::NEW)->orderBy('id', 'DESC')->paginate();
         }
         elseif ($request->status == 'creating'){
             $orders=$query->where('status',Order::CREATING)->orderBy('id', 'DESC')->paginate();
         }
         elseif ($request->status == 'editing'){
             $orders=$query->where('status',Order::EDITING)->orderBy('id', 'DESC')->paginate();

         }
         elseif($request->status == 'delivered'){
             $orders=$query->where('status',Order::DELIVERED)->orderBy('id', 'DESC')->paginate();

         }
         else{
             $orders=$query->where('status',Order::DECLINED)->orderBy('id', 'DESC')->paginate();
         }

        return view('admin.orders.index', compact('orders','status'));
    }



    public function show( Request $request ,Order $order)
    {
        $status=$request->status;
        return view('admin.orders.show',compact('status','order'));
    }


    public function destroy(Order $order,Request $request)
    {
        $order->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.orders.index',['status',$request->status]);
    }
}
