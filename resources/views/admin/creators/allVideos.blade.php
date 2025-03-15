@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creators.videos'), 'title' => 'اعمال صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span>اعمال صناع المحتوى
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                    </div>
                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="text" name="q" class="form-control" placeholder="بحث ... "
                               value="{{request()->get('q')}}">
                    </form>
                </div>
            </div>
            <div class="col-12 p-3" style="overflow:auto">
                <div class="col-12 p-0">


                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم صانع المحتوى</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creators as $creator)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$creator->name}}</td>
                                <td>

                                    <a href="{{route('admin.creators.show-videos',$creator)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> عرض
                                        </span>
                                    </a>


                                    <form method="POST"
                                          action="{{route('admin.creators.videos.delete',[$creator,$video])}}"
                                          class="d-inline-block">@csrf @method("DELETE")
                                        <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                            <span class="fas fa-trash "></span> حذف
                                        </button>
                                    </form>


                                </td>
                            </tr>
{{--                            @foreach($creator->getmedia('videos') as $video)--}}
{{--                                --}}
{{--                            @endforeach--}}
{{--                                <?php--}}
{{--                                $orders_videos = \App\Models\Order::where('creator_id', $creator->id)->where('status', \App\Models\Order::COMPLETED)--}}
{{--                                    ->where('add_video_to_creator', true)--}}
{{--                                    ->with('media')->get();--}}
{{--                                ?>--}}
{{--                            @foreach($orders_videos as $order_video)--}}
{{--                                @foreach($order_video->getMedia('product_video') as $video)--}}

{{--                                    <tr>--}}
{{--                                        <td>{{$loop->iteration}}</td>--}}
{{--                                        <td>{{$creator->name}}</td>--}}
{{--                                        <td>--}}
{{--                                            <video class="card-img-top" controls style="width: 200px;height: 200px">--}}
{{--                                                <source src="{{ asset($video->getUrl()) }}" type="video/mp4">--}}
{{--                                                Your browser does not support the video tag.--}}
{{--                                            </video>--}}
{{--                                        </td>--}}
{{--                                        <td>--}}
{{--                                            <form method="POST"--}}
{{--                                                  action="{{route('admin.orders.videos.delete',[$order_video,$video])}}"--}}
{{--                                                  class="d-inline-block">@csrf @method("DELETE")--}}
{{--                                                <button class="btn  btn-outline-danger btn-sm font-small mx-1"--}}
{{--                                                        onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">--}}
{{--                                                    <span class="fas fa-trash "></span> حذف--}}
{{--                                                </button>--}}
{{--                                            </form>--}}
{{--                                        </td>--}}
{{--                                    </tr>--}}
{{--                                @endforeach--}}
{{--                            @endforeach--}}
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">لا يوجد بيانات</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 p-3">
                {{$creators->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection
