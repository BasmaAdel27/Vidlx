<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Http\Resources\Site\OrderResource;
use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        $data = collect($request->validated())->except([
            'product_img', 'product_logo'])->toArray();
        $order = Order::create($data + [
                'user_id' => auth()->id(),
                'status' => Order::NEW,
            ]);

        if ($request->hasFile('product_img')) {
            $product_img = $order->addMedia($request->product_img)->toMediaCollection('product_img');
            $order->update(['product_img' => $product_img->id . '/' . $product_img->file_name]);
        }

        if ($request->hasFile('product_logo')) {
            $product_logo= $order->addMedia($request->product_logo)->toMediaCollection('product_logo');
            $order->update(['product_logo' => $product_logo->id . '/' . $product_logo->file_name]);
        }

        Order::filter()->get();

        return $this->successResponse(OrderResource::make($order));
    }
}
