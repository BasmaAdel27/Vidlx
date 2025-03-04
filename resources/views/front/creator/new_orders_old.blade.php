@extends('layouts.app')
@section('content')
    <main>
        <section class="order-data general-section patterns large-section">
            <div class="container">
                <div class="heading text-center">
                    <h1>
                        الطلبات

                        <span> ({{$count}}) </span>
                    </h1>
                </div>

                <div class="row">
                    <div class="col-lg-6 col-12 mx-auto">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="home-tab"
                                    data-toggle="tab"
                                    href="#home"
                                    role="tab"
                                    aria-controls="home"
                                    aria-selected="true"
                                >
                                    الطلبات الحالية
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="profile-tab"
                                    data-toggle="tab"
                                    href="#profile"
                                    role="tab"
                                    aria-controls="profile"
                                    aria-selected="false"
                                >
                                    الطلبات السابقة
                                </a>
                            </li>
                        </ul>
                    </div>
                    {{-- الطلبات الحاليه != declined & delivered --}}
                    <div class="col-12">
                        <div class="tab-content" id="myTabContent">
                            <div
                                class="tab-pane fade show active"
                                id="home"
                                role="tabpanel"
                                aria-labelledby="home-tab"
                            >
                                <div class="row">
                                    <div class="col-lg-6 col-12 mx-auto">
                                        @if($current_orders->isNotEmpty())
                                            @foreach($current_orders as $current_order)
                                                <div class="order-box mb-3">
                                                    <div class="contain">
                                                        <div class="badge green">{{__('lang.'.$current_order->status)}}</div>

                                                        <h2>{{$current_order->video_duration}}</h2>

                                                        <ul class="list">
                                                            <li>
                                                                <span class="name"> تاريخ الطلب: </span>

                                                                <span class="data"> {{$current_order->created_at}} </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> تاريخ الأستلام: </span>

                                                                <span class="data"> {{$current_order->delivery_date}} </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> المستخدم: </span>

                                                                <span class="data primary-color">
                                                            {{$current_order->user->name}}
                                                        </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> السعر: </span>

                                                                <span class="data primary-color"> ${{$current_order->creator->creator->price}} </span>
                                                            </li>

                                                        </ul>
                                                    </div>
                                                    @if($current_order->status == 'new')
                                                        <div class="button-container" style=" margin: 10px auto;">
                                                            <a href="#"
                                                               data-toggle="modal"
                                                               data-target="#acceptOrderModal_{{$current_order->id}}"
                                                               class="custom-btn btn-success small-btn"
                                                               style="margin: 10px auto">
                                                                <span> قبول </span>
                                                            </a>
                                                            <a href="#"
                                                               data-toggle="modal"
                                                               data-target="#declinedOrderModal_{{$current_order->id}}"
                                                               class="custom-btn danger-btn small-btn"
                                                               style="margin: 10px auto">
                                                                <span> رفض </span>
                                                            </a>
                                                        </div>
                                                    @endif


                                                </div>
                                            @endforeach
                                            <div class="col-12">
                                                {{$current_orders->links()}}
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
                                </div>
                            </div>
                            <div
                                class="tab-pane fade"
                                id="profile"
                                role="tabpanel"
                                aria-labelledby="profile-tab"
                            >
                                <div class="row">
                                    <div class="col-lg-6 col-12 mx-auto">
                                        @if($last_orders->isNotEmpty())
                                            @foreach($last_orders as $last_order)
                                                <div class="order-box mb-3">
                                                    <div class="contain">
                                                        <div class="badge green">{{__('lang.'.$last_order->status)}}</div>

                                                        <h2>{{$last_order->video_duration}}</h2>

                                                        <ul class="list">
                                                            <li>
                                                                <span class="name"> تاريخ الطلب: </span>

                                                                <span class="data"> {{$last_order->created_at}} </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> تاريخ الأستلام: </span>

                                                                <span class="data"> {{$last_order->delivery_date}} </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> المستخدم: </span>

                                                                <span class="data primary-color">
                                                            {{$last_order->user->name}}
                                                        </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> السعر: </span>

                                                                <span class="data primary-color"> ${{$last_order->creator->creator->price}} </span>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    {{--                                                    @if($last_order->status == 'delivered' || $last_order->status == 'completed')--}}
                                                    {{--                                                        <a--}}
                                                    {{--                                                            href="{{route('details.order',$last_order->id)}}"--}}
                                                    {{--                                                            class="custom-btn primary-btn small-btn"--}}
                                                    {{--                                                        >--}}
                                                    {{--                                                            <span> عرض الطلب </span>--}}
                                                    {{--                                                        </a>--}}
                                                    {{--                                                    @endif--}}
                                                </div>
                                            @endforeach
                                            <div class="col-12">
                                                {{$last_orders->links()}}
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @foreach($current_orders as $current_order)
        <div
            class="modal fade"
            id="acceptOrderModal_{{$current_order->id}}"
            tabindex="-1"
            aria-labelledby="acceptOrderModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1>قبول الطلب</h1>

                        <a
                            href="#"
                            class="close-popup"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </div>
                    <div class="modal-body">
                        <div class="contain">
                            <img src="{{asset('site/assets/images/icons/empty.svg')}}" loading="lazy" alt="" />

                            <p>هل انت متأكد من قبول هذا الطلب؟</p>

                            <div class="button-contain">
                               
                                @if(isset($current_order))
                                    <a href="{{route('creator.accept_order',$current_order->id)}}" class="custom-btn primary-btn">
                                        <span> قبول الطلب </span>
                                    </a>
                                @endif

                                <a href="#" data-dismiss="modal" class="custom-btn dark-btn">
                                    <span> الرجوع </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="modal fade"
            id="declinedOrderModal_{{$current_order->id}}"
            tabindex="-1"
            aria-labelledby="declinedOrderModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1>رفض الطلب</h1>

                        <a
                            href="#"
                            class="close-popup"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </div>
                    <div class="modal-body">
                        <div class="contain">
                            <img src="{{asset('site/assets/images/icons/empty.svg')}}" loading="lazy" alt="" />
                            <p>هل انت متأكد من رفض هذا الطلب؟</p>

                            <div class="button-contain">
                                <a href="#" data-dismiss="modal" class="custom-btn primary-btn">
                                    <span> الرجوع </span>
                                </a>
                                @if(isset($current_order))
                                    <a href="{{route('creator.decline_order',$current_order->id)}}" class="custom-btn dark-btn">
                                        <span> رفض الطلب </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
