@extends('front.auth.layouts.main')

@section('title', 'التسجيل كصانع محتوى')

@section('content')
    <section class="login-page">
        <div class="container-fluid">
            <div class="row">
                <!-- Left Content -->
                <div class="col-lg-6 col-12 order-mobile-1 px-0">
                    <div class="contain">
                        <h1>
                            مكان واحد حيث يلتقي <span> الإبداع </span> مع النجاح.
                        </h1>
                        <p>
                            مرحباً بكم في Vidlx، المنصة الرائدة في الحصول على إعلانات UGC.
                            نحن نقدم حلولاً مبتكرة لتعزيز علامتك التجارية من خلال محتوى إبداعي، فريد، ومؤثر من صنع مستخدميكم.
                            <!-- More content here -->
                        </p>
                    </div>
                </div>

                <!-- Right Content - Form -->
                <div class="col-lg-6 col-12 order-mobile-0 px-0">
                    <div class="form-contain">
                        <div class="heading">
                            <h1>إنشاء حساب <span> كصانع محتوى </span></h1>
                        </div>

                        <!-- Tabs -->
                        <ul class="nav nav-tabs four-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="profile3-tab" data-toggle="tab" href="#profile3" role="tab" aria-controls="profile3" aria-selected="false">
                                    <div class="icon-data">4</div>
                                    <span>فيديو اختباري</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Form -->
                        <form action="{{ route('creator.updateVideo') }}" method="POST" id="validate-form" enctype="multipart/form-data">
                            @csrf
                            <div class="tab-content" id="myTabContent">
                                <!-- Video Upload Tab -->
                                <div class="tab-pane fade show active" id="profile3" role="tabpanel" aria-labelledby="profile3-tab">
                                    <div class="heading">
                                        <p>من فضلك قم بعمل فيديو تتحدث فيه عن موقع Vidlx و عن كيفيه الربح من خلال الموقع.</p>
                                        <ul class="list">
                                            <li>فيديو احترافى</li>
                                            <li>جودة عاليه</li>
                                            <li>الخلفيه عباره عن لون واحد</li>
                                            <li>مدة الفيديو تتراوح بين 60 الى 120 ثانيه</li>
                                            <li>أبعاد الفيديو 1x1</li>
                                        </ul>
                                    </div>

                                    <!-- Video Upload Input -->
                                    <div class="form-group">
                                        <label for="video">فيديو إختبارى</label>
                                        <div class="upload-box text-center" id="logo-upload-box">
                                            <input type="file" id="logo-upload" accept="image/*" hidden name="video">
                                            <label for="logo-upload" class="upload-label">
                                                <img src="{{ asset('site/assets/images/icons/upload-icon.svg') }}" alt="Upload Icon">
                                                <p>تحميل الفيديو</p>
                                            </label>
                                        </div>
                                        @error('video')
                                        <small class="error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Checkbox Agreement -->
                                    <div class="wrapper">
                                        <input type="checkbox" name="publish_video" id="remain" class="radio-check" value="1">
                                        <label class="radio-title" for="remain">
                                            أوافق على إستخدام هذا الفيديو كمحتوى إعلانى لشركه <span class="link">Vidlx</span>
                                        </label>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" class="custom-btn primary-btn w-100 mb-2">
                                        <span> إنشاء حساب </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
