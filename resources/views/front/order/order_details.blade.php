@extends('layouts.app')
@section('content')
    <main>
        <section class="orders general-section patterns large-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-12 mb-3">
                        <div class="image-contain">

                            <video class="img-gallery" controls oncontextmenu="return false;" controlslist="nodownload">
                                <source src="{{ $order->getFirstMediaUrl('product_video') }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>


                            {{--                            <a--}}
                            {{--                                href="{{ $order->getFirstMediaUrl('product_video')}}"--}}
                            {{--                                data-fancy--}}
                            {{--                                class="video-icon"--}}
                            {{--                            >--}}
                            {{--                            </a>--}}
                        </div>
                    </div>

                    <div class="col-lg-6 col-12 mb-3">
                        <div class="contain">
                            <h1>قام صانع المحتوى {{$order->creator->name}} بالإنتهاء من طلبك</h1>
                            @if($order->status == 'delivered')
                                <p>ملحوظة: لا يمكن تحميل الفيديو إلا فى حالة قبول الطلب.</p>
                                <div class="button-contain">
                                    <a
                                        href="#"
                                        type="button"
                                        data-toggle="modal"
                                        data-target="#orderDetailsModal"
                                        class="custom-btn primary-btn"
                                    >
                                        <span> قبول الطلب </span>
                                    </a>
                                    <a
                                        href="#"
                                        type="button"
                                        data-toggle="modal"
                                        data-target="#filterModal"
                                        class="custom-btn dark-btn"
                                    >
                                        <span> طلب تعديل </span>
                                    </a>
                                    @endif
                                    @if($order->status == 'completed')
                                        <a
                                            href="#"
                                            type="button"
                                            data-toggle="modal"
                                            data-target="#orderDetailsModal"
                                            class="custom-btn primary-btn"
                                        >
                                            <span> تفاصيل الطلب </span>
                                        </a>
                                    @endif
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div
        class="modal fade"
        id="filterModal"
        tabindex="-1"
        aria-labelledby="filterModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>إرسال طلب تعديل</h1>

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
                        <form class="form-contain" method="post" action="{{route('modification.video',$order)}}">
                            @csrf
                            <div class="form-group">
                                <label for=""> إضافة تعديل </label>
                                <div class="form-icon text-area">
                    <textarea
                        name="modification_note"
                        class="form-control px-2"
                        placeholder="أدخل تفاصيل التعديل"
                        id=""
                    ></textarea>
                                </div>
                            </div>

                            <div class="button-contain">
                                <button type="submit" name="submit" class="primary-btn custom-btn">
                                    <span> إرسال طلب تعديل </span>
                                </button>

                                <a
                                    href="#"
                                    data-dismiss="modal"
                                    class="danger-btn custom-btn"
                                >
                                    <span> الرجوع </span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade"
        id="orderDetailsModal"
        tabindex="-1"
        aria-labelledby="orderDetailsModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>تفاصيل الطلب</h1>

                    <a href="#"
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


                        <div class="row">
                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name"> رقم الطلب: </span>

                                    <span class="data"> {{$order->id}} </span>
                                </div>
                            </div>

                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name"> تاريخ الإستلام: </span>

                                    <span class="data"> {{$order->delivery_date}} </span>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> صانع المحتوى: </span>

                                    <span class="data"> {{$order->creator->name}} </span>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> مدة الفيديو: </span>

                                    <span class="data"> {{$order->video_duration}} </span>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> نوع الفيديو: </span>

                                    <span class="data"> {{$order->video_type}} </span>
                                </div>
                            </div>

                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name"> إسم المنتج: </span>

                                    <span class="data"> {{$order->product_name}} </span>
                                </div>
                            </div>


                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name"> إسم الشركة: </span>

                                    <span class="data"> {{$order->company_name}} </span>
                                </div>
                            </div>


                            <div class="col-lg-6 col-12 mb-2">
                                <div class="data-contain between-data">
                                    <span class="name"> صور المنتج: </span>

                                    <div class="flex-image">

                                    
                                    @foreach($order->getMedia('product_file') as $image)
                                        <a href="{{$image->getUrl()}}" target="_blank" download><img
                                                src="{{$image->getUrl()}}"></a>
                                    @endforeach
                                    </div>
                                </div>
                            </div>
                            @if($order->getFirstMediaUrl('product_logo'))
                                <div class="col-lg-6 col-12 mb-2">
                                    <div class="data-contain between-data">
                                        <span class="name"> الشعار: </span>

                                        <a href="{{$order->getFirstMediaUrl('product_logo')}}"
                                           class="custom-btn dark-btn small-btn" download>
                                            <img
                                                src="{{asset('site/assets/images/icons/download.svg')}}"
                                                loading="lazy"
                                                alt=""
                                            />
                                            <span> تحميل الملف </span>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> الوصف: </span>

                                    <p class="desc">
                                        {{$order->product_description}}
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> التركيز على: </span>

                                    <p class="desc">{{$order->product_instructions}}</p>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> الملاحظات: </span>

                                    <p class="desc">
                                        {{$order->note}}
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <p class="price">
                                    <span> اجمالى التكلفة: </span>

                                    <span class="primary"> ${{$order->creator->creator->price}} </span>
                                </p>
                            </div>

                            <div class="col-lg-6 col-12 mb-2">
                                <div class="data-contain between-data">
                                    @if($order->status == 'delivered')
                                        <a type="button" class="custom-btn primary-btn"
                                           href="{{ route('accept.video', $order) }}"
                                           id="download-button"
                                        >
                                            <span> قبول الطلب  </span>
                                        </a>
                                    @elseif($order->status == 'completed')
                                        <a type="button" class="custom-btn primary-btn"
                                           href="{{$order->getFirstMediaUrl('product_video')}}" download>
                                            <span> تحميل الفيديو </span>
                                        </a>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    @if(session('fileUrl'))
        <script>
            // Wait for the page to load and then trigger the download
            window.onload = function () {
                var fileUrl = "{{ session('fileUrl') }}"; // Get the file URL from the session

                // Create an invisible link element
                var link = document.createElement('a');
                link.href = fileUrl;
                link.download = fileUrl.split('/').pop();  // Extract filename from the URL
                document.body.appendChild(link);
                link.click();  // Trigger the download

                // Refresh the page after download
                setTimeout(function () {
                    window.location.reload();  // Reload the page
                }, 500); // Give some time for the download to start before refreshing
            };
        </script>
    @endif

@endpush
