@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creator.videos'),
                'title' => 'اعمالي ' ,'isactive' => true]
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->

        <!-- Loop through orders and display videos -->
        <div class="row">
            @foreach($orders as $order)
                <div class="col-md-4 p-2">
                    <div class="card" style="width: 18rem;">
                        @if($order->hasMedia('product_video'))
                            @foreach($order->getMedia('product_video') as $video)
                                <video class="card-img-top" controls>
                                    <source src="{{ $video->getUrl() }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endforeach
                        @else
                            <img src="path/to/default/image.jpg" class="card-img-top" alt="No Video Available">
                        @endif
                        <div class="card-body">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="card-link">تفاصيل الطلب</a>/
                            @foreach($order->getMedia('product_video') as $video)
                                <a href="{{ $video->getUrl() }}" class="card-link" download>تحميل الفيديو</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
            @foreach($videos as $video)
                <div class="col-md-4 p-2">
                    <div class="card" style="width: 18rem;">
                        @if($video)
                                <video class="card-img-top" controls>
                                    <source src="{{ $video->getUrl() }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                        @else
                            <img src="path/to/default/image.jpg" class="card-img-top" alt="No Video Available">
                        @endif
                        <div class="card-body">
                                <a href="{{ $video->getUrl() }}" class="card-link" download>تحميل الفيديو</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
