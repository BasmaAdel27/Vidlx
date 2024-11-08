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
                                src="{{asset('site/assets/images/logo/icon.png')}}"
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
                                <img src="{{ asset('site/assets/images/icons/cart.svg') }}" loading="lazy" alt="" />
                                <span> طلب الخدمة </span>
                            </a>
                            <a href="{{ route('show.login') }}" class="custom-btn dark-btn small-btn">
                                <img src="{{ asset('site/assets/images/icons/gift.svg') }}" loading="lazy" alt="" />
                                <span> إرسال هديه </span>
                            </a>
                        @else
                            <a href="add-request.html" class="custom-btn primary-btn small-btn">
                                <img src="{{ asset('site/assets/images/icons/cart.svg') }}" loading="lazy" alt="" />
                                <span> طلب الخدمة </span>
                            </a>
                        @if($creator->accept_gifts == true)
                            <a href="#" data-toggle="modal" data-target="#giftModal" class="custom-btn dark-btn small-btn">
                                <img src="{{ asset('site/assets/images/icons/gift.svg') }}" loading="lazy" alt="" />
                                <span> إرسال هديه </span>
                            </a>
                            @endif
                        @endguest

                    </div>

                </div>

            </div>

            <div class="profile-details">
                <div class="row">
                    <div class="col-lg-6 col-12 mb-3">
                        @if($creator->hide_social_media == false)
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
                        <ul class="scrolled-img">
                            @foreach($videos as $video)
                                <li>
                                <a
                                    href="{{$video->geturl()}}"
                                    data-fancybox
                                    class="icon-img"
                                >
                                    @if($video)
                                        <video   loading="lazy"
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
                            @foreach($orders as $order)
                                    @if($order->hasMedia('product_video'))
                                        @foreach($order->getMedia('product_video') as $order_video)

                                        <li>
                                        <a
                                            href="{{$video->geturl()}}"
                                            data-fancybox
                                            class="icon-img"
                                        >
                                            @if($video)
                                                <video   loading="lazy"
                                                         class="gallery-img"
                                                         alt="" controls>
                                                    <source
                                                        src="{{ $video->getUrl() }}" type="video/mp4"
                                                    >
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif

                                        </a>
                                    </li>
                            @endforeach

                            @endif
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection
