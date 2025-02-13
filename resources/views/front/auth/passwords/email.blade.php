@extends('front.auth.layouts.main')
@section('content')
<main>
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <!-- <div class="col-lg-6 col-12 order-mobile-1 px-0">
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
                </div> -->

                <div class="col-lg-6 col-12 order-mobile-0 px-0 mx-auto">
                    <form action="{{route('site.password.otp')}}" method="post" class="form-contain">
                        @csrf
                        <div class="heading">
                            <h1>
                                نسيت كلمة

                                <span>
                      المرور؟
                    </span>
                            </h1>

                            <p>
                                الرجاء إدخال بريدك الإلكترونى. سيتم إرسال رمز التحقق إليك. بمجرد استلام رمز التحقق، ستتمكن من اختيار كلمة مرور جديدة لحسابك.
                            </p>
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

                                <input type="text" class="form-control" placeholder="أدخل بريدك الإلكترونى" name="email" />
                            </div>
                            @error('email')
                            <small class="error">{{$message}}</small>
                            @enderror
                        </div>

                        <button type="submit"  class="custom-btn primary-btn w-100 mb-2">
                  <span>
                    إرسال
                  </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
