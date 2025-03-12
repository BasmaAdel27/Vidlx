<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="utf-8"/>
    <meta name="description" content="...."/>
    <meta name="author" content="misara adel"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, proxy-revalidate">
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Pragma" content="no-cache">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <title>Vidlx</title>
    <link
        rel="shortcut icon"
        href="{{ asset('site/assets/images/logo/icon.png') }}"
        type="image/x-icon"
    />
    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/animate.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/bootstrap.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/swiper-bundle.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/jquery.fancybox.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/intlTelInput.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/style.css') }}"/>

    @stack('styles')
</head>
<body>
<nav class="navbar">
    <div class="container">
        <div class="contain">
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
          </div>

            <a href="/" class="brand-name">
                <img
                    src="{{ asset('site/assets/images/logo/logo.svg') }}"
                    class="brand-img"
                    loading="lazy"
                    alt=""
                />
            </a>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}"> الرئيسية </a>
                </li>
                @if(auth()->user()?->type == 'client')
                    <li class="nav-item">
                        <a href="{{ route('user.wallet') }}"
                           class="nav-link {{ request()->routeIs('user.wallet') ? 'active' : '' }}">
                            المحفظة
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('get.allOrders') }}"
                           class="nav-link {{ request()->routeIs('get.allOrders') ? 'active' : '' }}">
                            الطلبات
                        </a>
                    </li>
                @elseif(auth()->user()?->hasRole('creator') && auth()->user()?->creator?->step == '3')
                    <li class="nav-item">
                        <a href="{{ route('creator.newOrders') }}"
                           class="nav-link {{ request()->routeIs('creator.newOrders') ? 'active' : '' }}">
                            الطلبات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.index') }}"
                           class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                            لوحة التحكم
                        </a>
                    </li>
                @endif
{{--                <li class="nav-item">--}}
{{--                    <a href="{{ route('page.show', ['slug' => 'privacy']) }}"--}}
{{--                       class="nav-link {{ request()->is('page/privacy') ? 'active' : '' }}">--}}
{{--                        سياسة الخصوصية--}}
{{--                    </a>--}}
{{--                </li>--}}
                <li class="nav-item">
                    <a href="https://api.whatsapp.com/send?phone={{$settings['phone']}}" class="nav-link"> الدعم
                        الفنى </a>
                </li>

                <li class="nav-item">
                        <a href="{{route('blog.index')}}"
                           class="nav-link">
                            المدونة
                        </a>
                    </li>
                 <li class="nav-item">
                        <a href="{{route('site.faqs')}}"
                           class="nav-link">
                            الأسئله الشائعه
                        </a>
                    </li>

                <li class="nav-item mobile-only">
                    @guest
                        @if (Route::has('login'))
                            <div class="buttons-contain">


                                <a href="{{route('show.login')}}" class="custom-btn light-btn mobile-button">
                                    <span> تسجيل دخول </span>
                                </a>

                                <a href="{{ route('register-type') }}" class="custom-btn primary-btn mobile-button">
                                    <span> أنشئ حسابك الآن  </span>
                                </a>
                            </div>
                        @endif

                    @else
                        <div class="buttons-contain">
                            @if(auth()->user()->type =='client')
                                <a href="{{route('list.favorites')}}" class="icons">
                                    <img
                                        src="{{asset('site/assets/images/icons/heart.svg')}}"
                                        class="light-filter"
                                        loading="lazy"
                                        alt="المفضلة"
                                        title="المفضلة"
                                    />
                                </a>
                            @endif
                            @if(auth()->user()->type == 'creator' || auth()->user()->type =='client')

                                <a href="{{route('all.notifications')}}" class="notifications icons">
                                    <img
                                        src="{{asset('site/assets/images/icons/notification.svg')}}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <span> {{count(auth()->user()->unreadNotifications)}} </span>
                                </a>

                            @endif
                            <a href="{{route('logout-site')}}" class="icons">
                                <img
                                    src="{{asset('site/assets/images/icons/logout.svg')}}"
                                    loading="lazy"
                                    alt="تسجيل الخروج"
                                    title="تسجيل الخروج"
                                />
                            </a>


                            @if(auth()->user()->hasRole('creator'))
                                <a href="{{route('creator.profile',auth()->user()->creator->id)}}"
                                   class="custom-btn primary-btn">
                                    <img src="{{asset('site/assets/images/icons/user.svg')}}" loading="lazy" alt=""/>
                                    <span> {{ explode(" ", auth()->user()->name)[0] }} </span>
                                </a>
                            @else
                                <a href="{{route('show.profile',auth()->user()->id)}}" class="custom-btn primary-btn">
                                    <img src="{{asset('site/assets/images/icons/user.svg')}}" loading="lazy" alt=""/>
                                    <span> {{ explode(" ", auth()->user()->name)[0] }} </span>
                                </a>
                    @endif
                    @endguest
                </li>
            </ul>

            <!--
              if user is logged in well appear this div
            -->

            @guest
                @if (Route::has('login'))
                    <div class="buttons-contain mobile-none">


                        <a href="{{route('show.login')}}" class="custom-btn light-btn mobile-button">
                            <span> تسجيل دخول </span>
                        </a>

                        <a href="{{ route('register-type') }}" class="custom-btn primary-btn mobile-button">
                            <span> أنشئ حسابك الآن  </span>
                        </a>
                    </div>
                @endif

            @else
                <div class="buttons-contain mobile-none">
                    @if(auth()->user()->type =='client')
                        <a href="{{route('list.favorites')}}" class="icons">
                            <img
                                src="{{asset('site/assets/images/icons/heart.svg')}}"
                                class="light-filter"
                                loading="lazy"
                                alt="المفضلة"
                                title="المفضلة"
                            />
                        </a>
                    @endif
                    @if(auth()->user()->type == 'creator' || auth()->user()->type =='client')

                        <a href="{{route('all.notifications')}}" class="notifications icons">
                            <img
                                src="{{asset('site/assets/images/icons/notification.svg')}}"
                                loading="lazy"
                                alt=""
                            />

                            <span> {{count(auth()->user()->unreadNotifications)}} </span>
                        </a>

                    @endif
                    <a href="{{route('logout-site')}}" class="icons">
                        <img
                            src="{{asset('site/assets/images/icons/logout.svg')}}"
                            loading="lazy"
                            alt="تسجيل الخروج"
                            title="تسجيل الخروج"
                        />
                    </a>


                    @if(auth()->user()->hasRole('creator'))
                        <a href="{{route('creator.profile',auth()->user()->creator->id)}}"
                           class="custom-btn primary-btn">
                            <img src="{{asset('site/assets/images/icons/user.svg')}}" loading="lazy" alt=""/>
                            <span> {{ explode(" ", auth()->user()->name)[0] }} </span>
                        </a>
                    @else
                        <a href="{{route('show.profile',auth()->user()->id)}}" class="custom-btn primary-btn">
                            <img src="{{asset('site/assets/images/icons/user.svg')}}" loading="lazy" alt=""/>
                            <span> {{ explode(" ", auth()->user()->name)[0] }} </span>
                        </a>
                    @endif
                    @endguest
                </div>
        </div>
    </div>
</nav>

@yield('content')


<footer id="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-12 mb-3">
                <div class="contain">
                    <a href="/" class="brand-name">
                        <img src="{{ asset('site/assets/images/logo/logo.svg') }}" loading="lazy" alt=""/>
                    </a>

                    <p>
                        قم ببناء علامة تجارية يثق بها عملائك ويوصون بها لتحقيق اهدافك في المبيعات. أثبتت الدراسات أن 79٪
                        من العملاء يتشجعون على الشراء عندما يكون الفيديو مصنوع من قبل المؤثرين او صناع المحتوى الـ UGC.
                    </p>

                    <ul class="socail">
                        @if($settings['facebook_link'])
                            <li>
                                <a href="{{$settings['facebook_link']}}">
                                    <img
                                        src="{{ asset('site/assets/images/footer/facebook.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </a>
                            </li>
                        @endif
                        @if($settings['instagram_link'])
                            <li>
                                <a href="{{$settings['instagram_link']}}">
                                    <img
                                        src="{{ asset('site/assets/images/footer/insta.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </a>
                            </li>
                        @endif
                        {{--                        @if($settings['linkedin_link'])--}}
                        {{--                            <li>--}}
                        {{--                                <a href="{{$settings['linkedin_link']}}">--}}
                        {{--                                    <img--}}
                        {{--                                        src="{{ asset('site/assets/images/footer/linked.svg') }}"--}}
                        {{--                                        loading="lazy"--}}
                        {{--                                        alt=""--}}
                        {{--                                    />--}}
                        {{--                                </a>--}}
                        {{--                            </li>--}}
                        {{--                        @endif--}}
                        {{--                        @if($settings['snap_link'])--}}
                        {{--                        <li>--}}
                        {{--                            <a href="{{$settings['snap_link']}}">--}}
                        {{--                                <img--}}
                        {{--                                    src="{{ asset('site/assets/images/footer/snap.svg') }}"--}}
                        {{--                                    loading="lazy"--}}
                        {{--                                    alt=""--}}
                        {{--                                />--}}
                        {{--                            </a>--}}
                        {{--                        </li>--}}
                        {{--                        @endif--}}
                        @if($settings['tiktok_link'])
                            <li>
                                <a href="{{$settings['tiktok_link']}}">
                                    <img
                                        src="{{ asset('site/assets/images/footer/tiktok.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </a>
                            </li>
                        @endif
                        @if($settings['twitter_link'])
                            <li>
                                <a href="{{$settings['twitter_link']}}">
                                    <img
                                        src="{{ asset('site/assets/images/footer/x.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-6 mb-3 padding-shape">
                <div class="contain">
                    <h2>الروابط السريعة</h2>

                    <ul class="links">
                        <li>
                            <a href="/"> الرئيسية </a>
                        </li>
                        @if(auth()->user()?->type == 'client')
                            <li>
                                <a href="{{route('get.allOrders')}}"> الطلبات </a>
                            </li>
                        @endif

                        @foreach($staticPages as $page)
                            <li>
                                <a href="{{route('page.show',['slug'=>$page->slug])}}">
                                    {{ $page->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-6 mb-3 padding-shape">
                <div class="contain">
                    <h2>تواصل معنا</h2>

                    <ul class="links">

                        <li>
                            <a href="https://api.whatsapp.com/send?phone={{$settings['phone']}}"
                               target="_blank">{{$settings['phone']}}  </a>
                        </li>

                        <li>
                            <a href="mailto:{{$settings['contact_email']}}"
                               target="_blank"> {{$settings['contact_email']}} </a>
                        </li>
                    </ul>

                    <h2 class="mt-3">أو إمسح الكود</h2>

                    <div class="qr-contain">
                        <img src="{{ url('storage/'.$settings["qr_code"]) }}" loading="lazy" alt=""/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="{{ asset('site/assets/js/lib/jquery4.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/popper.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/bootstrap.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/jquery.fancybox.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/intlTelInput.js') }}"></script>
<script src="{{ asset('site/assets/js/main.js') }}"></script>
@stack('scripts')


</body>
</html>
