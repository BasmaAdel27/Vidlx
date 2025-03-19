@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => '#' , 'title' => 'أعمال صناع المحتوى المقبولين' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-list"></span>	أعمال صناع المحتوى المقبولين
                    </div>
                    <div class="col-12 col-lg-4 p-0">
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
                            <th>اسم صانع المحتوى</th>
                            <th>الفيديو</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creators as $creator)
                            <!-- Inside your table row -->
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$creator->user->name}}</td>
                                <td>
                                    <a href="{{ asset($creator->user->getFirstMediaUrl('videos')) }}" download class="btn btn-primary">
                                        تحميل الفيديو
                                    </a>
                                </td>
                                <td>
                                    <div class="button-container" style="margin: 10px auto;">
                                        <a href="#"
                                           data-bs-toggle="modal"
                                           data-bs-target="#uploadVideoModal_{{ $creator->id }}"
                                           class="btn btn-outline-success btn-sm font-small mx-1">
                                            <span>تنفيذ الخدمة</span>
                                        </a>
                                    </div>
                                    <div class="modal fade" id="uploadVideoModal_{{ $creator->id }}" tabindex="-1"
                                         aria-labelledby="uploadVideoModalLabel_{{ $creator->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="uploadVideoModalLabel_{{ $creator->id }}">رفع الفيديو</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.creatorVideo.update', $creator->user_id) }}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('put')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label for="videoFile_{{ $creator->id }}">اختر الفيديو:</label>
                                                            <input type="file" class="form-control" id="videoFile_{{ $creator->id }}"
                                                                   name="video" accept="video/*" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer" style="margin: 20px">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                        <button type="submit" class="btn btn-success">رفع الفيديو</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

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

