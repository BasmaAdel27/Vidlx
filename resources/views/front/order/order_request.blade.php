@extends('layouts.app')
@section('content')
    <main>
        <form class="form-contain general-section patterns large-section" action="{{route('store.order',['creator_id'=>$creator->user->id])}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="container">
                <div class="heading text-center">
                    <h1>
                        إنشاء طلب

                        <span> بيانات الخدمة </span>
                    </h1>
                </div>

                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="form-group">
                            <label for=""> مدة الفيديو </label>

                            <div class="form-icon select-data">
                                <select name="video_duration" class="form-control px-2" id="">
                                    <option value="">
                                        إختر مدة الفيديو 30 الى 60 ث / 60 الى 90 ث / .....
                                    </option>
                                    <option value="30 الى 60 ث">30 الى 60 ث</option>
                                    <option value="60 الى 90 ث">60 الى 90 ث</option>
                                    <option value="90 الى 120 ث">90 الى 120 ث</option>
                                </select>
                            </div>
                        </div>
                        @error('video_duration')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for=""> نوع الفيديو </label>

                            <div class="form-icon select-data">
                                <select name="video_type" class="form-control px-2" id="">
                                    <option value="">
                                        إعلانى / ugc / تجربة منتج صادقه .....
                                    </option>
                                    <option value="إعلانى">إعلانى</option>
                                    <option value="ugc">ugc</option>
                                    <option value="تجربة منتج صادقه">تجربة منتج صادقه</option>
                                </select>
                            </div>
                        </div>
                        @error('video_type')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for=""> أبعاد الفيديو </label>

                            <div class="aspect-ratios-container">
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="3:4" />
                                    <span>3:4</span>
                                </label>
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="2:1" />
                                    <span>2:1</span>
                                </label>
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="4:3" />
                                    <span>4:3</span>
                                </label>
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="16:9" />
                                    <span>16:9</span>
                                </label>
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="1:1" />
                                    <span>1:1</span>
                                </label>
                                <label class="aspect-ratio">
                                    <input type="checkbox" name="video_shot" value="9:16" />
                                    <span>9:16</span>
                                </label>
                            </div>
                        </div>
                        @error('video_shot')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="row">
                            <div class="col-12">
                                <div class="heading">
                                    <h1>بيانات المنتج</h1>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for=""> صورة المنتج </label>

                                    <div class="upload-box text-center" id="logo-upload-box">
                                        <input
                                            type="file"
                                            id="logo-upload"
                                            hidden
                                            name="product_file"
                                        />
                                        <label for="logo-upload" class="upload-label">
                                            <img
                                                src="{{asset('site/assets/images/icons/upload-icon.svg')}}"
                                                alt="Upload Icon"
                                            />
                                            <p>تحميل ملف يحتوى على صور للمنتج</p>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for=""> الشعار (إختيارى) </label>

                                    <div class="upload-box text-center" id="product-upload-box">
                                        <input
                                            type="file"
                                            id="product-upload"
                                            accept="image/*"
                                            hidden
                                            name="product_logo"
                                        />
                                        <label for="product-upload" class="upload-label">
                                            <img
                                                src="{{asset('site/assets/images/icons/upload-icon.svg')}}"
                                                alt="Upload Icon"
                                            />
                                            <p>تحميل صورة الشعار</p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('product_file')
                            <small class="error">
                                {{$message}}
                            </small><br>
                            @enderror

                            @error('product_logo')
                            <small class="error">
                                {{$message}}
                            </small>
                            @enderror
                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for=""> إسم المنتج </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="إسم المنتج"
                                            name="product_name"
                                        />
                                    </div>
                                </div>
                            </div>
                            @error('product_name')
                            <small class="error">
                                {{$message}}
                            </small>
                            @enderror
                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for=""> إسم الشركه (إختيارى) </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="إسم الشركه (إختيارى)"
                                            name="company_name"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('company_name')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for=""> تاريخ الإستلام </label>
                            <div class="form-icon">
                              <input
                                  name="delivery_date"
                                  type="date"
                                  class="form-control px-2"

                              >
                            </div>
                        </div>
                        @error('delivery_date')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for=""> الوصف </label>
                            <div class="form-icon text-area">
                  <textarea
                      name="product_description"
                      class="form-control px-2"
                      placeholder="تفاصيل الوصف"
                      id=""

                  ></textarea>
                            </div>
                        </div>
                        @error('product_description')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for="">
                                هل تريد التركيز على أمر معين؟ ( إختيارى )
                            </label>
                            <div class="form-icon text-area">
                  <textarea
                      name="product_instructions"
                      class="form-control px-2"
                      placeholder="هل تريد التركيز على أمر معين؟ ( إختيارى ) "
                      id=""
                  ></textarea>
                            </div>
                        </div>
                        @error('product_instructions')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="form-group">
                            <label for="">
                                هل يوجد هدية أو خصم مقدم من صاحب المنتج؟ ( إختيارى )
                            </label>
                            <div class="form-icon text-area">
                  <textarea
                      name="note"
                      class="form-control px-2"
                      placeholder="أكتب تفاصيل الهديه ..."
                      id=""
                  ></textarea>
                            </div>
                        </div>
                        @error('note')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="wrapper">
                            <input
                                type="checkbox"
                                name="add_video_to_creator"
                                id="remain"
                                class="radio-check"
                                value="1"
                            />

                            <label class="radio-title" for="remain">
                                أوافق على نشر هذا الفيديو لدى صانع المحتوى
                            </label>
                        </div>

                        <button
                            type="submit"
                            data-toggle="modal"
                            data-target="#orderDetailsModal"
                            class="custom-btn primary-btn"
                        >
                            <span> إنشاء طلب ( السعر: ${{$creator->price}} ) </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </main>
    @if(session('order'))
    <div
        class="modal fade"
        id="orderDetailsModal"
        tabindex="-1"
        aria-labelledby="orderDetailsModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>تفاصيل الطلب</h1>

                    <a
                        href="#"
                        type="button"
                        class="close-popup"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </a>
                </div>

                <div class="modal-body">
                    <div class="contain">
                        <div class="row">
                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name">مدة الفيديو: </span>

                                    <span class="data"> {{session('order')->video_duration}} </span>
                                </div>
                            </div>

                            <div class="col-6 mb-2">
                                <div class="data-contain">
                                    <span class="name"> نوع الفيديو: </span>

                                    <span class="data">{{session('order')->video_type}} </span>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> تاريخ الإستلام: </span>

                                    <span class="data"> {{session('order')->delivery_date}} </span>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <div class="data-contain">
                                    <span class="name"> اكمالى التكلفة: </span>

                                    <span class="data primary"> ${{$creator->price}}</span>
                                </div>
                            </div>
                        </div>

                        <form action="" class="form-contain">
                            <div class="form-group">
                                <label for=""> رقم البطاقة </label>
                                <div class="form-icon">
                                    <input
                                        type="text"
                                        class="form-control px-2"
                                        placeholder="رقم البطاقة"
                                    />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-6 px-2">
                                        <label for=""> تاريخ إنتهاء الصلاحيه </label>
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="MM/YY"
                                            />
                                        </div>
                                    </div>

                                    <div class="col-6 px-2">
                                        <label for=""> VCC </label>
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="VCC"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="#" class="custom-btn primary-btn w-100">
                  <span>
                    إدفع الآن ( {{$creator->price}} $ )
                  </span>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
@push('scripts')
    @if(session('order_details'))
        <script>
            $(document).ready(function() {
console.log($('#orderDetailsModal').modal('show'))    ;            // Ensure the modal shows up after the document is ready
                $('#orderDetailsModal').modal('show');
            });
        </script>
    @endif


@endpush
