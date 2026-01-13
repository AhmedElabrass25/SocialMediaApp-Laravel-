@extends("layouts.app")
@section('title','saved posts')
@section('content')
@if (session("success"))
<div class="bg-green-500 text-white p-4">{{session("success")}}</div>
@endif
<div class="w-full md:w-[800px] mx-auto py-10 flex flex-col items-center justify-center">

  @if(isset($posts) && count($posts)>0)
  @foreach ($posts as $post)
  @include('posts.partials.post',['post'=>$post])
  @endforeach
  @else
  <div class="text-center text-gray-400 py-5">There is no available saved posts..............!</div>
  @endif
</div>
@endsection