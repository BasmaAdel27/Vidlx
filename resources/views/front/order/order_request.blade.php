@extends('layouts.app')
@section('content')
    <main>
        <form class="form-contain general-section patterns large-section"
              action="{{route('store.order',['creator_id'=>$creator->user->id])}}" method="post"
              enctype="multipart/form-data">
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
                                    <option value="" {{ old('video_duration') == '' ? 'selected' : '' }}>
                                        إختر مدة الفيديو 30 الى 60 ث / 60 الى 90 ث / .....
                                    </option>
                                    <option
                                        value="30 الى 60 ث" {{ old('video_duration') == '30 الى 60 ث' ? 'selected' : '' }}>
                                        30 الى 60 ث
                                    </option>
                                    <option
                                        value="60 الى 90 ث" {{ old('video_duration') == '60 الى 90 ث' ? 'selected' : '' }}>
                                        60 الى 90 ث
                                    </option>
                                    <option
                                        value="90 الى 120 ث" {{ old('video_duration') == '90 الى 120 ث' ? 'selected' : '' }}>
                                        90 الى 120 ث
                                    </option>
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
                                    <option value="" {{ old('video_type') == '' ? 'selected' : '' }}>
                                        إعلانى / ugc / تجربة منتج صادقه .....
                                    </option>
                                    <option value="إعلانى" {{ old('video_type') == 'إعلانى' ? 'selected' : '' }}>
                                        إعلانى
                                    </option>
                                    <option value="ugc" {{ old('video_type') == 'ugc' ? 'selected' : '' }}>ugc</option>
                                    <option
                                        value="تجربة منتج صادقه" {{ old('video_type') == 'تجربة منتج صادقه' ? 'selected' : '' }}>
                                        تجربة منتج صادقه
                                    </option>
                                </select>
                            </div>
                        </div>
                        @error('video_type')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        {{--                        <div class="form-group">--}}
                        {{--                            <label for=""> أبعاد الفيديو </label>--}}

                        {{--                            <div class="aspect-ratios-container">--}}
                        {{--                                @php--}}
                        {{--                                    $selectedShots = old('video_shot', []);--}}
                        {{--                                @endphp--}}
                        {{--                                @foreach (['3:4', '2:1', '4:3', '16:9', '1:1', '9:16'] as $shot)--}}
                        {{--                                    <label class="aspect-ratio">--}}
                        {{--                                        <input type="checkbox" name="video_shot" value="{{ $shot }}"--}}
                        {{--                                            {{ $shot === $selectedShots ? 'checked' : '' }}>--}}
                        {{--                                        <span>{{ $shot }}</span>--}}
                        {{--                                    </label>--}}
                        {{--                                @endforeach--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                        <div class="form-group">
                            <label for=""> أبعاد الفيديو </label>

                            <div class="aspect-ratios-container">
                                <div class="data">
                                    <label class="aspect-ratio tiktok">
                                        <input type="checkbox" class="video-shot" name="video_shot" value="9:16"/>
                                        <span>
                        <img
                            src="{{asset('site/assets/images/aspeact/tiktok.svg')}}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>

                                    <p>9:16</p>
                                </div>

                                <div class="data">
                                    <label class="aspect-ratio instagram">
                                        <input type="checkbox" class="video-shot" name="video_shot" value="1:1"/>
                                        <span>
                        <img
                            src="{{ asset('site/assets/images/aspeact/instgram.svg') }}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>

                                    <p>1:1</p>
                                </div>

                                <div class="data">
                                    <label class="aspect-ratio youtube-big">
                                        <input type="checkbox"  class="video-shot" name="video_shot" value="16:9"/>
                                        <span>
                        <img
                            src="{{ asset('site/assets/images/aspeact/youtube.svg') }}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>
                                    <p>16:9</p>
                                </div>

                                <div class="data">
                                    <label class="aspect-ratio youtube-small">
                                        <input type="checkbox" class="video-shot" name="video_shot" value="4:3"/>
                                        <span>
                        <img
                            src="{{asset('site/assets/images/aspeact/youtube.svg')}}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>

                                    <p>4:3</p>
                                </div>

                                <div class="data">
                                    <label class="aspect-ratio big-frame">
                                        <input type="checkbox" class="video-shot" name="video_shot" value="2:1"/>
                                        <span>
                        <img
                            src="{{ asset('site/assets/images/aspeact/big-frame.svg') }}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>

                                    <p>2:1</p>
                                </div>

                                <div class="data">
                                    <label class="aspect-ratio frame">
                                        <input type="checkbox" class="video-shot" name="video_shot" value="3:4"/>
                                        <span>
                        <img
                            src="{{ asset('site/assets/images/aspeact/frame.svg') }}"
                            loading="lazy"
                            alt=""
                        />
                      </span>
                                    </label>
                                    <p>3:4</p>
                                </div>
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
                                                src="{{ asset('site/assets/images/icons/upload-icon.svg') }}"
                                                alt="Upload Icon"
                                            />
                                            <p id="file-name-display">
                                                {{ old('product_file') ? old('product_file') : 'تحميل ملف يحتوى على صور للمنتج' }}
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                @error('product_file')
                                <small class="error">
                                    {{$message}}
                                </small><br>
                                @enderror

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

                                @error('product_logo')
                                <small class="error">
                                    {{$message}}
                                </small>
                                @enderror
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="form-group">
                                    <label for=""> إسم المنتج </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="إسم المنتج"
                                            name="product_name"
                                            value="{{old('product_name')}}"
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
                                            value="{{old('company_name')}}"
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
                            <label for=""> الوصف </label>
                            <div class="form-icon text-area">
                          <textarea
                              name="product_description"
                              class="form-control px-2"
                              placeholder="تفاصيل الوصف"
                              id=""

                          >{{old('product_description')}}</textarea>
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
                  >{{old('product_instructions')}}</textarea>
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

                            <p class="details-text">
                            <span>
                            ملاحظة: 
                            </span>
                            
                            ارسال المنتج لصانع المحتوى يزيد من ثقة المستخدمين بكلام المؤثر.
                            </p>

                            <div class="form-icon text-area">
                  <textarea
                      name="note"
                      class="form-control px-2"
                      placeholder="أكتب تفاصيل الهديه ..."
                      id=""
                  >{{old('note')}}</textarea>
                            </div>
                        </div>
                        @error('note')
                        <small class="error">
                            {{$message}}
                        </small>
                        @enderror
                        <div class="wrapper">
                            <input type="checkbox" name="add_video_to_creator" id="remain" class="radio-check" value="1"
                                {{ old('add_video_to_creator') ? 'checked' : '' }}>
                            <label class="radio-title" for="remain">
                                أوافق على نشر هذا الفيديو لدى صانع المحتوى
                            </label>
                        </div>
                        <div class="row">

                            <div class="col-6">
                                <button
                                    type="submit"
                                    data-toggle="modal"
                                    class="custom-btn primary-btn"
                                    name="payment_method_type"
                                    value="wallet"
                                >
                                    <span> الدفع عن طريق المحفظه </span>
                                </button>
                            </div>

                            <div class="col-6">
                                <button
                                    type="submit"
                                    data-toggle="modal"
                                    class="custom-btn primary-btn"
                                    name="payment_method_type"
                                    value="payment"
                                >
                                    <span>الدفع عن طريق البطاقة </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

@endsection
@push('scripts')

    <script>
        // Select all checkboxes with the class "video-shot"
        const checkboxes = document.querySelectorAll('.video-shot');

        // Add a click event listener to each checkbox
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('click', () => {
                // Uncheck all checkboxes except the one clicked
                checkboxes.forEach(box => {
                    if (box !== checkbox) {
                        box.checked = false;
                    }
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('error'))
        <script>
            Swal.fire({
                title: 'success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
<script>

function handleFileChange(event, displayElementId) {
        const fileInput = event.target;
        const fileNameDisplay = document.getElementById(displayElementId);

        if (fileInput.files.length > 0) {
            fileNameDisplay.textContent = fileInput.files[0].name; // Display the uploaded file name
        } else {
            fileNameDisplay.textContent = 'تحميل ملف يحتوى على صور للمنتج'; // Default placeholder
        }
    }

</script>

@endpush
