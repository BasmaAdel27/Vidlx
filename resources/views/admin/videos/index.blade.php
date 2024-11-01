@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#',
                'title' => 'اعمالي ' ,'isactive' => true]
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 px-0">
            <div class="col-12 p-0 row">
                <div class="col-12 col-lg-4 py-3 px-3">
                    <span class="fas fa-list"></span>أعمالي
                </div>
                <div class="col-12 col-lg-4 p-0">
                </div>
                <!-- Button to open the modal -->
                <div class="col-12 col-lg-4 p-2 text-lg-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadVideoModal">
                        <span class="fas fa-plus"></span> إضافة فيديو
                    </button>
                </div>

                <!-- Bootstrap Modal for video upload -->
                <div class="modal fade" id="uploadVideoModal" tabindex="-1" aria-labelledby="uploadVideoModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="uploadVideoForm" action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label for="video" class="form-label" >اختر الفيديو</label>
                                        <input type="file" name="video" id="video" class="form-control" accept="video/*" >
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin: 20px 20px">إغلاق</button>
                                    <button type="submit" class="btn btn-primary">تحميل</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <div class="col-12 divider" style="min-height: 2px;"></div>
        </div>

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
                            <form method="POST" action="{{route('admin.videos.destroy',$video)}}"
                                  class="d-inline-block">@csrf @method("DELETE")
                                <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                        onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                    <span class="fas fa-trash "></span> حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
