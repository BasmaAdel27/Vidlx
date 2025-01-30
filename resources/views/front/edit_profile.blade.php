@extends('layouts.app')
@section('content')
    >
    <section class="profile general-section patterns large-section">
        <div class="container">
            <div class="heading text-center">
                <h1>إعدادات الملف الشخصى</h1>
            </div>

            <div class="row">
                <div class="col-lg-6 col-12 mx-auto">
                    <form action="{{route('edit.profile')}}" method="post" class="form-contain" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div
                                    class="profile-avatar mb-3"
                                    id="imagePreview"
                                    style="
                                    background-image: url({{$user->getUserAvatar()}});
                                    "
                                >
                                    <input
                                        type="file"
                                        class="custom-file-input"
                                        id="imageUpload"
                                        capture=""
                                        name="avatar"
                                        accept="image/*"
                                    />
                                </div>

                                <div class="data-desc">
                                    <img
                                        src="{{asset('site/assets/images/icons/camera.svg')}}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <p>تحميل صورة الملف الشخصى</p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="heading">
                                    <h1>البياانات الشخصية</h1>
                                </div>
                            </div>

                            <div class="col-lg-12 col-12">
                                <div class="form-group">
                                    <label for="Name"> إسم المستخدم </label>

                                    <div class="form-icon">
                                        <img
                                            src="{{asset('site/assets/images/contact/user.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />

                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="إسم المستخدم"
                                            id="Name"
                                            value="{{$user->name}}"
                                            name="name"
                                        />
                                    </div>
                                    @error('name')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12 col-12">
                                <div class="form-group">
                                    <label for="email"> البريد الإلكترونى </label>

                                    <div class="form-icon">
                                        <img
                                            src="{{asset('site/assets/images/contact/email.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />

                                        <input
                                            type="email"
                                            class="form-control"
                                            placeholder="البريد الإلكترونى"
                                            id="email"
                                            value="{{$user->email}}"
                                            name="email"
                                        />
                                    </div>

                                    @error('email')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12 col-12">
                                <div class="form-group phone-number">
                                    <label for="telephone"> رقم الهاتف </label>

                                    <div class="form-icon form-phone">
                                        <input
                                            placeholder="رقم الهاتف"
                                            id="telephone"
                                            value="{{$user->phone}}"
                                            name="phone"
                                        />
                                    </div>

                                    @error('phone')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for="gender"> الجنس </label>

                                    <div class="form-icon select-data">
                                        <img
                                            src="{{asset('site/assets/images/contact/geneder.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />

                                        <select name="gender" id="gender" class="form-control">
                                            <option value="">الجنس</option>

                                            <option  value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>ذكر</option>

                                            <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }} >أنثى</option>
                                        </select>
                                    </div>

                                    @error('gender')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for="date"> تاريخ الميلاد </label>

                                    <div class="form-icon">
                                        <img
                                            src="{{asset('site/assets/images/contact/date.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />

                                        <input
                                            type="date"
                                            class="form-control"
                                            placeholder="تاريخ الميلاد"
                                            id="date"
                                            value="{{$user->birth_of_date}}"
                                            name="birth_of_date"
                                        />
                                    </div>

                                    @error('birth_of_date')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>
                            @if($user->hasRole('creator'))
                            <div class="col-lg-12 col-12">
                                <div class="form-group">
                                    <label for="Name"> سعر الفيديو </label>

                                    <div class="form-icon">
                                        <img
                                            src="{{asset('site/assets/images/icons/camera.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />
                                        <input
                                            type="number"
                                            class="form-control"
                                            placeholder="السعر"
                                            id="price"
                                            value="{{$user->creator->price}}"
                                            name="price"
                                            min="1"
                                        />
                                        <?php
                                            $value=\App\Models\Setting::where('key','profit_ratio')->first();
                                            ?>
                                        <p style="color: red"> سوف يتم خصم قيمة {{$value->value}} %من قيمة سعر الفيديو لعمولة موقع vidlx </p>

                                    </div>
                                    @error('price')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            <div class="col-lg-6 mx-auto mb-4">
                                <button
                                    type="submit"
{{--                                    data-toggle="modal"--}}
{{--                                    data-target="#DoneModal"--}}
                                    class="custom-btn primary-btn"
                                >
                                    <span> حفظ التغييرات </span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <form action="{{route('user.password.change')}}" method="post" class="form-contain" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="heading">
                                    <h1>بيانات كلمة المرور</h1>
                                </div>
                            </div>

                            <div class="col-lg-12 col-12">
                                <div class="form-group">
                                    <label for="password"> كلمة المرور القديمه </label>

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
                                            name="old_password"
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
                                    @error('old_password')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12 col-12">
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
                            </div>

                            <div class="col-lg-12 col-12">
                                <div class="form-group">
                                    <label for="passwordAgain">
                                        تأكيد كلمة المرور الجديدة
                                    </label>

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
                            </div>

                            <div class="col-lg-6 mx-auto">
                                <button

                                    type="submit"
{{--                                    data-toggle="modal"--}}
{{--                                    data-target="#DoneModal"--}}
                                    class="custom-btn primary-btn"
                                >
                                    <span> تغيير كلمة المرور </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <div
        class="modal fade"
        id="DoneModal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="DoneModal"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="contain">
                        <img src="{{asset('site/assets/images/icons/done.svg')}}" loading="lazy" alt="" />

                        <!-- <img src="assets/images/icons/error.svg" loading="lazy" alt="" /> -->

                        <h1>تم تغير البيانات بنجاح</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Initialize intlTelInput on the phone input
            const input = document.querySelector("#telephone");
            const iti = intlTelInput(input, {
                initialCountry: "jo",
                separateDialCode: true,
                nationalMode: false,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                countrySearch: true,
                formatAsYouType: true,
                containerClass: "form-control",

            });

            // Event listener to update the hidden field with the full phone number
            function updateFullPhone() {
                document.querySelector("#telephone").value = iti.getNumber();
            }

            // Update hidden input with the full number when user types
            input.addEventListener("input", function () {
                document.querySelector("#telephone").value = iti.getNumber();
            });

            // Update hidden input when user changes country
            input.addEventListener("country_change", function () {
                document.querySelector("#telephone").value = iti.getNumber();
            });
            // Trigger update on input change and country selection
            input.addEventListener("input", updateFullPhone);
            input.addEventListener("country_change", updateFullPhone);
        });

    </script>
    @if(session('password_changed'))
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Trigger the modal to show after the document is fully loaded
        $('#DoneModal').modal('show');
    });
    @endif

    </script>
@endpush
