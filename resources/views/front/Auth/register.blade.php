<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="utf-8"/>
    <meta name="description" content="...."/>
    <meta name="author" content="misara adel"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <link rel="stylesheet" href="{{  asset('site/assets/css/style.css') }}"/>
</head>
<body>
<main>
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-12 order-mobile-1 px-0">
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
                    </div>
                </div>

                <div class="col-lg-6 col-12 order-mobile-0 px-0">
                    <div action="" class="form-contain">
                        <div class="heading">
                            <h1>
                                إنشاء

                                <span> حساب </span>
                            </h1>
                        </div>

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link @if($type == 'user') active @endif"
                                    id="home-tab"
                                    data-toggle="tab"
                                    href="#home"
                                    role="tab"
                                    aria-controls="home"
                                    aria-selected="true"
                                >
                                    سجل كعلامة تجارية
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link @if($type == 'creator') active @endif"
                                    id="profile-tab"
                                    data-toggle="tab"
                                    href="#profile"
                                    role="tab"
                                    aria-controls="profile"
                                    aria-selected="false"
                                >
                                    سجل كصانع محتوى
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            {{-- user form--}}
                                <div class="tab-pane fade show active"
                                    id="home"
                                    role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <form action="">
                                        <div class="form-group">
                                            <label for="Name"> إسم المستخدم </label>

                                            <div class="form-icon">
                                                <img
                                                    src="{{ asset('site/assets/images/contact/user.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="إسم المستخدم"
                                                    id="Name"
                                                    name="Name"
                                                />
                                            </div>

                                            <!-- <small class="error">
                                            error message
                                          </small> -->
                                        </div>

                                        <div class="form-group phone-number">
                                            <label for="telephone"> رقم الهاتف </label>

                                            <div class="form-icon form-phone">
                                                <input
                                                    type="number"
                                                    placeholder="رقم الهاتف"
                                                    id="telephone"
                                                    name="mobileNumber"
                                                />
                                            </div>

                                            <!-- <small class="error">
                                              error message
                                            </small> -->
                                        </div>

                                        <div class="form-group">
                                            <label for=""> البريد الإلكترونى </label>

                                            <div class="form-icon">
                                                <img
                                                    src="{{ asset('site/assets/images/contact/email.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="أدخل بريدك الإلكترونى"
                                                />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="password"> كلمة المرور </label>

                                            <div class="show_hide_password">
                                                <img
                                                    src="{{ asset('site/assets/images/contact/password.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="password"
                                                    class="form-control"
                                                    placeholder="*****"
                                                    id="password"
                                                    name="password"
                                                />

                                                <div class="show-pass">
                                                    <img
                                                        src="{{ asset('site/assets/images/icons/show-pass.svg') }}"
                                                        class="icon"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                    <img
                                                        src="{{ asset('site/assets/images/icons/password.svg') }}"
                                                        class="slash-icon"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                </div>
                                            </div>

                                            <!-- <small class="error">
                                            error message
                                          </small> -->
                                        </div>

                                        <div class="wrapper">
                                            <input
                                                type="checkbox"
                                                name="Remember"
                                                id="remain"
                                                class="radio-check"
                                            />

                                            <label class="radio-title" for="remain">
                                                أوافق على

                                                <span class="link"> الشروط و الأحكام </span>
                                            </label>
                                        </div>

                                        <a
                                            href="#"
                                            class="custom-btn primary-btn w-100 mb-2"
                                        >
                                            <span> تسجيل حساب </span>
                                        </a>

                                        <a href="#" class="data-link">
                                            تمتلك حساب بالفعل؟

                                            <span> تسجيل دخول </span>
                                        </a>
                                    </form>
                                </div>
                            {{--end user form--}}
                                <div
                                    class="tab-pane fade"
                                    id="profile"
                                    role="tabpanel"
                                    aria-labelledby="profile-tab"
                                >
                                    <form action="">
                                        <div class="form-group">
                                            <label for="Name"> إسم المستخدم </label>

                                            <div class="form-icon">
                                                <img
                                                    src="{{ asset('site/assets/images/contact/user.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="إسم المستخدم"
                                                    id="Name"
                                                    name="Name"
                                                />
                                            </div>

                                            <!-- <small class="error">
                                          error message
                                        </small> -->
                                        </div>

                                        <div class="form-group phone-number">
                                            <label for="telephone2"> رقم الهاتف </label>

                                            <div class="form-icon form-phone">
                                                <input
                                                    type="number"
                                                    placeholder="رقم الهاتف"
                                                    id="telephone2"
                                                    name="mobileNumber"
                                                />
                                            </div>

                                            <!-- <small class="error">
                                            error message
                                          </small> -->
                                        </div>

                                        <div class="form-group">
                                            <label for=""> البريد الإلكترونى </label>

                                            <div class="form-icon">
                                                <img
                                                    src="{{ asset('site/assets/images/contact/email.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="أدخل بريدك الإلكترونى"
                                                />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="password"> كلمة المرور </label>

                                            <div class="show_hide_password">
                                                <img
                                                    src="{{ asset('site/assets/images/icons/password.svg') }}"
                                                    loading="lazy"
                                                    class="icon"
                                                    alt=""
                                                />

                                                <input
                                                    type="password"
                                                    class="form-control"
                                                    placeholder="*****"
                                                    id="password"
                                                    name="password"
                                                />

                                                <div class="show-pass">
                                                    <img
                                                        src="{{ asset('site/assets/images/icons/show-pass.svg') }}"
                                                        class="icon"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                    <img
                                                        src="{{ asset('site/assets/images/icons/password.svg') }}"
                                                        class="slash-icon"
                                                        loading="lazy"
                                                        alt=""
                                                    />
                                                </div>
                                            </div>

                                            <!-- <small class="error">
                                          error message
                                        </small> -->
                                        </div>

                                        <div class="wrapper">
                                            <input
                                                type="checkbox"
                                                name="Remember"
                                                id="remain"
                                                class="radio-check"
                                            />

                                            <label class="radio-title" for="remain">
                                                أوافق على

                                                <span class="link"> الشروط و الأحكام </span>
                                            </label>
                                        </div>

                                        <a
                                            href="#"
                                            class="custom-btn primary-btn w-100 mb-2"
                                        >
                                            <span> إستمر </span>
                                        </a>

                                        <a href="#" class="data-link">
                                            تمتلك حساب بالفعل؟

                                            <span> تسجيل دخول </span>
                                        </a>
                                    </form>
                                </div>
                            {{--end creator form--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="{{ asset('site/assets/js/lib/jquery4.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/popper.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/bootstrap.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/jquery.fancybox.js') }}"></script>
<script src="{{ asset('site/assets/js/lib/intlTelInput.js') }}"></script>
<script src="{{ asset('site/assets/js/main.js') }}"></script>
</body>
</html>
