@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creators.index'), 'title' => 'صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span> صناع المحتوى
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('creators-create')
                            <a href="{{route('admin.creators.create')}}">
                                <span class="btn btn-primary"><span class="fas fa-plus"></span> إضافة جديد</span>
                            </a>
                        @endcan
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
                            <th>الاسم</th>
                            <th>البريد الالكتروني</th>
                            <th>الجوال</th>
                            <th>الدولة / المدينة</th>
                            <th>الحالة</th>
                            <th>حالة روابط التواصل</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creators as $creator)
                            <tr>
                                <td>{{$creator->id}}</td>
                                <td>{{$creator->name}}</td>
                                <td>{{$creator->email}}</td>
                                <td>{{$creator->phone}}</td>
                                <td>{{$creator->country->name}} / {{$creator->city->name}}</td>
                                <td>
                                    @if($creator)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_creator_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault"
                                                   {{old('blocked',$creator??0)=="0"?"checked":""}} style="width: 50px;height:25px"
                                                   value="1" data-id="{{$creator->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="form-switch">
                                        <input name="hide_social_media" class="form-check-input hide_creator_socialMedia"
                                               type="checkbox"
                                               id="flexSwitchCheckDefault2"
                                               {{ old('hide_social_media', $creator->creator->hide_social_media ?? 0) ? 'checked' : '' }}
                                               style="width: 50px; height: 25px"
                                               value="1"
                                               data-id="{{ $creator->creator->id }}">
                                    </div>

                                </td>
                                <td>
                                    @can('creators-read')
                                        <a href="{{route('admin.creators.show',$creator)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> عرض
                                        </span>
                                        </a>
                                    @endcan

                                    {{--							@can('notifications-create')--}}
                                    {{--							<a href="{{route('admin.notifications.index',['user_id'=>$user->id])}}">--}}
                                    {{--							<span class="btn  btn-outline-primary btn-sm font-small mx-1">--}}
                                    {{--								<span class="far fa-bells"></span> الاشعارات--}}
                                    {{--							</span>--}}
                                    {{--							</a>--}}
                                    {{--							<a href="{{route('admin.notifications.create',['user_id'=>$user->id])}}">--}}
                                    {{--							<span class="btn  btn-outline-primary btn-sm font-small mx-1">--}}
                                    {{--								<span class="far fa-bell"></span>--}}
                                    {{--							</span>--}}
                                    {{--							</a>--}}
                                    {{--							@endcan--}}


                                    @can('creators-update')
                                        <a href="{{route('admin.creators.edit',$creator)}}">
							<span class="btn  btn-outline-success btn-sm font-small mx-1">
								<span class="fas fa-wrench "></span> تعديل
							</span>
                                        </a>
                                    @endcan


                                    @can('creators-delete')
                                        <form method="POST" action="{{route('admin.creators.destroy',$creator)}}"
                                              class="d-inline-block">@csrf @method("DELETE")
                                            <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                    onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                                <span class="fas fa-trash "></span> حذف
                                            </button>
                                        </form>
                                    @endcan


                                </td>
                            </tr>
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


@push('scripts')
    <script type="module">
        $('.change_creator_status').on('change', function () {
            $.ajax({
                url: "{{route('admin.creators.change_status')}}",
                method: "POST",
                data: {_token: "{{csrf_token()}}", id: $(this).attr('data-id')}
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            });
        });

        $('.hide_creator_socialMedia').on('change', function () {
            var isChecked = $(this).is(':checked') ? 1 : 0;
            var creatorId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('admin.creators.hide_socialMedia') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: creatorId,
                    hide_social_media: isChecked
                }
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            }).fail(function () {
                toastr.error('حدث خطأ أثناء التعديل');
            });
        });
    </script>

@endpush
