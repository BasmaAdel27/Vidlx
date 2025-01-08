@extends('front.auth.layouts.main')

@section('title', 'إنشاء حساب')

@section('content')
<main>
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7 col-12 order-mobile-1 px-0">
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

                <div class="col-lg-5 col-12 order-mobile-0 px-0">
                    <div class="form-contain">
                        <div class="heading">
                            <h1>
                                إنشاء

                                <span> حساب </span>
                            </h1>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="type-box">
                                    <div class="image-contain">
                                        <img
                                            src="{{asset('site/assets/images/type_1.svg')}}"
                                            loading="lazy"
                                            alt=""
                                        />
                                    </div>

                                    <div class="type-contain">
                                        <h2>
                                            صاحب علامة تجاريه
                                        </h2>

                                        <p>
                                            Lorem ipsum dolor sit amet consectetur. Tortor vitae amet in quam viverra cursus arcu convallis vitae. Non senectus suspendisse feugiat etiam tempor donec elit. Quisque est aliquet nisl nisl felis in nam lectus. Massa sapien in aliquam et lobortis proin augue hac. At cras neque.
                                        </p>

                                        <a href="{{route('register-user')}}" class="custom-btn primary-btn">
                          <span>
                            إستمر كصاحب علامة تجاريه
                          </span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <div class="type-box">
                                    <div class="image-contain">
                                        <img
                                            src="{{asset('site/assets/images/type_2.svg')}}"
                                            loading="lazy"
                                            alt=""
                                        />
                                    </div>

                                    <div class="type-contain">
                                        <h2>
                                            صانع محتوى
                                        </h2>

                                        <p>
                                            Lorem ipsum dolor sit amet consectetur. Tortor vitae amet in quam viverra cursus arcu convallis vitae. Non senectus suspendisse feugiat etiam tempor donec elit. Quisque est aliquet nisl nisl felis in nam lectus. Massa sapien in aliquam et lobortis proin augue hac. At cras neque.
                                        </p>

                                        <a href="{{route('register-creator')}}" class="custom-btn primary-btn">
                          <span>
                            إستمر كصانع محتوى
                          </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="{{route('show.login')}}" class="data-link">
                            تمتلك حساب بالفعل؟

                            <span> تسجيل دخول </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
