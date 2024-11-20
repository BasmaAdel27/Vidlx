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

            <div class="row">
                @foreach($notifications as $notification)
                <div class="col-12 mb-3">
                    <div class="box" style="justify-content: flex-start;">
                        <div class="icon">
                            <img
                                src="{{asset('site/assets/images/icons/notification.svg')}}"
                                loading="lazy"
                                alt=""
                            />
                        </div>

                        <a href="{{route('get.allOrders')}}">
                            {{$notification->data['message']}}
                        </a>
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
        </div>
    </section>
</main>
@endsection

