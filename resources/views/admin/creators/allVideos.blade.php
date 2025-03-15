@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- Breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creators.videos'), 'title' => 'اعمال صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>

        <div class="col-12 main-box p-0">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span> اعمال صناع المحتوى
                    </div>
                    <div class="col-12 col-lg-8 p-2 text-lg-end">
                        <!-- Placeholder for actions -->
                    </div>
                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <!-- Search Bar -->
            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="text" name="q" class="form-control" placeholder="بحث ... "
                               value="{{ request()->get('q') }}">
                    </form>
                </div>
            </div>

            <!-- Video Table -->
            <div class="col-12 p-3" style="overflow:auto">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم صانع المحتوى</th>
                        <th>تحكم</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($creators as $creator)
                        @php
                            $creatorVideos = $creator->getMedia('videos');
                            $ordersVideos = \App\Models\Order::where('creator_id', $creator->id)
                                ->where('status', \App\Models\Order::COMPLETED)
                                ->where('add_video_to_creator', true)
                                ->with('media')
                                ->get();
                        @endphp

                        @foreach($creatorVideos as $video)
                            <tr>
                                <td>{{ $loop->parent->iteration }}</td>
                                <td>{{ $creator->name }}</td>
                                <td>

                                    <a href="{{route('admin.creators.show-videos',$creator)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> عرض
                                        </span>
                                    </a>


                                    <form method="POST"
                                          action="{{ route('admin.creators.videos.delete', [$creator, $video]) }}"
                                          class="d-inline-block">
                                        @csrf @method("DELETE")
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm font-small mx-1 delete-confirm">
                                            <span class="fas fa-trash"></span> حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @foreach($ordersVideos as $order)
                            @foreach($order->getMedia('product_video') as $video)
                                <tr>
                                    <td>{{ $loop->parent->parent->iteration }}</td>
                                    <td>{{ $creator->name }}</td>
                                    <td>
                                        <a href="{{route('admin.creators.show-videos',$creator)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> عرض
                                        </span>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.orders.videos.delete', [$order, $video]) }}"
                                              class="d-inline-block">
                                            @csrf @method("DELETE")
                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm font-small mx-1 delete-confirm">
                                                <span class="fas fa-trash"></span> حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach

                    @if($creators->isEmpty())
                        <tr>
                            <td colspan="3" class="text-center">لا يوجد بيانات</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="col-12 p-3">
                {{ $creators->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- Confirmation Dialog -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-confirm').forEach(button => {
                button.addEventListener('click', function (event) {
                    if (!confirm('هل أنت متأكد من عملية الحذف ؟')) {
                        event.preventDefault();
                    }
                });
            });
        });
    </script>
@endsection
