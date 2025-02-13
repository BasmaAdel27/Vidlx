@extends('front.auth.layouts.main')

@section('title', 'إنشاء حساب')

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
                        <div class="form-contain">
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

                                <div class="tab-pane fade show @if($type == 'user') active @endif"
                                     id="home"
                                     role="tabpanel"
                                     aria-labelledby="home-tab">
                                    <form action="{{route('user.register')}}" method="POST" id="validate-form"
                                          enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" value="client" name="type">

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
                                                        name="name"
                                                        value="{{old('name')}}"
                                                />
                                            </div>
                                            @error('name')
                                            <small class="error">{{ $message }}</small>
                                            @enderror

                                        </div>

                                        <div class="form-group phone-number">
                                            <label for="telephone"> رقم الهاتف </label>

                                            <div class="form-icon form-phone">
                                                <input
                                                        placeholder="رقم الهاتف"
                                                        id="telephone"
                                                        name="phone"
                                                        value="{{old('phone')}}"
                                                />
                                            </div>
                                            @error('phone')
                                            <small class="error">{{ $message }}</small>
                                            @enderror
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
                                                        name="email"
                                                        value="{{old('email')}}"
                                                />
                                            </div>
                                            @error('email')
                                            <small class="error">{{ $message }}</small>
                                            @enderror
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
                                            @error('password')
                                            <small class="error">{{ $message }}</small>
                                            @enderror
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

                                        <button type="submit" class="custom-btn primary-btn w-100 mb-2"
                                                id="submit-button" disabled>
                                            <span> تسجيل حساب </span>
                                        </button>

                                        <a href="{{route('show.login')}}" class="data-link">
                                            تمتلك حساب بالفعل؟

                                            <span> تسجيل دخول </span>
                                        </a>
                                    </form>
                                </div>
                                {{--end user form--}}

                                <div
                                        class="tab-pane fade @if($type == 'creator') show active @endif"
                                        id="profile"
                                        role="tabpanel"
                                        aria-labelledby="profile-tab"
                                >
                                    <form action="{{route('user.register')}}" method="POST" id="validate-form"
                                          enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" value="creator" name="type">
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
                                                        name="name"
                                                        value="{{old('name')}}"
                                                />
                                            </div>
                                            @error('name')
                                            <small class="error">
                                                {{$message}}
                                            </small>
                                            @enderror
                                        </div>

                                        <div class="form-group phone-number">
                                            <label for="telephone2"> رقم الهاتف </label>

                                            <div class="form-icon form-phone">
                                                <input
                                                    placeholder="رقم الهاتف"
                                                    id="telephone2"
                                                    name="phone"
                                                    value="{{old('phone')}}"
                                                />
                                            </div>

                                            @error('phone')
                                            <small class="error">
                                                {{$message}}
                                            </small>
                                            @enderror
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
                                                        name="email"
                                                        value="{{old('email')}}"
                                                />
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

                                            @error('password')
                                            <small class="error">
                                                {{$message}}
                                            </small>
                                            @enderror
                                        </div>

                                        <div class="wrapper">
                                            <input
                                                    type="checkbox"
                                                    name="Remember"
                                                    id="remain1"
                                                    class="radio-check"
                                            />

                                            <label class="radio-title" for="remain">
                                                أوافق على

                                                <span class="link"> الشروط و الأحكام </span>
                                            </label>
                                        </div>

                                        <button
                                                type="submit"
                                                class="custom-btn primary-btn w-100 mb-2" id="submit-button1"
                                        >
                                            <span> إستمر </span>
                                        </button>

                                        <a href="{{route('show.login')}}" class="data-link">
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
@endsection
@push('scripts')
    <script>
        // Get the checkbox and submit button
        const checkbox = document.getElementById('remain');
        const submitButton = document.getElementById('submit-button');
        const checkbox1 = document.getElementById('remain1');
        const submitButton1 = document.getElementById('submit-button1');

        // Function to toggle the submit button
        checkbox.addEventListener('change', function () {
            if (checkbox.checked) {
                submitButton.disabled = false; // Enable the button
            } else {
                submitButton.disabled = true; // Disable the button
            }
        });
        checkbox1.addEventListener('change', function () {
            if (checkbox1.checked) {
                submitButton1.disabled = false; // Enable the button
            } else {
                submitButton1.disabled = true; // Disable the button
            }
        });

        // Initialize the button state
        submitButton.disabled = true; // Ensure button is disabled initially
        submitButton1.disabled = true; // Ensure button is disabled initially


        document.addEventListener("DOMContentLoaded", function () {
            // Initialize intlTelInput on both phone input fields
            const input = document.querySelector("#telephone");
            const input2 = document.querySelector("#telephone2");

            const iti = intlTelInput(input, {
                initialCountry: "jo",
                separateDialCode: true,
                nationalMode: false,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                countrySearch: true,
                formatAsYouType: true,
                containerClass: "form-control",
            });

            const iti2 = intlTelInput(input2, {
                initialCountry: "jo",
                separateDialCode: true,
                nationalMode: false,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                countrySearch: true,
                formatAsYouType: true,
                containerClass: "form-control",
            });

            // Update the input field with the full phone number
            function updateFullPhone() {
                input.value = iti.getNumber();
            }

            function updateFullPhone2() {
                input2.value = iti2.getNumber();
            }

            // Trigger updates on input changes and country selection changes
            input.addEventListener("input", updateFullPhone);
            input.addEventListener("countrychange", updateFullPhone);

            input2.addEventListener("input", updateFullPhone2);
            input2.addEventListener("countrychange", updateFullPhone2);
        });
    </script>

@endpush
