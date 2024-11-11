@extends('layouts.app')
@section('content')
<main>
    <section class="general-section patterns large-section">
        <div class="container">
            <div class="empty-data">
                <h2>
                    {{$page?->title}}
                </h2>

                <p>
                    {!! $page?->description !!}
                </p>
            </div>
        </div>
    </section>
</main>

@endsection
