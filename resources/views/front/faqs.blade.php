@extends('layouts.app')

@section('content')
    <main>
        <section class="sub-header">
            <div class="container">
                <h1>الأسئلة الشائعة</h1>
            </div>
        </section>

        <section class="faq general-section">
            <div class="container">
                <div class="heading">
                    <h1>ابحث عن إجابات للأسئلة الشائعة حول مراكز بيانات Vidlx ومجتمعاتنا.</h1>
                </div>

                <div class="accordion" id="accordionExample">
                    @forelse($faqs as $faq)
                        <div class="card">
                            <div class="card-header" id="headingOne_{{$faq->id}}">
                                <button
                                    class="btn"
                                    type="button"
                                    data-toggle="collapse"
                                    data-target="#collapseOne_{{$faq->id}}"
                                    aria-expanded="false"
                                    aria-controls="collapseOne_{{$faq->id}}"
                                >
                                    {{$faq->question}}
                                </button>
                            </div>

                            <div
                                id="collapseOne_{{$faq->id}}"
                                class="collapse"
                                aria-labelledby="headingOne_{{$faq->id}}"
                                data-parent="#accordionExample"
                            >
                                <div class="card-body">
                                    <p>{{$faq->answer}}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <div class="empty-data">
                                <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt="No Data" />
                                <h2>لا يوجد بيانات لعرضها</h2>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
