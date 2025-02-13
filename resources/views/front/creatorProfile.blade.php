@extends('layouts.app')
@section('content')

    <main>
        <section class="influencer-profile general-section large-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-12 mb-3">
                        <div class="profile-data">
                            <div class="image-contain">
                                <img
                                    src="{{$creator->user->getUserAvatar()}}"
                                    loading="lazy"
                                    alt=""
                                />
                            </div>

                            <div class="data">
                                <h2>{{$creator->user->name}}</h2>

                                <br>
                                <ul class="list">
                                    @foreach($categories as $category)
                                        <li>{{$category->name}}</li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12 mb-3">
                        <div class="button-contain">
                            @guest
                                <a href="{{ route('show.login') }}" class="custom-btn primary-btn small-btn">
                                    <img src="{{ asset('site/assets/images/icons/bag.svg') }}" loading="lazy" alt=""/>
                                    <span> طلب الخدمة </span>
                                </a>
                                <a href="{{ route('show.login') }}" class="custom-btn dark-btn small-btn">
                                    <img src="{{ asset('site/assets/images/icons/gift.svg') }}" loading="lazy" alt=""/>
                                    <span> إرسال المنتج كهدية </span>
                                </a>
                            @else
                                @if(auth()->user()->type == 'client')
                                    <a href="{{route('order.page',$creator->id)}}"
                                       class="custom-btn primary-btn small-btn">
                                        <img src="{{ asset('site/assets/images/icons/bag.svg') }}" loading="lazy"
                                             alt=""/>
                                        <span> طلب الخدمة </span>
                                    </a>
                                    @if($creator->accept_gifts == true)
                                        <a href="#" data-toggle="modal" data-target="#giftModal"
                                           class="custom-btn dark-btn small-btn">
                                            <img src="{{ asset('site/assets/images/icons/gift.svg') }}" loading="lazy"
                                                 alt=""/>
                                            <span> إرسال المنتج كهدية </span>
                                        </a>
                                    @endif
                                @endif
                                @if(auth()->user()->hasRole('creator'))
                                    <a href="{{ route('show.profile',$creator->user->id) }}"
                                       class="custom-btn dark-btn small-btn" style="padding: 25px;
                                            margin-bottom: 62px;width: 200px !important;">
                                        <img src="{{ asset('site/assets/images/icons/user.svg') }}" loading="lazy"
                                             alt=""/>
                                        <span> تعديل الملف الشخصي </span>
                                    </a>
                                @endif
                            @endguest

                            <div class="tag">
                                <img src="{{ asset('site/assets/images/icons/tag.svg') }}" 
                                class="tag-img"
                                loading="lazy"  alt="" />
                            </div>
                        </div>

                    </div>

                </div>

                <div class="profile-details">
                    <div class="row">
                        <div class="col-lg-6 col-12 mb-3">
                            @if($creator->hide_social_media == true)
                                <ul class="socail">
                                    @if($creator->instagram)
                                        <li>
                                            <a href="{{$creator->instagram}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/insta.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif
                                    @if($creator->linkedin)
                                        <li>
                                            <a href="{{$creator->linkedin}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/linked.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif
                                    @if($creator->snapchat)
                                        <li>
                                            <a href="{{$creator->snapchat}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/snap.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif

                                    @if($creator->facebook)
                                        <li>
                                            <a href="{{$creator->facebook}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/facebook.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif

                                    @if($creator->tiktok)
                                        <li>
                                            <a href="{{$creator->tiktok}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/tiktok.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif
                                    @if($creator->twitter)
                                        <li>
                                            <a href="{{$creator->twitter}}">
                                                <img
                                                    src="{{asset('site/assets/images/footer/x.svg')}}"
                                                    loading="lazy"
                                                    alt=""
                                                />
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            @endif
                            <div class="data-pricing">
                                <p class="price">
                                    السعر:

                                    <span> $ {{$creator->price}} </span>
                                </p>

                                <p class="desc">
                                    هذا السعر يشمل فيديو واحد مدة الفيديو تتراوح بين 30 الى 60
                                    ثانيه.
                                </p>
                            </div>

                            <div class="cv">
                                <span> السيرة الذاتية: </span>

                                <p>
                                    {{$creator->user->bio}}
                                </p>
                            </div>

                            <div class="additional-data">
                                <span> بيانات إضافية: </span>

                                <ul class="list">
                                    <li>{{$creator->user->country->name}} / {{$creator->user->city->name}}</li>

                                    <li>{{$creator->user->calculateAge($creator->user->birth_of_date)}} سنه</li>

                                    <li>{{__('lang.'.$creator->user->gender)}}</li>
                                </ul>
                            </div>

                            <div class="additional-data">
                                <span> اماكن التصوير: </span>

                                <ul class="list">
                                    @foreach($filming_locations as $filming_location)
                                        <li>{{$filming_location->name}}</li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mb-3 border-data">
                            <div class="heading">
                                <h1>
                                    معرض أعمالى مع

                                    <span> Vidlx </span>
                                </h1>
                            </div>

                            <div class="swiper swiper-header">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="icon-img">
                                        <video loading="lazy"
                                                       class="gallery-img"
                                                       alt="" controls>
                                                    <source
                                                        src="#" type="video/mp4"
                                                    >
                                                    Your browser does not support the video tag.
                                                </video>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="icon-img">
                                        <video loading="lazy"
                                                       class="gallery-img"
                                                       alt="" controls>
                                                    <source
                                                        src="#" type="video/mp4"
                                                    >
                                                    Your browser does not support the video tag.
                                                </video>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="icon-img">
                                        <video loading="lazy"
                                                       class="gallery-img"
                                                       alt="" controls>
                                                    <source
                                                        src="#" type="video/mp4"
                                                    >
                                                    Your browser does not support the video tag.
                                                </video>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-pagination"></div>
                            </div>

                            <ul class="scrolled-img">
                                @foreach($videos as $video)
                                    <li>
                                        <a
                                            href="{{$video->geturl()}}"
                                            data-fancybox
                                            class="icon-img"
                                        >
                                            @if($video)
                                                <video loading="lazy"
                                                       class="gallery-img"
                                                       alt="" controls>
                                                    <source
                                                        src="{{ $video->getUrl() }}" type="video/mp4"
                                                    >
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif

                                            {{--                                    <div class="video-icon">--}}
                                            {{--                                        <img--}}
                                            {{--                                            src="{{asset('site/assets/images/icons/video.svg')}}"--}}
                                            {{--                                            loading="lazy"--}}
                                            {{--                                            alt=""--}}
                                            {{--                                        />--}}
                                            {{--                                    </div>--}}
                                        </a>
                                    </li>
                                @endforeach
                                @if($orders->isNotEmpty())
                                    @foreach($orders as $order)
                                     @if($order->status == 'completed')
                                        @if($order->hasMedia('product_video'))
                                            @foreach($order->getMedia('product_video') as $order_video)

                                                <li>
                                                    <a
                                                        href="{{$order_video->geturl()}}"
                                                        data-fancybox
                                                        class="icon-img"
                                                    >
                                                        @if($order_video)
                                                            <video loading="lazy"
                                                                   class="gallery-img"
                                                                   alt="" controls>
                                                                <source
                                                                    src="{{ $order_video->getUrl() }}" type="video/mp4"
                                                                >
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        @endif

                                                    </a>
                                                </li>
                                            @endforeach

                                        @endif
                                            @endif
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <div
        class="modal fade"
        id="giftModal"
        tabindex="-1"
        aria-labelledby="giftModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>إرسال المنتج كهدية </h1>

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
                        <p>
                            يمكنك ارساله هديه لصانع المحتوى لكن لن تتمكن من الحصول على
                            بيانات العنوان الا بعد قبول صانع المحتوى هذا الطلب نظرا منا
                            للحفاظ على خصوصيه عملاء Vidlx.
                        </p>

                        <form class="form-contain mt-3" action="{{route('send.gift')}}" method="post">
                            @csrf
                            <input type="hidden" value="{{$creator->user->id}}" name="user_id">

                            <div class="form-group">
                                <label for=""> تفاصيل الهدية </label>
                                <div class="form-icon text-area">
                                    <img
                                        src="{{asset('site/assets/images/icons/gift.svg')}}"
                                        loading="lazy"
                                        alt=""
                                        class="icon"
                                    />

                                    <textarea
                                        name="gift_details"
                                        class="form-control"
                                        placeholder="تفاصيل الهدية"
                                        id=""
                                    ></textarea>
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="custom-btn primary-btn w-100 mt-3"
                            >
                                <span> إرسال طلب إستلام هدية </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModal"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="contain">
                        <img src="{{asset('site/assets/images/icons/done.svg')}}" loading="lazy" alt=""/>
                        <h1>تم إرسال الهدية بنجاح</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    @if(session('send_gift'))
        <script>
            $(document).ready(function () {
                // Ensure the modal shows up after the document is ready
                $('#successModal').modal('show');
            });
        </script>
    @endif

@endpush
