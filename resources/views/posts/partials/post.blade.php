 <div class="w-full px-3 lg:px-10 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-5" x-data="{ showComments: false, menuOpen: false }">
   @include('posts.partials.postHeader',['post'=>$post])
   <div class="px-4 pb-2 text-gray-800">
     {{ $post->body }}
   </div>
   @if($post->image)
   <div class="mt-2 border-y border-gray-50">
     <img src="{{ asset('storage/' . $post->image) }}" class="w-full max-h-[500px] object-cover">
   </div>
   @endif
   <div class="px-2 py-1 flex items-baseline border-t border-gray-50">
     {{-- ======Add Like========== --}}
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
     {{-- ======Add Comment========== --}}
     <button @click="showComments = !showComments" class="flex-1 py-2 hover:bg-gray-50 rounded-lg flex items-center justify-center space-x-2 text-gray-600">
       <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
         <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
       </svg>
       <span>Comment</span>
     </button>
     {{-- Add Save Post Icon --}}
      <div x-data="{ saved: {{ auth()->user() && auth()->user()->savedPosts->contains($post->id) ? 'true' : 'false' }} }">
        <form :action="saved ? '{{ route('posts.save', $post->id) }}' : '{{ route('posts.save', $post->id) }}'" method="POST">
          @csrf
          <button type="submit" @click="saved = !saved" class="flex items-center space-x-2 flex-1 justify-center py-2 hover:bg-gray-50 rounded-lg transition font-medium" :class="saved ? 'text-green-600' : 'text-gray-600'">
            <svg class="w-5 h-5" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
            <span x-text="saved ? 'Saved' : 'Save'"></span>
          </button>
        </form>
      </div>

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
       {{--=================
        == Display comments
        =================== --}}
       @forelse($post->comments->take(3) as $comment)
       @include('posts.partials.comment',['comment'=>$comment])
       @empty
       <p class="text-center text-xs text-gray-400">No comments yet. Be the first to join the conversation!</p>
       @endforelse
       {{-- =====================
        View all comments 
        =======================--}}
       @if ($post->comments->count() > 3)
       <a href="{{ route('posts.show', $post->id) }}" class="block text-center text-xs text-indigo-600 hover:underline mt-2">
         View all
         {{ $post->comments->count() }} comments
       </a>
       @endif
     </div>
   </div>
 </div>