@extends('layouts.app')
@section('content')

    <main>
        <section class="not-found general-section large-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-12 mb-3">
                        <div class="image-contain">
                            <img src="{{ asset('site/assets/images/404.svg') }}" loading="lazy" alt=""/>
                        </div>
                    </div>

                    <div class="col-lg-7 col-12 mb-3">
                        <div class="contain">
                <span class="sub-title">
                  يبدو أننا نواجه بعض المشاكل!
                </span>

                            <h1>
                                لا تقلق يعمل فريقنا على حلها بأقرب وقت.
                            </h1>

                            <p class="desc">
                                تظهر هذه الصفحة بشكل مؤقت في حال وجود تحسينات او تطويرات او خلال حل مشاكل في واجهة
                                المستخدم
                            </p>

                            <div class="button-contain">
                                <a href="{{ route('home') }}" class="custom-btn primary-btn">
                    <span>
                      العودة للرئيسية
                    </span>
                                </a>

                                {{--                                <a href="/" class="custom-btn dark-btn">--}}
                                {{--                    <span>--}}
                                {{--                      العودة للرئيسية--}}
                                {{--                    </span>--}}
                                {{--                                </a>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
