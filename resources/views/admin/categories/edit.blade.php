@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.categories.index'), 'title' => 'التصنيفات', 'isactive' => false],
                ['url' => '#', 'title' => $category->title, 'isactive' => true],
            ];
        @endphp


        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST"
                  action="{{route('admin.categories.update',$category)}}">
                @csrf
                @method("PUT")
                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">


                        @foreach($locales as $locale)
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    الاسم_{{$locale}}
                                </div>
                                <div class="col-12 pt-3">
                                    <input type="text" name="{{$locale}}[name]" required minlength="5"
                                           class="form-control" value="{{$category->translate($locale)->name}}">
                                </div>
                            </div>
                        @endforeach

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحالة
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="status" required>
                                    <option>اختر من فضلك</option>
                                    <option @if($category->status=="0") selected @endif value="0">غير مفعل</option>
                                    <option @if($category->status=="1") selected @endif value="1"> مفعل</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الصورة
                            </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="category_image" class="filepond" accept="image/*">
                            </div>
                            <div class="col-12 p-0">
                                @if ($category->getCategoryImage('category_image'))
                                    <img src="{{ $category->getFirstMediaUrl('category_image') }}" alt="category_image"
                                         style="width: 100px; height: auto;">
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-12 p-3">
                    <button class="btn btn-success" id="submitEvaluation">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection


