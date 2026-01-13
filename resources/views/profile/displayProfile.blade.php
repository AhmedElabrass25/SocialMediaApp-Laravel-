@extends("layouts.app")
@section('title','profile')
@section('content')
@if (session("success"))
<div class="bg-green-500 text-white p-4">{{session("success")}}</div>
@endif
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-10">
  <div class="col-span-12 lg:col-span-4">
   @include('profile.partials.profileInfoSide',['user'=>$user])
    {{-- SIDEBAR --}}
    <div class="col-span-12 lg:col-span-4 sticky top-20 max-h-[800px] overflow-y-auto space-y-4">
      <div class="w-full">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
          <h3 class="font-bold text-gray-900 mb-4 text-lg">Who to follow</h3>
          <div class="space-y-5">
            {{-- Loop through suggested users --}}
            @foreach($suggestedUsers as $user)
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}" class="h-10 w-10 rounded-full border border-gray-100">
                <div class="flex flex-col">
                  <span class="text-sm font-bold text-gray-900 leading-none">
                    {{ $user->name }}</span>
                  <span class="text-xs text-gray-500 mt-1">@
                    {{ Str::slug($user->name) }}</span>
                </div>
              </div>
              @if(auth()->user()->following->contains($user->id))
              <form action="{{ route('unfollow', $user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 text-white px-4 py-2 rounded-full">Unfollow</button>
              </form>
              @else
              <form action="{{ route('follow', $user->id) }}" method="POST">
                @csrf
                <button class="bg-blue-500 text-white px-4 py-2 rounded-full">Follow</button>
              </form>
              @endif
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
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