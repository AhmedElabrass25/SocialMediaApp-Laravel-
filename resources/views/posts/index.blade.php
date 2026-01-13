@extends("layouts.app")
@section('title','posts')
@section('content')
@if (session("success"))
<div class="bg-green-500 text-white p-4">{{session("success")}}</div>
@endif
<div class="flex gap-10 justify-center mt-10">
  {{-- Main  (Posts) --}}
  <div class="w-full md:w-[800px] py-10 flex flex-col items-center justify-center">
@include('posts.partials.createPost')
    @if(isset($posts) && count($posts)>0)
    @foreach ($posts as $post)
    @include('posts.partials.post',['post'=>$post])
    @endforeach
    @else
    <div class="text-center text-gray-400">There is no available posts..............!</div>
    @endif
  </div>
</div>

@endsection