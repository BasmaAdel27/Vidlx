@extends('layouts.admin')
@section('content')
    <div class=" p-3">
        <x-bread-crumb :breads="[
            ['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
            ['url' => route('admin.creators.index') , 'title' => 'صناع المحتوى' , 'isactive' => false],
            ['url' => '#' , 'title' =>  $creator->name, 'isactive' => true],
        ]">
        </x-bread-crumb>
    </div>
    <div class="col-12 py-5 rounded-2" style="text-align: center;background: var(--background-1);margin-top: -5px;">
        <div class="col-12" style="display:flex;justify-content: center;">
            <img src="{{$creator->getUserAvatar()}}" style="width:130px;height: 130px;border-radius: 50%;">
        </div>
        <div class="col-12 p-2 text-center" style="overflow:auto;">
            @foreach($creator->getmedia('videos') as $video)
                <video class="card-img-top" controls
                       style="width: 200px;height: 200px">
                    <source src="{{ asset($video->getUrl()) }}"
                            type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            @endforeach
        </div>
    </div>
@endsection
@section('scripts')
@endsection
