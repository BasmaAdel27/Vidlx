@extends('layouts.app',['title'=>"الرئيسية"])
@section('content')

    <main>
        <header>
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="contain">
                            <h1>
                                مكان واحد حيث يلتقي
                                <span> الإبداع </span>
                                مع النجاح.
                            </h1>

                            <p>
                                مرحباً بكم في Vidlx، المنصة الرائدة في الحصول على إعلانات UGC
                                . نحن نقدم حلولاً مبتكرة لتعزيز علامتك التجارية من خلال محتوى
                                إبداعي، فريد، ومؤثر من صنع مستخدميكم. تقوم منصتنا بربطكم
                                بجمهور واسع من صناع المحتوى يساهم في ترويج منتجاتكم وخدماتكم
                                بشكل طبيعي وموثوق. في Vidlx، نعمل على تمكينك من الوصول إلى
                                عملاء جدد وبناء علاقات قوية مع الجمهور المستهدف سواء لمنتجك أو
                                علامتك التجارية أو موقعك الإلكترونى. نقدم دعم كامل و مجانى
                                لمونتاج الفيديوهات لكى تصل لجمهورك بشكل جذاب. انضموا إلى Vidlx
                                الآن واكتشفوا كيف يمكن لإعلانات المحتوى الذي ينشئه المستخدمون
                                أن تحوّل مسار علامتكم التجارية نحو النجاح، بطرق إبداعية،
                                أصيلة، وعصرية.
                            </p>

                            <!--appear only when user login-->

                            <!-- <a href="#" data-toggle="modal"
                                data-target="#filterModal" class="custom-btn primary-btn">
                              <span>
                                إطلب فيديو الآن
                              </span>
                            </a> -->

                            <!--appear only when user is browsing -->
                        @guest
                            <div class="button-contain">
                                <a href="{{ route('register-page',['type'=>'user']) }}" class="custom-btn primary-btn">
                                    <img
                                            src="{{  asset('site/assets/images/icons/cart.svg') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                    <span> سجل كعلامة تجارية </span>
                                </a>

                                <a href="{{ route('register-page',['type'=>'creator']) }}" class="custom-btn primary-btn">
                                    <img
                                            src="{{ asset('site/assets/images/icons/application.svg') }}"
                                            loading="lazy"
                                            alt=""
                                    />

                                    <span> سجل كصانع محتوى </span>
                                </a>
                            </div>
                        @endguest
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="about general-section patterns">
            <div class="container">
                <div class="heading">
                    <h1>
                        ماذا نقدم فى

                        <span> Vidlx </span>
                    </h1>
                </div>

                <div class="row">
                    @foreach($services as $service)
                    <div class="col-lg-4 col-12 mb-3">
                        <div class="box">
                            <div class="image-contain">
                                <img
                                        src="{{$service->getServiceImage()}}"
                                        loading="lazy"
                                        alt=""
                                />
                            </div>

                            <div class="contain">
                                <h2>{{$service->title}}</h2>

                                <p>
                                    {{$service->description}}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </section>

        <section class="influencer general-section py-0" id="search_result">
            <div class="container">
                <div class="flex-buttons">
                    <div class="heading">
                        <h1>
                            باقة من أفضل

                            <span> المؤثرين </span>
                        </h1>
                    </div>

                    <form action="" class="form-contain" method="get">
                        <div class="form-group">
                            <div class="form-icon">
                                <img
                                        src="{{ asset('site/assets/images/forms/search.svg') }}"
                                        loading="lazy"
                                        class="icon"
                                        alt=""
                                />

                                <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ابحث عن صانع المحتوى"
                                        id="search"
                                        name="q"
                                        value="{{request()->get('q')}}"
                                />

                                <a
                                        href="#"
                                        type="button"
                                        class="icon-contain"
                                        data-toggle="modal"
                                        data-target="#filterModal"
                                >
                                    <img
                                            src="{{ asset('site/assets/images/forms/setting.svg') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            @if($creators->isNotEmpty())
                <div class="swiper swiper-influencers">
                    <div class="swiper-wrapper" >
                        @foreach($creators as $creator)
                        <div class="swiper-slide" >
                            <a href="{{route('creator.profile',$creator->id)}}" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{ $creator->user->getUserAvatar()}}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </div>

                                <h2>{{$creator->user->name}}</h2>

                                <p>
                                    <span> ${{$creator->price}} </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="row">
                    <div class="col-lg-6 col-12 mx-auto">
                        <div class="empty-data">
                            <img
                                src="{{asset('site/assets/images/icons/empty.svg')}}"
                                loading="lazy"
                                alt=""
                            />

                            <h2>لا يوجد بيانات لعرضها</h2>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </section>

        <section class="gallery general-section patterns">
            <div class="container">
                <div class="flex-buttons">
                    <div class="heading">
                        <h1>
                            معرض أعمال
                            <span> Vidlex </span>
                        </h1>
                    </div>
                   @guest
                        <a
                        href="{{route('show.login')}}"
                        class="custom-btn primary-btn"
                    >
                        <span> إطلب فيديو الآن </span>
                    </a>
                    @else
                        <a
                            href="#"
                            data-toggle="modal"
                            data-target="#filterModal"
                            class="custom-btn primary-btn"
                        >
                            <span> إطلب فيديو الآن </span>
                        </a>
                    @endguest
                </div>

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="icon-contain">
                        <div class="icon">
                            <img
                                src="{{  asset('site/assets/images/forms/setting.svg') }}"
                                loading="lazy"
                                alt=""
                            />
                        </div>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link active category-link"
                            id="home-tab"
                            data-toggle="tab"
                            href="#home"
                            role="tab"
                            aria-controls="home"
                            aria-selected="true"
                        >
                            الكل
                        </a>
                    </li>
                @foreach($categories as $category)
                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link category-link"
                            id="category-{{$category->id}}"
                            data-category-id="{{$category->id}}"
                            data-toggle="tab"
                            role="tab"
                            aria-selected="false"
                        >
                            {{$category->name}}
                        </a>
                    </li>
                @endforeach

                </ul>

                <div class="tab-content" id="myTabContent">
                    <div
                        class="tab-pane fade show active"
                        id="home"
                        role="tabpanel"
                        aria-labelledby="home-tab"
                    >
                        <div class="swiper swiper-gallery">
                            <div class="swiper-wrapper" id="gallery">
                                @foreach($galleries as $gallery)
                                <div class="swiper-slide">
                                    <a
                                        href="{{ $gallery->getFirstMediaUrl('galleries')}}"
                                        data-fancybox="images"
                                        class="gallery-box"
                                        target="_blank"
                                    >
                                        <video class="gallery-img" controls>
                                            <source src="{{ $gallery->getFirstMediaUrl('galleries') }}"  type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>

                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="profile"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="profile-tab"--}}
{{--                    >--}}
{{--                        <div class="swiper swiper-gallery">--}}
{{--                            <div class="swiper-wrapper">--}}
{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact-tab"--}}
{{--                    >--}}
{{--                        <div class="swiper swiper-gallery">--}}
{{--                            <div class="swiper-wrapper">--}}
{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact1"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact1-tab"--}}
{{--                    >--}}
{{--                        <div class="swiper swiper-gallery">--}}
{{--                            <div class="swiper-wrapper">--}}
{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_1.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_1.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_2.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_2.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-slide">--}}
{{--                                    <a--}}
{{--                                        href="assets/images/gallery/gallery_3.png"--}}
{{--                                        data-fancybox="images"--}}
{{--                                        class="gallery-box"--}}
{{--                                    >--}}
{{--                                        <img--}}
{{--                                            src="assets/images/gallery/gallery_3.png"--}}
{{--                                            loading="lazy"--}}
{{--                                            class="gallery-img"--}}
{{--                                            alt=""--}}
{{--                                        />--}}

{{--                                        <div class="icon">--}}
{{--                                            <img--}}
{{--                                                src="assets/images/icons/video.svg"--}}
{{--                                                loading="lazy"--}}
{{--                                                alt=""--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact2"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact2-tab"--}}
{{--                    >--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-12 mx-auto">--}}
{{--                                <div class="empty-data">--}}
{{--                                    <img--}}
{{--                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"--}}
{{--                                        loading="lazy"--}}
{{--                                        alt=""--}}
{{--                                    />--}}

{{--                                    <h2>لا يوجد بيانات لعرضها</h2>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact3"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact3-tab"--}}
{{--                    >--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-12 mx-auto">--}}
{{--                                <div class="empty-data">--}}
{{--                                    <img--}}
{{--                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"--}}
{{--                                        loading="lazy"--}}
{{--                                        alt=""--}}
{{--                                    />--}}

{{--                                    <h2>لا يوجد بيانات لعرضها</h2>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact4"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact4-tab"--}}
{{--                    >--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-12 mx-auto">--}}
{{--                                <div class="empty-data">--}}
{{--                                    <img--}}
{{--                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"--}}
{{--                                        loading="lazy"--}}
{{--                                        alt=""--}}
{{--                                    />--}}

{{--                                    <h2>لا يوجد بيانات لعرضها</h2>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div--}}
{{--                        class="tab-pane fade"--}}
{{--                        id="contact5"--}}
{{--                        role="tabpanel"--}}
{{--                        aria-labelledby="contact5-tab"--}}
{{--                    >--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-12 mx-auto">--}}
{{--                                <div class="empty-data">--}}
{{--                                    <img--}}
{{--                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"--}}
{{--                                        loading="lazy"--}}
{{--                                        alt=""--}}
{{--                                    />--}}

{{--                                    <h2>لا يوجد بيانات لعرضها</h2>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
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
                <div class="modal-body">
                    <div class="contain">
                        <h1>مرشح البحث</h1>

                        <form class="form-contain mt-3" method="get" action="{{route('creator.search')}}">
                            <div class="form-group">
                                <div class="form-icon">
                                    <img
                                        src="{{  asset('site/assets/images/icons/search.svg') }}"
                                        loading="lazy"
                                        alt=""
                                        class="icon"
                                    />

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ابحث عن صانع المحتوى"
                                        name="name"
                                    />
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> السعر </label>

                                <div class="row">
                                    <div class="col-6 px-2">
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="من"
                                                name="price_min"
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                    </div>

                                    <div class="col-6 px-2">
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="إلى"
                                                name="price_max"
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> التصنيف </label>

                                <div class="form-icon select-data">
                                    <select name="categories[]" class="form-control px-2" id="categorySelect" multiple>
                                        <option value="" selected>اختر من فضلك</option>
                                        <option value="all">الكل</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> الجنس </label>

                                <div class="form-icon select-data">
                                    <select name="gender[]" class="form-control px-2" id="" multiple>

                                        <option value="" selected>اختر من فضلك</option>
                                        <option value="female">أنثى</option>
                                        <option value="female">ذكر</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for=""> السن </label>

                                        <div class="row">
                                            <div class="col-6 px-2">
                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="من"
                                                        name="age_from"
                                                    />
                                                </div>
                                            </div>

                                            <div class="col-6 px-2">
                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="الي"
                                                        name="age_to"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 px-2">
                                    <div class="form-group">
                                        <label for=""> الدولة </label>

                                        <div class="form-icon select-data">
                                            <select name="country_id" class="form-control px-2" id="country_id">
                                                <option value="">إختر الدولة</option>
                                                @foreach($countries as $country)
                                                <option value="{{$country->id}}">{{$country->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 px-2">
                                    <div class="form-group">
                                        <label for=""> المدينة </label>

                                        <div class="form-icon select-data">
                                            <select name="city_id" class="form-control px-2" id="city_id">
                                                <option value="">إختر المدينه</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit"  class="custom-btn primary-btn w-100 mt-3">
                  <span>
                    عرض النتائج
                  </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function () {
        document.addEventListener('DOMContentLoaded', function () {
            // Check if there are any results to scroll to
            if (window.location.search.indexOf('q=') !== -1) {
                scrollToResults();
            }
        });



        document.getElementById('categorySelect').addEventListener('change', function(e) {
            const select = e.target;
            const allOption = Array.from(select.options).find(option => option.value === 'all');

            // Check if "الكل" (All) was clicked
            if (allOption.selected) {
                const isAnyOptionUnselected = Array.from(select.options).some(option => !option.selected && option.value !== 'all');

                if (isAnyOptionUnselected) {
                    // Select all options if any option is unselected
                    for (const option of select.options) {
                        option.selected = true;
                    }
                } else {
                    // Deselect all options if all are already selected
                    for (const option of select.options) {
                        option.selected = false;
                    }
                }
            } else {
                // If any other option is clicked, unselect "الكل"
                if (Array.from(select.options).some(option => option.selected && option.value !== 'all')) {
                    allOption.selected = false;
                }
            }
        });


            var getCitiesBaseUrl = "{{ route('admin.get.cities', ['country_id' => 'PLACEHOLDER']) }}";
            $('#country_id').on('change', function () {
                var countryId = $(this).val();
                var getCitiesUrl = getCitiesBaseUrl.replace('PLACEHOLDER', countryId);
                if (countryId) {
                    $.ajax({

                        url: getCitiesUrl,
                        type: "GET",
                        dataType: "json",
                        success: function (data) {
                            $('#city_id').empty();
                            $('#city_id').append('<option value="" >مدينة الإقامة</option>');

                            // Populate cities dropdown with the response data
                            $.each(data, function (key, value) {
                                $('#city_id').append('<option value="' + key + '">' + value + '</option>');
                            });
                        },
                        error: function () {
                            alert('Error loading cities.');
                        }
                    });
                } else {
                    // If no country is selected, reset the city dropdown
                    $('#city_id').empty();
                    $('#city_id').append('<option value="" >مدينة الإقامة</option>');
                }
            });


            $('.category-link').on('click', function(event) {
                event.preventDefault(); // Prevent the default link behavior

                let categoryId = $(this).data('category-id');
                if ($(this).attr('id') === 'home-tab') {
                    categoryId = null;
                }
                console.log(categoryId);


                $.ajax({
                    url: "{{ route('fetchCategoryData') }}",
                    type: "GET",
                    data: {
                        category_id: categoryId,
                    },
                    success: function(response) {
                        console.log(response);

                        // Empty the current gallery content
                        $('#gallery').empty();

                        // Loop through the response and create the HTML for each slide
                        response.forEach(function(item) {
                            let slideHtml = `
                    <div class="swiper-slide">
                        <a href="${item.mediaUrl}" data-fancybox="images" class="gallery-box" target="_blank">
                            <video class="gallery-img" controls>
                                <source src="${item.mediaUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </a>
                    </div>
                `;

                            // Append the new slide to the gallery container
                            $('#gallery').append(slideHtml);
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching category data:", error);
                    }
                });
            });
        });

    </script>
@endpush


