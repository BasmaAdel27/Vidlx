@extends('front.auth.layouts.main')

@section('title', 'التسجيل كصانع محتوى')
@push('styles')
<style>

    #progressBarContainer {
        width: 100%;
        background-color: #ddd;
        border-radius: 5px;
        margin-top: 10px;
        display: none;
    }

    #progressBar {
        width: 0%;
        height: 25px;
        background-color: #4CAF50;
        text-align: center;
        line-height: 25px;
        color: white;
        border-radius: 5px;
    }
</style>
@endpush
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
                    <div  class="form-contain">
                        <div class="heading">
                            <h1>
                                إنشاء حساب

                                <span> كصانع محتوى </span>
                            </h1>
                        </div>

                        <ul class="nav nav-tabs four-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="home-tab"
                                    data-toggle="tab"
                                    href="#home"
                                    role="tab"
                                    aria-controls="home"
                                    aria-selected="true"
                                >
                                    <div class="icon-data">1</div>

                                    <span> حول صانع المحتوى </span>
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="profile-tab"
                                    data-toggle="tab"
                                    href="#profile"
                                    role="tab"
                                    aria-controls="profile"
                                    aria-selected="false"
                                >
                                    <div class="icon-data">2</div>
                                    <span> طريقة العمل </span>
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="profile2-tab"
                                    data-toggle="tab"
                                    href="#profile2"
                                    role="tab"
                                    aria-controls="profile2"
                                    aria-selected="false"
                                >
                                    <div class="icon-data">3</div>
                                    <span>سوشيال ميديا</span>
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="profile3-tab"
                                    data-toggle="tab"
                                    href="#profile3"
                                    role="tab"
                                    aria-controls="profile3"
                                    aria-selected="false"
                                >
                                    <div class="icon-data">4</div>
                                    <span>فيديو اختباري</span>
                                </a>
                            </li>
                        </ul>

                        <form  id="validate-form" method="post" action="{{route('creator-register-step1')}}">
                            @csrf
                            <div class="tab-content" id="myTabContent">

                            <div
                                    class="tab-pane fade show active {{ $errors->isEmpty() ? 'active' : ($errors->hasAny(['nationality', 'country_id', 'city_id', 'address', 'bio', 'gender', 'birth_of_date']) ? 'active' : '') }}"                                    id="home"
                                    role="tabpanel"
                                    aria-labelledby="home-tab"
                                >
                                    <div class="row">

                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="countries"> دولة الإقامة </label>
                                                <div class="form-icon select-data">
                                                    <select name="country_id" id="country_id" class="form-control px-2"  onchange="updateNationality()">
                                                        <option  readonly>دولة الإقامة</option>
                                                        @foreach($countries as $country)
                                                            <option value="{{ $country->id }}"
                                                                {{ old('country_id', $creator->user->country_id ?? '') == $country ->id ? 'selected' : '' }}>                                                                {{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('country_id')
                                                <small class="error">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="city_id"> مدينة الإقامة </label>
                                                <div class="form-icon select-data">
                                                    <select name="city_id" id="city_id" class="form-control px-2">
                                                        <option disabled selected>مدينة الإقامة</option>

                                                        @php
                                                            $selectedCountry = old('country_id', $creator->user->country_id ?? '');
                                                            $cities = \App\Models\City\City::where('country_id', $selectedCountry)->get();
                                                            $selectedCity = old('city_id', $creator->user->city_id ?? '');
                                                        @endphp

                                                        @foreach($cities as $city)
                                                            <option value="{{ $city->id }}" {{ $selectedCity == $city->id ? 'selected' : '' }}>
                                                                {{ $city->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('city_id')
                                                <small class="error">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="nationality"> الجنسيه </label>

                                                <div class="form-icon">
                                                    <input

                                                        type="text"
                                                        class="form-control px-2"
                                                        id="nationality"
                                                        name="nationality"
                                                        value="{{old('nationality',$creator->user->nationality ?? '')}}"
                                                    />
                                                </div>
                                                @error('nationality')
                                                <small class="error">
                                                    {{$message}}
                                                </small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="address">
                                                    العنوان بالتفصيل ( قد يستخدم فى لإرسال هدايا لك عبر
                                                    العلامات التجاريه )
                                                </label>

                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="أدخل العنوان بالتفصيل"
                                                        id="address"
                                                        name="address"
                                                        value="{{old('address',$creator->address ?? '')}}"
                                                    />
                                                </div>

                                                @error('address')
                                                <small class="error">
                                                    {{$message}}
                                                </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="bio">
                                                    النبذة الشخصية
                                                </label>

                                                <div class="form-icon">
                                                    <textarea
                                                        class="form-control px-2"
                                                        placeholder=""
                                                        id="bio"
                                                        name="bio"
                                                    >{{old('bio',$creator->user->bio ?? '')}}</textarea>
                                                </div>

                                                @error('bio')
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

                                                    <select
                                                        name="gender"
                                                        id="gender"
                                                        class="form-control"
                                                    >
                                                        <option readonly>الجنس</option>

                                                        <option value="male" {{old('gender' ,$creator->user->gender ?? '') == 'male' ? 'selected' : ''}}>ذكر</option>

                                                        <option value="female" {{old('gender', $creator->user->gender ?? '') == 'female' ? 'selected' : ''}}>أنثى</option>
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
                                                <label for="birth_of_date"> تاريخ الميلاد </label>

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
                                                        id="birth_of_date"
                                                        name="birth_of_date"
                                                        value="{{old('birth_of_date',$creator->user->birth_of_date ?? '')}}"
                                                        style=" padding-inline-start: 45px !important"
                                                    />
                                                </div>
                                                @error('birth_of_date')
                                                <small class="error">
                                                    {{$message}}
                                                </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="wrapper">
                                        <input
                                            type="checkbox"
                                            name="accept_gifts"
                                            id="remain"
                                            class="radio-check"
                                            value="0"
                                            {{old('accept_gifts' ,$creator->accept_gifts ?? '') == '1' ? 'checked' : ''}}
                                        />

                                        <label class="radio-title" for="remain">
                                            أوافق على قبول
                                            <span class="link"> الهدايا </span>
                                            من العملاء. (إختيارى)
                                        </label>
                                    </div>

                                    <a
                                        href="#"
                                        class="custom-btn primary-btn w-100 mb-2"
                                        id="next-tab-1"
                                    >
                                        <span> إستمر </span>
                                    </a>
                                </div>

                                <div
                                    class="tab-pane fade show {{ $errors->hasAny(['price', 'method_of_filming', 'filming_locations', 'categories']) ? 'active' : '' }}"
                                    id="profile"
                                    role="tabpanel"
                                    aria-labelledby="profile-tab"
                                >
                                    <div class="form-group">
                                        <label for="price">سعر الفيديو</label>

                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="0.0"
                                                name="price"
                                                value="{{old('price',$creator->price ?? '')}}"
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                            <?php
                                            $value=\App\Models\Setting::where('key','profit_ratio')->first();
                                            ?>
                                        <p style="color: #868989; margin-top: 10px;">
                                        عمولة الموقع هي
                                        {{$value->value}} % </p>

                                        @error('price')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for=""> طريقة التصوير </label>

                                        <div class="form-icon select-data">
                                            <select name="method_of_filming" class="form-control px-2" id="" >
                                                <option disabled>
                                                    إختر طريقة التصوير
                                                </option>
                                                    <option value="mobile" {{old('method_of_filming',$creator->method_of_filming ?? '') == 'mobile' ? 'selected' : ''}}>هاتف</option>
                                                    <option value="camera" {{old('method_of_filming',$creator->method_of_filming ?? '') == 'camera' ? 'selected' : ''}}>كاميرا</option>
                                            </select>
                                        </div>
                                        @error('method_of_filming')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for=""> أماكن التصوير </label>

                                        <div class="form-icon select-data">
                                                @php
                                                    $filmingLocations = old('filming_locations', isset($creator) ? json_decode($creator->filming_locations, true) : []);
                                                @endphp

                                                <select name="filming_locations[]" class="form-control multi-select" multiple>
                                                    <option disabled>
                                                        إختر اماكن التصوير
                                                    </option>
                                                    @foreach($filming_locations as $filming_location)
                                                        <option value="{{ $filming_location->id }}"
                                                            {{ is_array($filmingLocations) && in_array($filming_location->id, $filmingLocations) ? 'selected' : '' }}>
                                                            {{ $filming_location->name }}
                                                        </option>
                                                    @endforeach
                                            </select>

                                        </div>
                                        @error('filming_locations')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="categories"> مواضيع تفضل العمل بها </label>

                                        <div class="form-icon select-data">
                                            @php
                                                $savedCategories = isset($creator) ? json_decode($creator->categories, true) : [];
                                                $oldCategories = old('categories', $savedCategories);
                                            @endphp

                                            <select name="categories[]" class="form-control px-2 multi-select" multiple>
                                                <option disabled>مواضيع تفضل العمل بها</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ is_array($oldCategories) && in_array($category->id, $oldCategories) ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                        @error('categories')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror
                                    </div>

                                    <a
                                        href="#"
                                        class="custom-btn primary-btn w-100 mb-2"
                                        id="next-tab-2"
                                    >
                                        <span> إستمر </span>
                                    </a>
                                </div>

                                <div
                                    class="tab-pane fade show {{ $errors->hasAny(['instagram', 'linkedin', 'snapchat','tiktok','facebook', 'twitter']) ? 'active' : '' }}"
                                    id="profile2"
                                    role="tabpanel"
                                    aria-labelledby="profile2-tab"
                                >
                                    <div class="form-group">
                                        <label for="">مواقع التواصل الإجتماعى </label>

{{--                                        instagram--}}
                                        <div class="form-icon mb-2">
                                            <img
                                                src="{{asset('site/assets/images/footer/insta.svg')}}"
                                                loading="lazy"
                                                class="icon"
                                                alt=""
                                            />

                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="أدخل الرابط"
                                                name="instagram"
                                                value="{{old('instagram',$creator->instagram ?? '')}}"
                                            />
                                        </div>
                                        @error('instagram')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror

                                        <div class="form-icon mb-2">
                                            <img
                                                src="{{asset('site/assets/images/footer/tiktok.svg')}}"
                                                loading="lazy"
                                                class="icon"
                                                alt=""
                                            />

                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="أدخل الرابط"
                                                name="tiktok"
                                                value="{{old('tiktok',$creator->tiktok ?? '')}}"
                                            />
                                        </div>
                                        @error('tiktok')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror

                                        <div class="form-icon mb-2">
                                            <img
                                                src="{{asset('site/assets/images/footer/facebook.svg')}}"
                                                loading="lazy"
                                                class="icon"
                                                alt=""
                                            />

                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="أدخل الرابط"
                                                name="facebook"
                                                value="{{old('facebook',$creator->facebook ?? '')}}"
                                            />
                                        </div>
                                        @error('facebook')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror


{{--                                        snapchat--}}
                                        <div class="form-icon mb-2">
                                            <img
                                                src="{{asset('site/assets/images/footer/snap.svg')}}"
                                                loading="lazy"
                                                class="icon"
                                                alt=""
                                            />

                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="أدخل الرابط"
                                                name="snapchat"
                                                value="{{old('snapchat',$creator->snapchat ?? '')}}"
                                            />
                                        </div>
                                        @error('snapchat')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror

{{--                                        twitter--}}
                                        <div class="form-icon mb-2">
                                            <img
                                                src="{{asset('site/assets/images/footer/x.svg')}}"
                                                loading="lazy"
                                                class="icon"
                                                alt=""
                                            />

                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="أدخل الرابط"
                                                name="twitter"
                                                value="{{old('twitter',$creator->twitter ?? '')}}"

                                            />
                                        </div>
                                        @error('twitter')
                                        <small class="error">
                                            {{$message}}
                                        </small>
                                        @enderror

{{--                                    linkedin--}}
                                    <div class="form-icon mb-2">
                                        <img
                                            src="{{asset('site/assets/images/footer/linked.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />

                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="أدخل الرابط"
                                            name="linkedin"
                                            value="{{old('linkedin',$creator->linkedin ?? '')}}"

                                        />
                                    </div>
                                    @error('linkedin')
                                    <small class="error">
                                        {{$message}}
                                    </small>
                                    @enderror
                                        <button type="button" id="next-tab-3" class="custom-btn primary-btn w-100 mb-2">
                                        <span id="final_step_here"> إستمر </span>
                                        </button>
                                </div>
                                </div>
                            </div>
                        </form>

                        <form  id="final-step-form" enctype="multipart/form-data" method="post" action="{{route('creator-register-step2')}}">
                           @csrf
                                <div
                                    class="tab-pane fade show {{ $errors->hasAny(['video']) ? 'active' : '' }}"                                    id="profile3"
                                    role="tabpanel"
                                    aria-labelledby="profile3-tab"
                                    style="display: block;
}"
                                >
                                    <div class="heading">
                                        <p>
                                            من فضلك قم بعمل فيديو تتحدث فيه عن موقع Vidlx و عن كيفية
                                            الربح من خلال الموقع و التركيز على ميزة أن الموقع يقوم
                                            بعمل المونتاج بشكل إحترافى بدلا منك و بدون مقابل و يرجى
                                            اتباع الآتى
                                        </p>

                                        <ul class="list">
                                            <li>فيديو احترافى</li>
                                            <li>جودة عالية</li>
                                            <li>الخلفية : غير محدد من اختيارك </li>
                                            <li>مدة الفيديو تتراوح بين 60 الى 120 ثانيه</li>
                                            <li>أبعاد الفيديو : فيديو طولي ( ستوري )</li>
                                        </ul>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="">فيديو إختبارى</label>
                                                <span>  الحد الأعلى المسموح لمساحة للفيديو هي 500 ميجا</span>

                                                <div class="upload-box text-center"
                                                     id="logo-upload-box">
                                                    <input
                                                        type="file"
                                                        id="logo-upload"
                                                        accept="video/*, video/"
                                                        hidden
                                                        name="video"
                                                    />
                                                    <label for="logo-upload" class="upload-label">
                                                        <img
                                                            src="{{asset('site/assets/images/icons/upload-icon.svg')}}"
                                                            alt="Upload Icon"
                                                        />
                                                        <p>تحميل الفيديو</p>
                                                    </label>
                                                </div>
                                                <div id="progressContainer" style="display: none; margin-top: 10px;">
                                                    <p id="progressMessage" style="font-weight: bold; color: #ff9800;">جاري رفع الفيديو برجاء الانتظار وعدم غلق الصفحة</p>
                                                    <progress id="uploadProgress" value="0" max="100" style="width: 100%;"></progress>
                                                    <span id="progressText">0%</span>
                                                </div>
                                                @error('video')
                                                <small class="error">
                                                    {{$message}}
                                                </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="publish_video" value="0">
                                    <div class="wrapper">
                                        <input
                                            type="checkbox"
                                            name="publish_video"
                                            id="remain"
                                            class="radio-check"
                                            value="1"
                                            {{ old('publish_video', $creator->publish_video ?? false) ? 'checked' : '' }}

                                        />

                                        <label class="radio-title" for="remain">
                                            أوافق على إستخدام هذا الفيديو كمحتوى إعلانى لمنصة
                                            <span class="link"> Vidlx </span>
                                        </label>
                                    </div>

                                    <button
                                        type="submit"
                                        class="custom-btn primary-btn w-100 mb-2"
                                        id="next-tab-4"
                                    >
                                        <span> إنشاء حساب </span>
                                    </button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>


    $("#next-tab-3").on("click", function (event) {
        event.preventDefault(); // Stop default behavior

        let formData = new FormData($("#validate-form")[0]);

        $.ajax({
            url: $("#validate-form").attr("action"),
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
                success: function (response) {
                    Swal.fire({
                        title: "تم الحفظ بنجاح!",
                        text: "تم حفظ بياناتك بنجاح، يمكنك المتابعة للخطوة التالية.",
                        icon: "success",
                        confirmButtonText: "متابعة",
                    }).then((result) => {

                    });
                },
                error: function (xhr) {
                    // Show validation errors using SweetAlert
                    Swal.fire({
                        title: "خطأ!",
                        text: "حدث خطأ أثناء الحفظ. الرجاء التحقق من البيانات والمحاولة مرة أخرى.",
                        icon: "error",
                        confirmButtonText: "حسناً",
                    });
                },
            });

    });

</script>
<script>
    // تحديد أزرار التمرير
    const nextTab1 = document.getElementById("next-tab-1");
    const nextTab2 = document.getElementById("next-tab-2");
    const nextTab3 = document.getElementById("next-tab-3");

    // دالة لتفعيل التاب التالي
    function activateNextTab(currentTabId, nextTabId, nextTabLinkId) {
        // إخفاء التاب الحالي
        document
            .getElementById(currentTabId)
            .classList.remove("show", "active");

        // إظهار التاب التالي
        document.getElementById(nextTabId).classList.add("show", "active");

        // إزالة active من الرابط الحالي
        const activeLink = document.querySelector(".nav-link.active");
        if (activeLink) activeLink.classList.remove("active");

        // إضافة active للرابط التالي
        document.getElementById(nextTabLinkId).classList.add("active");
    }

    // إضافة الأحداث إلى الأزرار
    nextTab1.addEventListener("click", function (e) {
        e.preventDefault();
        activateNextTab("home", "profile", "profile-tab");
    });

    nextTab2.addEventListener("click", function (e) {
        e.preventDefault();
        activateNextTab("profile", "profile2", "profile2-tab");
    });

    nextTab3.addEventListener("click", function (e) {
        e.preventDefault();
        activateNextTab("profile2", "profile3", "profile3-tab");
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle tab navigation
        document.getElementById('next-tab-1').addEventListener('click', function(e) {
            e.preventDefault();
            showTab('profile');
        });

        document.getElementById('next-tab-2').addEventListener('click', function(e) {
            e.preventDefault();
            showTab('profile2');
        });
        document.getElementById('next-tab-3').addEventListener('click', function(e) {
            e.preventDefault();
            showTab('profile3');
        });

        function showTab(tabId) {
            document.querySelectorAll('.tab-pane').forEach(tab => tab.classList.remove('show', 'active'));
            document.getElementById(tabId).classList.add('show', 'active');
        }
    });

    $(document).ready(function () {
        var getCitiesBaseUrl = "{{ route('admin.get.cities', ['country_id' => 'PLACEHOLDER']) }}";
        $('#country_id').on('change', function () {
            var countryId = $(this).val();
            var getCitiesUrl = getCitiesBaseUrl.replace('PLACEHOLDER', countryId);
            if (countryId) {
                $.ajax({

                    url: getCitiesUrl,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#city_id').empty();
                        $('#city_id').append('<option value="" >مدينة الإقامة</option>');

                        // Populate cities dropdown with the response data
                        $.each(data, function (key, value) {
                            $('#city_id').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function () {
                        alert('Error loading cities.');
                    }
                });
            } else {
                // If no country is selected, reset the city dropdown
                $('#city_id').empty();
                $('#city_id').append('<option value="" >مدينة الإقامة</option>');
            }
        });
    });


</script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Get all tab panes
            const tabs = document.querySelectorAll('.tab-pane');
            const errorsExist = Array.from(tabs).some(tab => tab.classList.contains('active'));

            // If errors exist, find the active tab and make it visible
            if (errorsExist) {
                const activeTab = document.querySelector('.tab-pane.active');
                const tabId = activeTab.id;

                // Activate the corresponding tab
                const tabLink = document.querySelector(`[href="#${tabId}"]`);
                if (tabLink) {
                    tabLink.click();
                }
            }
        });

    </script>
<script>
    function updateNationality() {
        const countryDropdown = document.getElementById('country_id');
        const selectedCountryName = countryDropdown.options[countryDropdown.selectedIndex].text;
        const nationalityInput = document.getElementById('nationality');
        nationalityInput.value = selectedCountryName === 'دولة الإقامة' ? '' : selectedCountryName; // Avoid default placeholder
    }
</script>
<script>
    document.getElementById('logo-upload').addEventListener('change', function(event) {
        let file = event.target.files[0]; // Get the selected video file
        if (!file) return;

        let reader = new FileReader();
        let uploadProgress = document.getElementById('uploadProgress');
        let progressText = document.getElementById('progressText');
        let progressContainer = document.getElementById('progressContainer');
        let progressMessage = document.getElementById('progressMessage');
        let uploadButton = document.getElementById('next-tab-4');

        // Show progress bar
        progressContainer.style.display = 'block';
        uploadButton.disabled = true; // Disable submit button while loading

        // Read file in chunks and update progress
        reader.onprogress = function(event) {
            if (event.lengthComputable) {
                let percent = Math.round((event.loaded / event.total) * 100);
                uploadProgress.value = percent;
                progressText.innerText = percent + '%';
            }
        };

        // When file is fully loaded, enable submit button
        reader.onloadend = function() {
            uploadProgress.value = 100;
            progressText.innerText = '100% - تم رفع الفيديو!';
            progressMessage.innerText = 'تم رفع الفيديو بنجاح يمكنك الآن إكمال التسجيل';
            uploadButton.disabled = false;
        };

        // Read file to trigger progress updates
        reader.readAsArrayBuffer(file);
    });
</script>
<script>
    $(".nav-link").click(function () {
        $(".tab-pane").removeClass("show active");
        $($(this).attr("href")).addClass("show active");
    });

</script>

@endpush
