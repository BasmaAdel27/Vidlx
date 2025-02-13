@extends('front.auth.layouts.main')
@section('content')
<main>
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-12 order-mobile-0 px-0 mx-auto">
                    <form action="{{route('site.password.update')}}" method="post" class="form-contain">
                        @csrf
                        <div class="heading">
                            <h1>
                                يمكنك إنشاء

                                <span> كلمة مرور جديدة </span>
                            </h1>
                        </div>

                        <div class="form-group">
                            <label for="passwordAgain"> كلمة المرور الجديدة </label>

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
                                    placeholder="****"
                                    id="passwordAgain"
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

                        <div class="form-group">
                            <label for="passwordAgain"> تأكيد كلمة المرور الجديدة </label>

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
                                    placeholder="****"
                                    id="passwordAgain"
                                    name="password_confirmation"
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
                            @error('password_confirmation')
                            <small class="error">
                                {{$message}}
                              </small>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="custom-btn primary-btn w-100 mb-2"
                        >
                            <span> تعيين كلمة مرور جديدة </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection
