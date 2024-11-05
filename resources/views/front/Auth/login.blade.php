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
                    <form action="{{route('check.login')}}" method="get" class="form-contain">
                        <div class="heading">
                            <h1>
                                تسجيل

                                <span>
                      الدخول
                    </span>
                            </h1>
                        </div>

                        <div class="form-group">
                            <label for=""> البريد الإلكترونى </label>

                            <div class="form-icon">
                                <img
                                    src="{{asset('site/assets/images/contact/email.svg')}}"
                                    loading="lazy"
                                    class="icon"
                                    alt=""
                                />

                                <input type="text" class="form-control" placeholder="أدخل بريدك الإلكترونى" name="email"/>
                            </div>
                            @error('email')
                            <small class="error">
                                {{$message}}
                            </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password"> كلمة المرور </label>

                            <div class="show_hide_password">
                                <img
                                    src="{{asset('site/assets/images/contact/password.svg')}}"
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
                                        src="{{asset('site/assets/images/icons/show-pass.svg')}}"
                                        class="icon"
                                        loading="lazy"
                                        alt=""
                                    />
                                    <img
                                        src="{{asset('site/assets/images/icons/password.svg')}}"
                                        class="slash-icon"
                                        loading="lazy"
                                        alt=""
                                    />
                                </div>
                            </div>
                            @error('password')
                             <small class="error">
                                 {{$message}}
                            </small>
                            @enderror
                        </div>
                        @if ($errors->has('login_error'))
                            <div class="error">
                                {{ $errors->first('login_error') }}
                            </div>
                        @endif
                        <div class="flex-data">
                            <a href="forgot-password.html" class="data-link">
                   <span>
                    نسيت كلمة المرور؟
                   </span>
                            </a>
                        </div>

                        <button type="submit" class="custom-btn primary-btn w-100 mb-2">
                  <span>
                    تسجيل دخول
                  </span>
                        </button>

                        <a href="{{route('register-page',['type'=>'user'])}}" class="data-link">
                            لا تمتلك حساب؟

                            <span>
                    إنشاء حساب
                  </span>
                        </a>
                    </form>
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
