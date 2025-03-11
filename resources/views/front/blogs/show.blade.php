@extends('layouts.app')
@section('content')
<main>
    <section class="general-section single-blog large-section">
        <div class="container">
            <div class="image-contain">
                <img src="{{$blog->main_image()}}" loading="lazy" alt="" />
            </div>

            <div class="date">{{$date}}</div>

            <h2>{{$blog->title}}</h2>

            <p>{!! $blog->description !!}</p>
        </div>
    </section>
</main>
@endsection
