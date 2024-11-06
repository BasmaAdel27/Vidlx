@extends('front.Auth.layouts.main')
@section('title', 'رمز التحقق')
@section('content')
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
                    <form action="{{route('check.otp')}}"  method="get" class="form-contain">
                        <div class="heading">
                            <h1>
                                لقد تم إرسال رمز التحقق إلى بريدك الإلكترونى

                                <span>
                      {{$user->email}}
                    </span>
                            </h1>
                        </div>

                        <div class="form-group">
                            <label for=""> رمز التحقق (OTP) </label>

                            <div class="form-icon">
                                <img
                                    src="{{asset('site/assets/images/contact/email.svg')}}"
                                    loading="lazy"
                                    class="icon"
                                    alt=""
                                />

                                <input type="text" class="form-control" placeholder="أدخل رمز التحقق" name="otp"/>
                            </div>
                            @if(isset($errorMessage) && $errorMessage != '')
                            <small class="error" >
                                {{$errorMessage}}
                            </small>
                            @endif
                        </div>

                        <button type="submit" class="custom-btn primary-btn w-100 mb-2">
                  <span>
                    إرسال
                  </span>
                        </button>


                            <a href="{{route('resend.otp')}}" class="data-link">
                  <span>
                    إعادة الإرسال
                  </span>
                            </a>
                    </form>

                </div>
            </div>
        </div>
    </section>
</main>
@endsection

