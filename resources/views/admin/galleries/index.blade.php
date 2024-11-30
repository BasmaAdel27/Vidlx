@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => '#' , 'title' => 'معرض أعمال (vidlex)' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-list"></span>	(vidlex) معرض أعمال
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('galleries-create')
                            <a href="{{route('admin.galleries.create')}}">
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
                        <input type="text" name="q" class="form-control" placeholder="بحث ... " value="{{request()->get('q')}}">
                    </form>
                </div>
            </div>
            <div class="col-12 p-3" style="overflow:auto">
                <div class="col-12 p-0" style="min-width:1100px;min-height: 600px;">


                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>العنوان</th>
                            <th>الوصف</th>
                            <th>التصنيفات</th>
                            <th>الفيديو</th>
                            <th>الحاله</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($galleries as $gallery)
                            <!-- Inside your table row -->
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$gallery->title}}</td>
                                <td>

                                    {{ Str::limit($gallery->description ?? '', 50) }}

                                    @if(strlen($gallery->description ?? '') > 50)
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#descriptionModal"
                                           data-description="{{ $gallery->description }}">
                                            مشاهدة المزيد
                                        </a>
                                    @endif
                                </td>

                                <td>
                                    <?php
                                        $categories=\App\Models\Category\Category::whereIn('id',json_decode($gallery->categories))->get();

                                        ?>
                                    @foreach($categories as $category)
                                    {{$category->name}} <br>
                                    @endforeach
                                </td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal{{$gallery->id}}">
                                        مشاهدة الفيديو
                                    </button>
                                    <!-- Video Modal -->
                                    <div class="modal fade" id="videoModal{{$gallery->id}}" tabindex="-1" aria-labelledby="videoModalLabel{{$gallery->id}}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="videoModalLabel{{$gallery->id}}">فيديو - {{ $gallery->title }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <video width="100%" controls>
                                                        <source src="{{asset($gallery->getFirstMediaUrl('galleries'))}}" type="video/mp4">
                                                        المتصفح الخاص بك لا يدعم الفيديو.
                                                    </video>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($galleries)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_gallery_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault"
                                                   {{ old('status', $gallery->is_active ?? 1) == "1" ? "checked" : "" }}
                                                   style="width: 50px;height:25px"
                                                   value="0" data-id="{{$gallery->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @can('galleries-update')
                                        <a href="{{route('admin.galleries.edit', $gallery)}}">
                                        <span class="btn btn-outline-success btn-sm font-small mx-1">
                                            <span class="fas fa-wrench"></span> تعديل
                                        </span>
                                        </a>
                                    @endcan

                                    @can('galleries-delete')
                                        <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" class="d-inline-block">
                                            @csrf
                                            @method("DELETE")
                                            <button class="btn btn-outline-danger btn-sm font-small mx-1"
                                                    onclick="return confirm('هل أنت متأكد من عملية الحذف ؟');">
                                                <span class="fas fa-trash"></span> حذف
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                            <div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="descriptionModalLabel">التفاصيل</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <<<!-- Full description content will be set here via JavaScript -->>>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin: 20px 20px;">إغلاق</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                {{$galleries->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        $(document).ready(function () {
        $('.change_gallery_status').on('change', function () {
            $.ajax({
                url: "{{route('admin.gallery.change_status')}}",
                method: "POST",
                data: {_token: "{{csrf_token()}}", id: $(this).attr('data-id')}
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            });
        });

            $('#descriptionModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var description = button.data('description'); // Extract description from data-* attribute

                // Update the modal's content
                var modal = $(this);
                modal.find('.modal-body').text(description);
            });
        });

    </script>

@endpush
