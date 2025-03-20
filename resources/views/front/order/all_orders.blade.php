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
                                        <?php
                                        $duration_setting = \App\Models\Setting::where('key','duration_to_cancel')->first();
                                        $cancellationPeriod=$duration_setting->value;
                                        $cancellationDeadline = \Carbon\Carbon::parse($current_order->created_at)->addMinutes($cancellationPeriod);
                                        ?>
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
                                        @if(now() < $cancellationDeadline)
                                        <a
                                                href="#"
                                                type="button"
                                                data-toggle="modal"
                                                data-target="#cancelOrderModal_{{$current_order->id}}"
                                                class="custom-btn danger-btn"
                                            >
                                                <span> إلغاء الخدمة (<span class="data primary-color" id="countdown_{{$current_order->id}}"></span>) </span>
                                            </a>
                                        @endif
                                    @elseif($current_order->status == 'creating')
                                        <div class="badge orange">قيدالتنفيذ</div>
                                    @elseif($current_order->status == 'editing')
                                        <div class="badge orange">مرحلة المونتاج</div>
                                    @elseif($current_order->status == 'delivered')
                                        <div class="badge orange">تم التسليم</div>

                                    @if($current_order->status =='delivered')
                                            <a
                                                href="{{route('details.order',$current_order->id)}}"
                                                class="custom-btn primary-btn"
                                            >
                                                <span> عرض الطلب </span>
                                            </a>
                                        @endif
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
                                                <a
                                                    href="{{route('details.order',$last_order->id)}}"
                                                    class="custom-btn primary-btn"
                                                >
                                                    <span> عرض الطلب </span>
                                                </a>
                                            @elseif($last_order->status == 'canceled' )
                                                <div class="badge red">تم الإلغاء</div>
                                            @elseif($last_order->status == 'declined' )
                                                <div class="badge red">تم الرفض</div>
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

                            <div class="col-lg-12 col-12 mb-2">
                                <div class="data-contain between-data">
                                    <span class="name"> صور المنتج: </span>

                                    <div class="flex-image">


                                    @foreach($current_order->getMedia('product_file') as $image)
                                        <a href="{{$image->getUrl()}}" target="_blank" download><img
                                                src="{{$image->getUrl()}}" ></a>
                                    @endforeach
                                    </div>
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
    id="cancelOrderModal_{{$current_order->id}}"
    tabindex="-1"
    aria-labelledby="cancelOrderModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1>إلغاء الطلب</h1>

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
                    <p>هل انت متأكد من إلغاء هذا الطلب؟</p>

                    <div class="button-contain">
                        @if(isset($current_order))
                            <a href="{{route('decline.order',$current_order->id)}}"
                            class="custom-btn danger-btn">
                                <span> إلغاء الطلب </span>
                            </a>
                        @endif

                        <a href="#" data-dismiss="modal" class="custom-btn primary-btn">
                            <span> الرجوع </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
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
@push('scripts')
<script>
// Get the cancellation deadline for each order and update the countdown
@foreach($current_orders as $current_order)
const cancellationDeadline_{{$current_order->id}} = @json(\Carbon\Carbon::parse($current_order->created_at)->addMinutes($cancellationPeriod)->timestamp * 1000);

const countdownInterval_{{$current_order->id}} = setInterval(function() {
const now = new Date().getTime();  // Get the current time in milliseconds
const timeRemaining = cancellationDeadline_{{$current_order->id}} - now;  // Calculate the remaining time for this order

if (timeRemaining <= 0) {
clearInterval(countdownInterval_{{$current_order->id}});  // Stop the countdown when it reaches zero

document.querySelector('[data-target="#cancelOrderModal_{{$current_order->id}}"]').style.display = 'none';
} else {
// Calculate hours, minutes, and seconds
const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

// Display the countdown in the format HH:MM:SS for this order
document.getElementById('countdown_{{$current_order->id}}').innerText =
  `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
}
}, 1000);  // Update the countdown every second for this order
@endforeach
</script>
@endpush
