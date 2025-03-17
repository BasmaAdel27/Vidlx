@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.clients.index'), 'title' => 'المستخدمين', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-user-circle"></span>المستخدمين
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('users-create')
                            <a href="{{route('admin.clients.create')}}">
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
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$client->name}}</td>
                                <td>{{$client->email}}</td>
                                <td>{{$client->phone}}</td>

                                <td>
                                    @if($client)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_creator_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault1"
                                                   {{old('blocked',$client??0)=="0"?"checked":""}} style="width: 50px;height:25px"
                                                   value="1" data-id="{{$client->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>


                                    @can('users-update')

                                        <a href="{{route('admin.clients.edit',$client)}}">
                                            <span class="btn  btn-outline-success btn-sm font-small mx-1">
                                                <span class="fas fa-wrench "></span> تعديل
                                            </span>
                                        </a>

                                        <form method="POST" action="{{ route('admin.clients.changeType', $client) }}" class="d-inline-block">
                                            @csrf
                                            <button class="btn  btn-outline-warning btn-sm font-small mx-1"
                                                    onclick="var result = confirm('هل أنت متأكد من عملية التحويل ؟');if(result){}else{event.preventDefault()}">
                                                <span class="fas fa-user "></span> تحويل لصانع محتوى
                                            </button>
                                        </form>

                                    @endcan


                                    @can('users-delete')
                                        <form method="POST" action="{{route('admin.clients.destroy',$client)}}"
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
                {{$clients->links()}}
{{--                {{$clients->appends(request()->query())->links()}}--}}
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
    </script>
@endpush
