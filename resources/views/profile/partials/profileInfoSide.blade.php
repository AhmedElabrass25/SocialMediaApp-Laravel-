 <div class="w-full bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100 mb-8 transition-all hover:shadow-2xl">
   <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

   <div class="px-3 pb-6">
     <div class="relative flex justify-between items-end -mt-12 mb-6">
       <div class="relative">
         <img src="{{ asset('storage/' . $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name)) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-2xl border-4 border-white shadow-md object-cover bg-white">
         <div class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
       </div>

       @auth
       @if(auth()->id() === $user->id)
       <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 bg-gray-50 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl border border-gray-200 transition-all font-medium text-sm">
         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
         </svg>
         <span>Edit Profile</span>
       </a>
       @endif
       @endauth
     </div>

     <div class="mb-6">
       <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
         {{ $user->name }}
       </h2>
       <p class="text-gray-500 text-sm flex items-center">
         <svg class="w-4 h-4 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
           <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
           <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
         </svg>
         {{ $user->email }}
       </p>
     </div>

     <div class="grid grid-cols-4 gap-4 border-y border-gray-50 py-5 my-6 text-center">
       <div class="group cursor-pointer">
         <span class="block text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
           {{ $user->posts()->count() }}</span>
         <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Posts</span>
       </div>
       <div class="group cursor-pointer">
         <span class="block text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
           {{ $user->likes()->count() }}</span>
         <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Likes</span>
       </div>
       <div class="group cursor-pointer">
         <span class="block text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
           {{ $user->followers()->count() }}</span>
         <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Followers</span>
       </div>
       <div class="group cursor-pointer">
         <span class="block text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
           {{ $user->following()->count() }}</span>
         <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Following</span>
       </div>
     </div>
     <div>
       <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-2">About Me</h3>
       <p class="text-gray-600 text-lg leading-relaxed italic bg-gray-50 p-3 rounded-xl border-l-4 border-indigo-400">
         "
         {{ $user->description ?? 'This explorer is still writing their story...' }}"
       </p>
     </div>
   </div>
 </div>