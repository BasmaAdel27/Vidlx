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
                                                        <!--add class yellow for waiting-->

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
                                                                <span class="name"> صانع المحتوى: </span>

                                                                <span class="data primary-color">
                                                            {{$current_order->creator->name}}
                                                        </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> السعر: </span>

                                                                <span class="data primary-color"> ${{$current_order->creator->creator->price}} </span>
                                                            </li>
                                                                <?php
                                                                $duration_setting = \App\Models\Setting::where('key','duration_to_cancel')->first();
                                                                $cancellationPeriod=$duration_setting->value;
                                                                $cancellationDeadline = \Carbon\Carbon::parse($current_order->created_at)->addMinutes($cancellationPeriod);                                                        ?>
                                                            <li>
                                                                @if($current_order->status == 'new')

                                                                    <span class="name"> يمكنك الإلغاء خلال: </span>
                                                                    <span class="data primary-color" id="countdown_{{$current_order->id}}"></span>
                                                                @endif
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    @if(now() < $cancellationDeadline)
                                                        @if($current_order->status == 'new')
                                                            <!-- If before deadline, show the cancel button -->
                                                            <a href="#"
                                                               data-toggle="modal"
                                                               data-target="#cancelOrderModal_{{$current_order->id}}"
                                                               class="custom-btn danger-btn small-btn">
                                                                <span> إلغاء الخدمة </span>
                                                            </a>
                                                        @else
                                                            <div class="custom-btn gray-btn small-btn">
                                                                <span> إلغاء الخدمة </span>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <!-- If after deadline, show a disabled or gray button -->
                                                        <div class="custom-btn gray-btn small-btn">
                                                            <span> إلغاء الخدمة </span>
                                                        </div>
                                                    @endif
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
                                                        <!--add class yellow for waiting-->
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
                                                                <span class="name"> صانع المحتوى: </span>

                                                                <span class="data primary-color">
                                                            {{$last_order->creator->name}}
                                                        </span>
                                                            </li>

                                                            <li>
                                                                <span class="name"> السعر: </span>

                                                                <span class="data primary-color"> ${{$last_order->creator->creator->price}} </span>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    @if($last_order->status != 'declined' && $last_order->status != 'canceled')
                                                        <a
                                                            href="{{route('details.order',$last_order->id)}}"
                                                            class="custom-btn primary-btn small-btn"
                                                        >
                                                            <span> عرض الطلب </span>
                                                        </a>
                                                    @endif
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
                                    <a href="{{route('decline.order',$current_order->id)}}" class="custom-btn danger-btn">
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
                document.getElementById('countdown_{{$current_order->id}}').innerText = "وقت الإلغاء انتهى";  // Show "Time's up" message for this order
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
