@extends('front.auth.layouts.main')

@section('title', 'تسجيل الدخول')

@section('content')
<main>
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <!-- <div class="col-lg-6 col-12 order-mobile-1 px-0">
                    <div class="contain">
                    <a href="/" class="brand-name">
                <img
                    src="{{ asset('site/assets/images/logo/logo.svg') }}"
                    class="brand-img"
                    loading="lazy"
                    alt=""
                />
            </a>
                    </div>
                </div> -->

                <div class="col-lg-6 col-12 order-mobile-0 mx-auto px-0">
                    <form action="{{route('check.login')}}" method="post" class="form-contain">
                        @csrf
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
                            <a href="{{route('site.password.request')}}" class="data-link">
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

                        <a href="{{route('register-type')}}" class="data-link">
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

@endsection
