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


        <!-- Sub Header -->
        <section class="sub-header mt-5">
            <div class="container">
                <h1>مدونة Vidlx</h1>
            </div>
        </section>

        <!-- Blog Listing -->
        <section class="blogs general-section">
            <div class="container">
                <div class="row">
                    @forelse($blogs as $blog)
                            <?php
                            $date = \Carbon\Carbon::parse($blog->created_at)
                                ->locale('ar')
                                ->translatedFormat('d M, Y'); // Ensures correct month translation
                            ?>
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="blog-box">
                                <div class="contain">
                                    <div class="date">{{ $date }}</div>
                                    <h2>{{ $blog->title }}</h2>
                                    <p>
                                        {!! Str::limit(strip_tags($blog->description), 100, '...') !!}
                                    </p>

                                    <a href="{{ route('blog.show', $blog->id) }}" class="see-more">
                                        <span> قراءة المزيد </span>
                                        <img src="{{ asset('site/assets/images/icons/left-arrow.svg') }}" loading="lazy" alt="" />
                                    </a>
                                </div>

                                <!-- Blog Image -->
                                <div class="image-contain">
                                    <img src="{{ $blog->main_image() ?? asset('site/assets/images/default-blog.jpg') }}"
                                         loading="lazy"
                                         alt="{{ $blog->title }}" />
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- No Blogs Available -->
                        <div class="col-12 text-center">
                            <div class="empty-data">
                                <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt="No Data" />
                                <h2>لا يوجد بيانات لعرضها</h2>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
