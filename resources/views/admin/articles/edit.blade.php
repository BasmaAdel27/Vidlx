@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <div class="col-12 col-lg-12 p-0 ">
            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.articles.update', $article)}}">
                @csrf
                @method("PUT")
                <input type="hidden" name="temp_file_selector" id="temp_file_selector" value="{{ uniqid() }}">
                <div class="col-12 col-lg-12 p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> تعديل مقال
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>

                    <div class="col-12 p-3 row">

                        <!-- Slug (URL) -->
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12"> الرابط </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="slug" required maxlength="190" class="form-control"
                                       value="{{ old('slug', $article->slug) }}">
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12"> العنوان </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="title" required maxlength="190" class="form-control"
                                       value="{{ old('title', $article->title) }}">
                            </div>
                        </div>

                        <!-- Main Image -->
                        <div class="col-12 p-2">
                            <div class="col-12"> الصورة الرئيسية </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="main_image" class="filepond" accept="image/*">
                            </div>
                            <!-- Image Preview -->
                            @if($article->main_image)
                                <div class="col-12 pt-3">
                                    <img src="{{ $article->main_image() }}" class="img-fluid rounded"
                                         style="max-width: 200px; max-height: 200px;">
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="col-12  p-2">
                            <div class="col-12"> الوصف </div>
                            <div class="col-12 pt-3">
                                <textarea name="description" class="editor with-file-explorer">{{ old('description', $article->description) }}</textarea>
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 p-2">
                            <div class="col-12"> ميتا الوصف </div>
                            <div class="col-12 pt-3">
                                <textarea name="meta_description" class="form-control" style="min-height:150px">{{ old('meta_description', $article->meta_description) }}</textarea>
                            </div>
                        </div>

                        <!-- Featured -->
                        <div class="col-12 p-2">
                            <div class="col-12"> مميز </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="is_featured">
                                    <option value="0" {{ old('is_featured', $article->is_featured) == "0" ? 'selected' : '' }}>لا</option>
                                    <option value="1" {{ old('is_featured', $article->is_featured) == "1" ? 'selected' : '' }}>نعم</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="col-12 p-3">
                    <button class="btn btn-success" id="submitEvaluation">حفظ</button>
                </div>

            </form>
        </div>
    </div>
@endsection
