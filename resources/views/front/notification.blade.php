@extends('layouts.app')
@section('content')
<main>
    <section class="notifications general-section patterns large-section">
        <div class="container">
            <div class="heading">
                <h1>
                    الإشعارات
                </h1>
            </div>
            @if($notifications->isNotEmpty())
            <div class="row">
                @foreach($notifications as $notification)
                <?php
                    $order=\App\Models\Order::findorfail($notification->data['order_id']);
                    ?>
                <div class="col-12 mb-3">
                    <div class="box" style="justify-content: flex-start;">
                        <div class="icon">
                            <img
                                src="{{asset('site/assets/images/icons/notification.svg')}}"
                                loading="lazy"
                                alt=""
                            />
                        </div>
                      @if(auth()->user()->type == 'client')
                          @if($order->status == 'delivered' || $order->status == 'completed')
                                <a href="{{route('details.order',$order->id)}}">
                                    {{$notification->data['message']}}
                                </a>
                            @else
                                <a href="{{route('get.allOrders')}}">
                                    {{$notification->data['message']}}
                                </a>
                          @endif

                        @elseif(auth()->user()->type == 'creator')
                            @if($order->status == 'creating')
                                <a href="{{route('admin.orders.my_orders')}}">
                                    {{$notification->data['message']}}
                                </a>
                            @else
                            <a href="{{route('creator.newOrders')}}">
                                {{$notification->data['message']}}
                            </a>
                           @endif
                           @endif
                        <div style=" display: inline-block;position: relative;font-size: 14px;color: #919191">
                            <div class="col-12  px-0  text-right text-md-right " style="color: #919191;font-size: 13px;padding: 1px 0px">
                                <span class="fal fa-clock ml-1  font-small" aria-hidden="true"></span>
                                <span class="naskh font-small"> {{$notification->created_at->diffForHumans()}} </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="col-12">
                {{$notifications->links()}}
            </div>
            @else
                <div class="row empty">
                    <div class="col-lg-6 col-12 mx-auto">
                        <div class="empty-data">
                            <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt="" />
                            <h2>لا يوجد بيانات لعرضها</h2>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection

