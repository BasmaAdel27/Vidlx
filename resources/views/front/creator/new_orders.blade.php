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
                    <div class="col-lg-9 col-12 mx-auto">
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

                    <div class="col-lg-9 col-12 mx-auto">
                        <div class="tab-content" id="myTabContent">
                            <div
                                class="tab-pane fade show active"
                                id="home"
                                role="tabpanel"
                                aria-labelledby="home-tab"
                            >
                                @if($current_orders->isNotEmpty())
                                    @foreach($current_orders as $current_order)

                                        <div class="order-box">
                                            <div class="flex-between">
                                                <div class="data-contain">
                                                    <h1>فيديو من {{$current_order->video_duration}}</h1>

                                                    <ul class="list">
                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/user.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />
                                                            @if(auth()->user()->hasRole('creator'))
                                                                <span class="data"> {{$current_order->user->name}} </span>
                                                            @else
                                                                <span class="data"> {{$current_order->creator->name}} </span>

                                                            @endif
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/money.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="data"> $ {{$current_order->creator->creator->price}} </span>
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/time.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="name"> بدء الطلب: </span>

                                                            <span class="data"> {{$current_order->created_at->toDateString()}} </span>
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/time.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="name"> إستلام: </span>

                                                            <span class="data"> {{$current_order->delivery_date}} </span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <a
                                                    href="#"
                                                    data-toggle="modal"
                                                    data-target="#orderDetailsModal_{{$current_order->id}}"
                                                    type="button"
                                                    class="see-order-details"
                                                >
                                                    <img
                                                        src="{{asset('site/assets/images/orders/dots.svg')}}"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                </a>
                                            </div>

                                            <div class="flex-between border-shape">
                                                @if($current_order->status == 'new')
                                                    <div class="badge primary">قيد الإنتظار</div>

                                                        <a
                                                            href="#"
                                                            data-toggle="modal"
                                                            data-target="#acceptOrderModal_{{$current_order->id}}"
                                                            class="custom-btn success-btn small-btn"
                                                        >
                                                            <span> قبول </span>
                                                        </a>
                                                        <a
                                                            href="#"
                                                            data-toggle="modal"
                                                            data-target="#declinedOrderModal_{{$current_order->id}}"
                                                            class="custom-btn danger-btn small-btn"
                                                        >
                                                            <span> رفض </span>
                                                        </a>

                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="col-12">
                                        {{$current_orders->links()}}
                                    </div>
                                @else
                                    <div class="row empty">
                                        <div class="col-lg-12 col-12 mx-auto">
                                            <div class="empty-data">
                                                <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt="" />
                                                <h2>لا يوجد بيانات لعرضها</h2>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div
                                class="tab-pane fade"
                                id="profile"
                                role="tabpanel"
                                aria-labelledby="profile-tab"
                            >
                                @if($last_orders->isNotEmpty())
                                    @foreach($last_orders as $last_order)
                                        <div class="order-box">
                                            <div class="flex-between">
                                                <div class="data-contain">
                                                    <h1>فيديو من {{$last_order->video_duration}}</h1>

                                                    <ul class="list">
                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/user.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />
                                                            @if(auth()->user()->hasRole('creator'))
                                                                <span class="data"> {{$last_order->user->name}} </span>
                                                            @else
                                                                <span class="data"> {{$last_order->creator->name}} </span>

                                                            @endif
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/money.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="data"> $ {{$last_order->creator->creator->price}} </span>
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/time.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="name"> بدء الطلب: </span>

                                                            <span class="data"> {{$last_order->created_at->toDateString()}} </span>
                                                        </li>

                                                        <li>
                                                            <img
                                                                src="{{asset('site/assets/images/orders/time.svg')}}"
                                                                loading="lazy"
                                                                alt=""
                                                            />

                                                            <span class="name"> إستلام: </span>

                                                            <span class="data"> {{$last_order->delivery_date}} </span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <a
                                                    href="#"
                                                    data-toggle="modal"
                                                    data-target="#orderDetailsModal_{{$last_order->id}}"
                                                    type="button"
                                                    class="see-order-details"
                                                >
                                                    <img
                                                        src="{{asset('site/assets/images/orders/dots.svg')}}"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                </a>
                                            </div>

                                            <div class="flex-between border-shape">
                                                @if($last_order->status == 'completed')
                                                    <div class="badge green">تم الإنتهاء</div>
                                                @elseif($last_order->status == 'canceled' )
                                                    <div class="badge red">تم الإلغاء</div>
                                                @elseif($last_order->status == 'declined' )
                                                    <div class="badge red">تم الرفض</div>
                                                @else
                                                    <div class="badge orange">جاري التنفيذ</div>

                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="col-12">
                                        {{$last_orders->links()}}
                                    </div>
                                @else
                                    <div class="row empty">
                                        <div class="col-lg-12 col-12 mx-auto">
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
        </section>
    </main>


    @foreach($current_orders as $current_order)
        <div
            class="modal fade"
            id="orderDetailsModal_{{$current_order->id}}"
            tabindex="-1"
            aria-labelledby="orderDetailsModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1>تفاصيل الطلب</h1>

                        <a
                            href="#"
                            type="button"
                            class="close-popup"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </div>

                    <div class="modal-body">
                        <div class="contain">
                            @if($current_order->product_instrucions != null || $current_order->note !=null)
                                @if($current_order->creator->creator->accept_gifts == true)
                                    <div class="address-contain">
                                        <h2 class="title">تفاصيل العنوان</h2>

                                        <ul class="list">
                                            <li>
                                                <span class="name"> رقم الهاتف: </span>

                                                <span class="data"> {{$current_order->creator->phone}} </span>
                                            </li>

                                            <li>
                                                <span class="name"> العنوان بالتفصيل: </span>

                                                <span class="data">
    {{$current_order->creator->country->name}} , {{$current_order->creator->city->name}} , {{$current_order->creator->creator->address}}
                    </span>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            @endif
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> رقم الطلب: </span>

                                        <span class="data"> {{$current_order->id}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> تاريخ الإستلام: </span>

                                        <span class="data"> {{$current_order->delivery_date}} </span>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        @if(auth()->user()->hasRole('creator'))
                                            <span class="name"> اسم العميل: </span>

                                            <span class="data"> {{$current_order->user->name}} </span>
                                        @else
                                            <span class="name"> صانع المحتوى: </span>

                                            <span class="data"> {{$current_order->creator->name}} </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> مدة الفيديو: </span>

                                        <span class="data"> من {{$current_order->video_duration}} </span>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> نوع الفيديو: </span>

                                        <span class="data"> {{$current_order->video_type}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> إسم المنتج: </span>

                                        <span class="data">{{$current_order->product_name}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> إسم الشركه: </span>

                                        <span class="data"> {{$current_order->company_name}} </span>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-12 mb-2">
                                    <div class="data-contain between-data">
                                        <span class="name"> صورة المنتج: </span>

                                        <a href="{{$current_order->getFirstMediaUrl('product_file')}}" class="custom-btn dark-btn small-btn" download>
                                            <img
                                                src="{{asset('site/assets/images/icons/download.svg')}}"
                                                loading="lazy"
                                                alt=""
                                            />
                                            <span> تحميل الملف </span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-12 mb-2">
                                    <div class="data-contain between-data">
                                        <span class="name"> الشعار: </span>

                                        <a href="{{$current_order->getFirstMediaUrl('product_logo')}}" class="custom-btn dark-btn small-btn" download>
                                            <img
                                                src="{{asset('site/assets/images/icons/download.svg')}}"
                                                loading="lazy"
                                                alt=""
                                            />
                                            <span> تحميل الملف </span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> الوصف: </span>

                                        <p class="desc">
                                            {{$current_order->product_description}}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> التركيز على: </span>

                                        <p class="desc">{{$current_order->product_instructions}}</p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> الهدية: </span>

                                        <p class="desc">
                                            {{$current_order->note}}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <p class="price">
                                        <span> اجمالى التكلفة: </span>

                                        <span class="primary"> ${{$current_order->creator->creator->price}} </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                                <a href="#" data-dismiss="modal" class="custom-btn primary-btn">
                                    <span> الرجوع </span>
                                </a>
                                @if(isset($current_order))
                                    <a href="{{route('creator.accept_order',$current_order->id)}}" class="custom-btn dark-btn">
                                        <span> قبول الطلب </span>
                                    </a>
                                @endif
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
        </div>    @endforeach
    @foreach($last_orders as $last_order)
        <div
            class="modal fade"
            id="orderDetailsModal_{{$last_order->id}}"
            tabindex="-1"
            aria-labelledby="orderDetailsModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1>تفاصيل الطلب</h1>

                        <a
                            href="#"
                            type="button"
                            class="close-popup"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </div>

                    <div class="modal-body">
                        <div class="contain">
                            @if($last_order->product_instrucions != null || $last_order->note !=null)
                                @if($last_order->creator->creator->accept_gifts == true)

                                    <div class="address-contain">
                                        <h2 class="title">تفاصيل العنوان</h2>

                                        <ul class="list">
                                            <li>
                                                <span class="name"> رقم الهاتف: </span>

                                                <span class="data"> {{$last_order->creator->phone}} </span>
                                            </li>

                                            <li>
                                                <span class="name"> العنوان بالتفصيل: </span>

                                                <span class="data">
    {{$last_order->creator->country->name}} , {{$last_order->creator->city->name}} , {{$last_order->creator->creator->address}}
  </span>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            @endif
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> رقم الطلب: </span>

                                        <span class="data"> {{$last_order->id}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> تاريخ الإستلام: </span>

                                        <span class="data"> {{$last_order->delivery_date}} </span>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        @if(auth()->user()->hasRole('creator'))
                                            <span class="name"> اسم العميل: </span>

                                            <span class="data"> {{$last_order->user->name}} </span>
                                        @else
                                            <span class="name"> صانع المحتوى: </span>

                                            <span class="data"> {{$last_order->creator->name}} </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> مدة الفيديو: </span>

                                        <span class="data"> من {{$last_order->video_duration}} </span>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> نوع الفيديو: </span>

                                        <span class="data"> {{$last_order->video_type}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> إسم المنتج: </span>

                                        <span class="data">{{$last_order->product_name}} </span>
                                    </div>
                                </div>

                                <div class="col-6 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> إسم الشركه: </span>

                                        <span class="data"> {{$last_order->company_name}} </span>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-12 mb-2">
                                    <div class="data-contain between-data">
                                        <span class="name"> صورة المنتج: </span>

                                        <a href="{{$last_order->getFirstMediaUrl('product_file')}}" class="custom-btn dark-btn small-btn" download>
                                            <img
                                                src="{{asset('site/assets/images/icons/download.svg')}}"
                                                loading="lazy"
                                                alt=""
                                            />
                                            <span> تحميل الملف </span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-12 mb-2">
                                    <div class="data-contain between-data">
                                        <span class="name"> الشعار: </span>

                                        <a href="{{$last_order->getFirstMediaUrl('product_logo')}}" class="custom-btn dark-btn small-btn" download>
                                            <img
                                                src="{{asset('site/assets/images/icons/download.svg')}}"
                                                loading="lazy"
                                                alt=""
                                            />
                                            <span> تحميل الملف </span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> الوصف: </span>

                                        <p class="desc">
                                            {{$last_order->product_description}}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> التركيز على: </span>

                                        <p class="desc">{{$last_order->product_instructions}}</p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <div class="data-contain">
                                        <span class="name"> الهدية: </span>

                                        <p class="desc">
                                            {{$last_order->note}}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 mb-2">
                                    <p class="price">
                                        <span> اجمالى التكلفة: </span>

                                        <span class="primary"> ${{$last_order->creator->creator->price}} </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endforeach


@endsection
