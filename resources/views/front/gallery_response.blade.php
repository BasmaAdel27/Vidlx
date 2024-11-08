@foreach($galleries as $gallery)
    <div class="swiper-slide">
        <a
            href="{{ $gallery->getFirstMediaUrl('galleries') }}"
            data-fancybox="images"
            class="gallery-box"
            target="_blank"
        >
            <video class="gallery-img" controls>
                <source src="{{ $gallery->getFirstMediaUrl('galleries') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </a>
    </div>
@endforeach
