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

                        <span> Vidlex </span>
                    </h1>
                </div>

                <div class="row">
                    <div class="col-lg-4 col-12 mb-3">
                        <div class="box">
                            <div class="image-contain">
                                <img
                                        src="{{ asset('site/assets/images/about/about_1.webp') }}"
                                        loading="lazy"
                                        alt=""
                                />
                            </div>

                            <div class="contain">
                                <h2>التعاون مع المؤثرين</h2>

                                <p>
                                    إتختر من بين أفضل المؤثرين مع Vidlx و قم بانشاء محتوى كامل
                                    لعلامتك التجاريه اطلب مساعدة Vidlx فى عمل مونتاج مجاني
                                    للفيديو ليظهر بشكل أكثر احترافيه و فعالية على المنصات
                                    الإجتماعيه.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12 mb-3">
                        <div class="box">
                            <div class="image-contain">
                                <img
                                        src="{{ asset('site/assets/images/about/about_2.webp') }}"
                                        loading="lazy"
                                        alt=""
                                />
                            </div>

                            <div class="contain">
                                <h2>إعلانات الUGC</h2>

                                <p>
                                    إختر من بين أفضل صناع المحتوى على مواقع التواصل الإجتماعى
                                    وتعاون معهم فى الحصول على فديوهات فعاله تعرض منتجك بكل
                                    شفافيه اطلب مساعدة Vidlx فى عمل مونتاج مجاني للفيديو ليظهر
                                    بشكل أكثر احترافيه و فعالية على المنصات الإجتماعيه.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12 mb-3">
                        <div class="box">
                            <div class="image-contain">
                                <img
                                        src="{{ asset('site/assets/images/about/about_3.webp') }}"
                                        loading="lazy"
                                        alt=""
                                />
                            </div>

                            <div class="contain">
                                <h2>التسويق الإلكترونى</h2>

                                <p>
                                    إستخدم فيديو لنشر محتوى ملفت للنظر بحيث يساعدك على تعزيز
                                    علامتك التجارية على مواقع التواصل الإجتماعى. اطلب مساعدة
                                    Vidlx فى عمل مونتاج مجاني للفيديو ليظهر بشكل أكثر احترافيه و
                                    فعالية على المنصات الإجتماعيه.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="influencer general-section py-0">
            <div class="container">
                <div class="flex-buttons">
                    <div class="heading">
                        <h1>
                            باقة من أفضل

                            <span> المؤثرين </span>
                        </h1>
                    </div>

                    <form action="" class="form-contain">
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

                <div class="swiper swiper-influencers">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{ asset('site/assets/images/gallery/gallery_1.png') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{  asset('site/assets/images/gallery/gallery_2.png') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{  asset('site/assets/images/gallery/gallery_3.png') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{  asset('site/assets/images/gallery/gallery_4.png') }}"
                                            loading="lazy"
                                            alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                            src="{{  asset('site/assets/images/gallery/gallery_1.png') }}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                        src="assets/images/gallery/gallery_2.png"
                                        loading="lazy"
                                        alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="#" class="influencer-box">
                                <div class="image-contain">
                                    <img
                                        src="assets/images/gallery/gallery_1.png"
                                        loading="lazy"
                                        alt=""
                                    />
                                </div>

                                <h2>محمود الساعى</h2>

                                <p>
                                    <span> $20 </span>

                                    للفيديو
                                </p>
                            </a>
                        </div>
                    </div>
                </div>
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

                    <a
                        href="#"
                        data-toggle="modal"
                        data-target="#filterModal"
                        class="custom-btn primary-btn"
                    >
                        <span> إطلب فيديو الآن </span>
                    </a>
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
                            class="nav-link active"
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
                            مطاعم و كافيهات
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link"
                            id="contact-tab"
                            data-toggle="tab"
                            href="#contact"
                            role="tab"
                            aria-controls="contact"
                            aria-selected="false"
                        >
                            تجميل
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link"
                            id="contact1-tab"
                            data-toggle="tab"
                            href="#contact1"
                            role="tab"
                            aria-controls="contact1"
                            aria-selected="false"
                        >
                            منتجات
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link"
                            id="contact2-tab"
                            data-toggle="tab"
                            href="#contact2"
                            role="tab"
                            aria-controls="contact3"
                            aria-selected="false"
                        >
                            ملابس
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link"
                            id="contact4-tab"
                            data-toggle="tab"
                            href="#contact4"
                            role="tab"
                            aria-controls="contact4"
                            aria-selected="false"
                        >
                            أجهزه كهربائيه و إلكترونيات
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link"
                            id="contact5-tab"
                            data-toggle="tab"
                            href="#contact5"
                            role="tab"
                            aria-controls="contact5"
                            aria-selected="false"
                        >
                            أدوات منزليه
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div
                        class="tab-pane fade show active"
                        id="home"
                        role="tabpanel"
                        aria-labelledby="home-tab"
                    >
                        <div class="swiper swiper-gallery">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a
                                        href="{{  asset('site/assets/images/gallery/gallery_1.png') }}"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="{{  asset('site/assets/images/gallery/gallery_1.png') }}"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="profile"
                        role="tabpanel"
                        aria-labelledby="profile-tab"
                    >
                        <div class="swiper swiper-gallery">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact"
                        role="tabpanel"
                        aria-labelledby="contact-tab"
                    >
                        <div class="swiper swiper-gallery">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact1"
                        role="tabpanel"
                        aria-labelledby="contact1-tab"
                    >
                        <div class="swiper swiper-gallery">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_1.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_1.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_2.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_2.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>

                                <div class="swiper-slide">
                                    <a
                                        href="assets/images/gallery/gallery_3.png"
                                        data-fancybox="images"
                                        class="gallery-box"
                                    >
                                        <img
                                            src="assets/images/gallery/gallery_3.png"
                                            loading="lazy"
                                            class="gallery-img"
                                            alt=""
                                        />

                                        <div class="icon">
                                            <img
                                                src="assets/images/icons/video.svg"
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact2"
                        role="tabpanel"
                        aria-labelledby="contact2-tab"
                    >
                        <div class="row">
                            <div class="col-lg-6 col-12 mx-auto">
                                <div class="empty-data">
                                    <img
                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <h2>لا يوجد بيانات لعرضها</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact3"
                        role="tabpanel"
                        aria-labelledby="contact3-tab"
                    >
                        <div class="row">
                            <div class="col-lg-6 col-12 mx-auto">
                                <div class="empty-data">
                                    <img
                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <h2>لا يوجد بيانات لعرضها</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact4"
                        role="tabpanel"
                        aria-labelledby="contact4-tab"
                    >
                        <div class="row">
                            <div class="col-lg-6 col-12 mx-auto">
                                <div class="empty-data">
                                    <img
                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <h2>لا يوجد بيانات لعرضها</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="contact5"
                        role="tabpanel"
                        aria-labelledby="contact5-tab"
                    >
                        <div class="row">
                            <div class="col-lg-6 col-12 mx-auto">
                                <div class="empty-data">
                                    <img
                                        src="{{  asset('site/assets/images/icons/empty.svg') }}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <h2>لا يوجد بيانات لعرضها</h2>
                                </div>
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
                <div class="modal-body">
                    <div class="contain">
                        <h1>مرشح البحث</h1>

                        <form class="form-contain mt-3">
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
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> التصنيف </label>

                                <div class="form-icon select-data">
                                    <select name="" class="form-control px-2" id="">
                                        <option value="">
                                            إختر التصنيف ( الكل / مطاعم و كافيهات / ... )
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> الجنس </label>

                                <div class="form-icon select-data">
                                    <select name="" class="form-control px-2" id="">
                                        <option value="">إختر الجنس (الكل / ذكر / أنثى )</option>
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
                                                    />
                                                </div>
                                            </div>

                                            <div class="col-6 px-2">
                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="الي"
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
                                            <select name="" class="form-control px-2" id="">
                                                <option value="">إختر الدولة</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 px-2">
                                    <div class="form-group">
                                        <label for=""> المدينة </label>

                                        <div class="form-icon select-data">
                                            <select name="" class="form-control px-2" id="">
                                                <option value="">إختر المدينه</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="search-results.html" class="custom-btn primary-btn w-100 mt-3">
                  <span>
                    عرض النتائج ( 42 )
                  </span>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
