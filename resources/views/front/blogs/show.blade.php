@extends('layouts.app')
@section('content')
    <main>
        <header>
            @if($settings['intro_message'])
                <div class="message" style="background-color: var(--primary-color);">
                    <p style="color: #fff; font-size: 15px; font-weight: 700; text-align: center;">
                        {!! $settings['intro_message'] !!}
                    </p>
                </div>
            @endif
        </header>
        <section class="general-section single-blog large-section">
            <div class="container">
                <div class="image-contain">
                    <img src="{{$blog->main_image() ?? asset('site/assets/images/default-blog.jpg')}}" loading="lazy" alt=""/>
                </div>

                <div class="date">{{$date}}</div>

                <h2>{{$blog->title}}</h2>

                <p>{!! $blog->description !!}</p>
            </div>
        </section>
    </main>
@endsection
