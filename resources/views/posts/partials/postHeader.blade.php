<div class="p-4 flex items-center justify-between">
     <a href="{{route('UserProfile', $post->user_id)}}">
     <div class="flex items-center space-x-3">
       <img src="{{asset('storage/' . $post->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($post->user->name))}}" class="h-10 w-10 rounded-full object-cover">
       <div>
         <h4 class="font-bold text-gray-900 hover:underline cursor-pointer">
           {{ $post->user->name }}
         </h4>
         <p class="text-xs text-gray-500">
           {{ $post->created_at->diffForHumans() }}
         </p>
       </div>
     </div>
      </a>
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