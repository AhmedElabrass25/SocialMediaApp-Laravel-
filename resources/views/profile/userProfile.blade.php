@extends("layouts.app")
@section('title','Profile of '.$user->name)
@section('content')
@if (session("success"))
<div class="bg-green-500 text-white p-4">{{session("success")}}</div>
@endif
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-10">
  <div class="col-span-12 lg:col-span-4">
    @include('profile.partials.profileInfoSide',['user'=>$user])
  </div>
  {{-- display all posts of this user --}}
  <div class="col-span-12 lg:col-span-8">
    <h1 class="text-2xl font-semibold text-blue-600 text-center mb-6">All Posts</h1>
    <div>
      @if(isset($posts) && count($posts)>0 )
      @foreach ($posts as $post)
      @include('posts.partials.post',['post'=>$post])
      @endforeach
      @else
      <p class="text-center text-gray-500">This user has not posted anything yet.</p>
      @endif
    </div>


</section>
@endsection