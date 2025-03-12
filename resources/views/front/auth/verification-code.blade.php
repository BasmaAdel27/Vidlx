@extends('front.auth.layouts.main')
@section('title', 'رمز التحقق')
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
                        <div class="heading" style="margin-bottom: 0px !important;">
                            <h1>
                                <span
                                    style="color: black;">لقد تم إرسال رمز التحقق إلى الواتساب و بريدك الإلكتروني  </span>
                                <p style="color: green">{{$user?->email}}
                                    <button class=" btn btn-link" data-toggle="modal" data-target="#editEmailModal">
                                        تعديل البريد الالكتروني
                                    </button>
                                </p>

                            </h1>
                        </div>

                        <form action="{{route('check.otp')}}" method="get" class="form-contain" style="padding: 0px">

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
                                    <small class="error">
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
    <div class="modal fade @if($errors->has('email')) show d-block @endif"
         id="editEmailModal" tabindex="-1"
         aria-labelledby="editEmailModalLabel"
         aria-hidden="{{ $errors->has('email') ? 'false' : 'true' }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEmailModalLabel">تعديل البريد الإلكتروني</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('edit.email', $user) }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control"
                                   id="emailInput" value="{{ old('email') }}"
                                   style="padding: 12px; font-size: 14px; border-radius: 6px; border: 1px solid #ced4da; width: 93%; margin: 10px auto"
                                   placeholder="أدخل البريد الإلكتروني الجديد">
                        </div>
                        @error('email')
                        <small class="error text-danger" style="margin: 0px 17px;">
                            {{ $message }}
                        </small>
                        @enderror
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if ($errors->has('email'))
            var myModal = new bootstrap.Modal(document.getElementById('editEmailModal'));
            myModal.show();
            @endif
        });
    </script>

@endpush
