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
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection

