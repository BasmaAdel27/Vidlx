@extends('layouts.app')

@section('content')
    <main>
        <section class="influencer general-section patterns large-section">
            <div class="container">
                <div class="flex-buttons">
                    <div class="heading">
                        <h1>
                            جميع المؤثرين
                        </h1>
                    </div>

                    <form action="{{route('creator.search')}}" method="get" class="form-contain" id="searchForm">
                        <div class="form-group">
                            <div class="form-icon">
                                <img
                                    src="{{asset('site/assets/images/forms/search.svg')}}"
                                    loading="lazy"
                                    class="icon"
                                    alt=""
                                />

                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="ابحث عن صانع المحتوى"
                                    name="name"
                                    id="searchInput"
                                />

                                <a
                                    href="#"
                                    type="button"
                                    class="icon-contain"
                                    data-toggle="modal"
                                    data-target="#filterModal"
                                >
                                    <img
                                        src="{{asset('site/assets/images/forms/setting.svg')}}"
                                        loading="lazy"
                                        alt=""
                                    />
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                @if($creators->isNotEmpty())
                    <div class="flex-contain-boxes">
                        @foreach($creators as $creator)
                            <div class="flex-box-data">
                                <div class="influencer-box">
                                    <a href="{{route('creator.profile',$creator->creator->id)}}" class="image-contain">
                                        <img
                                            src="{{ $creator->getUserAvatar()}}"
                                            loading="lazy"
                                            alt=""
                                        />
                                    </a>

                                    <div class="tag">
                                        <a href="{{  route('toggle.favorite',$creator->id)}}">
                                            <img src="{{ asset('site/assets/images/icons/tag.svg') }}"
                                                 class="tag-img"
                                                 loading="lazy" alt=""/>
                                        </a>
                                    </div>

                                    <h2>{{$creator->name}}</h2>

                                    <p>
                                        <span> ${{$creator->creator->price}} </span>

                                        للفيديو
                                    </p>

                                    <ul class="list">
                                        <li>
                                            تجميل
                                        </li>

                                        <li>
                                            منتجات
                                        </li>

                                        <li>
                                            مطاعم
                                        </li>

                                        <li>
                                            منتجات
                                        </li>

                                        <li>
                                            مطاعم
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endforeach

                        <div class="col-12">
                            {{$creators->links()}}
                        </div>
                    </div>
                @else
                    <div class="row empty">
                        <div class="col-lg-6 col-12 mx-auto">
                            <div class="empty-data">
                                <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt=""/>
                                <h2>لا يوجد بيانات لعرضها</h2>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <div
        class="modal fade"
        id="filterModal"
        tabindex="-1"
        aria-labelledby="filterModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">فلاتر البحث</h5>
                    <a
                        href="#"
                        class="close-popup"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </a>
                </div>

                <div class="modal-body">
                    <div class="contain">
                        <form class="form-contain" method="get" action="{{route('creator.search')}}">
                            <div class="form-group">
                                <div class="form-icon">
                                    <img
                                        src="{{  asset('site/assets/images/forms/search.svg') }}"
                                        loading="lazy"
                                        alt=""
                                        class="icon"
                                    />

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ابحث عن صانع المحتوى"
                                        name="name"
                                    />
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> السعر </label>

                                <div class="row">
                                    <div class="col-6 px-2">
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="من"
                                                name="priceMin"
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                    </div>

                                    <div class="col-6 px-2">
                                        <div class="form-icon">
                                            <input
                                                type="text"
                                                class="form-control px-2"
                                                placeholder="إلى"
                                                name="price_max"
                                            />

                                            <span class="data"> $ </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> التصنيف </label>

                                <div class="form-icon select-data">
                                    <select name="categories[]" class="form-control px-2" id="categorySelect" multiple>
                                        <option value="all" {{ request('categories') == 'all' ? 'selected' : '' }}>الكل
                                        </option>
                                        @foreach($categories as $category)
                                            <option
                                                value="{{ $category->id }}" {{ in_array($category->id, (array)request('categories', [])) ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for=""> الجنس </label>

                                <div class="form-icon select-data">
                                    <select name="gender[]" class="form-control px-2" id="" multiple>

                                        <option value="female">أنثى</option>
                                        <option value="male">ذكر</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for=""> السن </label>

                                        <div class="row">
                                            <div class="col-6 px-2">
                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="من"
                                                        name="ageFrom"
                                                    />
                                                </div>
                                            </div>

                                            <div class="col-6 px-2">
                                                <div class="form-icon">
                                                    <input
                                                        type="text"
                                                        class="form-control px-2"
                                                        placeholder="الي"
                                                        name="ageTo"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 px-2">
                                    <div class="form-group">
                                        <label for=""> الدولة </label>

                                        <div class="form-icon select-data">
                                            <select name="country_id" class="form-control px-2" id="country_id">
                                                <option selected disabled>إختر الدولة</option>
                                                @foreach($countries as $country)
                                                    <option value="{{$country->id}}">{{$country->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 px-2">
                                    <div class="form-group">
                                        <label for=""> المدينة </label>

                                        <div class="form-icon select-data">
                                            <select name="city_id" class="form-control px-2" id="city_id">
                                                <option selected disabled>إختر المدينة</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="custom-btn primary-btn w-100 mt-3">
                  <span>
                    عرض النتائج
                  </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        let timeout;
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');

        searchInput.addEventListener('input', function () {
            clearTimeout(timeout); // Clear the previous timeout
            timeout = setTimeout(() => {
                searchForm.submit(); // Submit the form after 500ms of inactivity
            }, 500); // Adjust the delay as needed
        });
    </script>
@endsection
