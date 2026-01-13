@extends("layouts.app")
@section('title','post details')
@section('content')

<div class="flex flex-col items-center justify-center">
  @if(isset($post))
  <div class="w-full lg:w-[800px] px-10 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-5" x-data="{ showComments: false, menuOpen: false }">
    <div class="p-4 flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}" class="h-10 w-10 rounded-full object-cover">
        <div>
          <h4 class="font-bold text-gray-900 hover:underline cursor-pointer">
            {{ $post->user->name }}
          </h4>
          <p class="text-xs text-gray-500">
            {{ $post->created_at->diffForHumans() }}
          </p>
        </div>
      </div>

      @if(auth()->id() === $post->user_id)
      <div class="relative">
        <button @click="menuOpen = !menuOpen" @click.outside="menuOpen = false" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
          </svg>
        </button>

        <div x-show="menuOpen" class="absolute right-0 p-2 mt-2 w-30 flex items-center gap-3 bg-white border border-gray-100 rounded-lg shadow-xl z-50">
          <form action="{{ route('posts.destroy', $post) }}" method="POST" class="block" onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.');">
            @csrf
            @method('DELETE')

            <button type="submit" class="w-full text-center px-4 py-2 text-sm bg-red-600 text-white rounded-lg">
              Delete
            </button>
          </form>
          <a href="{{route('posts.edit',$post->id)}}" class="w-full block text-center px-4 py-2 text-sm bg-yellow-600 text-white rounded-lg">Update</a>
        </div>
      </div>
      @endif
    </div>
    <div class="px-4 pb-2 text-gray-800">
      {{ $post->body }}
    </div>
    @if($post->image)
    <div class="mt-2 border-y border-gray-50">
      <img src="{{ asset('storage/' . $post->image) }}" class="w-full max-h-[500px] object-cover">
    </div>
    @endif
    <div class="px-2 py-1 flex border-t border-gray-50">
      {{-- like --}}
      <div x-data="{ liked: {{ $post->isLikedByUser() ? 'true' : 'false' }}, count: {{ $post->likes->count() }} }">
        <form action="{{ route('posts.like', $post) }}" method="POST">
          @csrf
          <button type="submit" @click="liked = !liked; liked ? count++ : count--" class="flex items-center space-x-2 flex-1 justify-center py-2 hover:bg-gray-50 rounded-lg transition font-medium" :class="liked ? 'text-red-600' : 'text-gray-600'">

            <svg class="w-5 h-5" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>

            <span x-text="liked ? 'Liked' : 'Like'"></span>
            <span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full" x-text="count"></span>
          </button>
        </form>
      </div>
      {{-- Comment button --}}
      <button @click="showComments = !showComments" class="flex-1 py-2 hover:bg-gray-50 rounded-lg flex items-center justify-center space-x-2 text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <span>Comment</span>
      </button>
    </div>
    <div x-show="showComments" x-transition class="p-4 bg-gray-50 border-t border-gray-100">
      <div class="flex items-start space-x-3 mb-6">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" class="h-8 w-8 rounded-full">
        <form action="{{ route('comments.store') }}" method="POST" class="flex-1">
          @csrf
          <input type="hidden" name="post_id" value="{{ $post->id }}">

          <textarea name="body" rows="2" class="w-full border-gray-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Write a comment..." required>
          {{ old('body') }}</textarea>
          @error('body')
          <p class="text-red-500 text-xs mt-1">
            {{ $message }}
          </p>
          @enderror
          <div class="mt-2 flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded-full text-xs font-bold hover:bg-indigo-700 transition">
              Post Comment
            </button>
          </div>
        </form>
      </div>
      <div class="space-y-4 border-t border-gray-100 pt-4">
        {{-- Display comments --}}
        @forelse($post->comments as $comment)
        <div class="flex space-x-3">
          <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}" class="h-8 w-8 rounded-full">
          <div class="flex-1 bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-1">
              <h5 class="text-xs font-bold text-gray-900">
                {{ $comment->user->name }}
                <span class="text-[10px] text-gray-400 ml-2">
                  (
                  {{ $comment->created_at->diffForHumans() }} )</span>
              </h5>
              <div class="">
                @if(Auth::id()===$comment->user_id)
                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this comment? This action cannot be undone.');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="bg-red-500 text-white px-4 py-1.5 rounded-full text-xs hover:underline">Delete</button>
                </form>
                @endif
              </div>
            </div>
            <p class="text-sm text-gray-700 leading-snug">
              {{ $comment->body }}
            </p>
          </div>
        </div>
        @empty
        <p class="text-center text-xs text-gray-400">No comments yet. Be the first to join the conversation!</p>
        @endforelse
      </div>
    </div>
  </div>
  @else
  <div class="text-center text-gray-400">There is no available post..............!</div>
  @endif
</div>
@endsection