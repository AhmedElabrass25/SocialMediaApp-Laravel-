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