@extends('layouts.app')
@section('title','create post')
@section('content')
{{-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6" x-data="{ imagePreview: null }">
  <div class="flex space-x-3">
    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" class="h-10 w-10 rounded-full border border-gray-100" alt="Avatar">

    <form action="{{ route('posts.update',$post->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
      @csrf
      @method('PUT')
      <textarea name="body" rows="2" class="w-full border-none focus:ring-0 text-lg placeholder-gray-400 resize-none" placeholder="What's on your mind, {{ Auth::user()->name }}?">{{old("body",$post->body)}}</textarea>
      @error('body')
      <p class="text-red-500 text-sm mt-1">
        {{ $message }}
      </p>
      @enderror

      <template x-if="imagePreview">
        <div class="relative mt-4">
          <img :src="imagePreview" class="rounded-xl max-h-64 w-full object-cover border border-gray-200">

          <button type="button" @click="imagePreview = null; $refs.imageInput.value = ''" class="absolute top-2 right-2 bg-gray-800 bg-opacity-50 text-white rounded-full p-1 hover:bg-opacity-70 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </template>

      <input type="file" name="image" x-ref="imageInput" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }" id="image-upload" class="hidden" accept="image/*">

      <div class="flex items-center justify-between pt-3 border-t border-gray-50 mt-2">
        <div class="flex space-x-2">
          <label for="image-upload" class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </label>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-1.5 rounded-full font-bold text-sm transition">
          Update
        </button>
      </div>
    </form>
  </div>
</div> --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6" 
     x-data="{ imagePreview: '{{ $post->image ? asset('storage/' . $post->image) : null }}' }"> <div class="flex space-x-3">
    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" class="h-10 w-10 rounded-full border border-gray-100" alt="Avatar">

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
      @csrf
      @method('PUT')
      
      <textarea name="body" rows="3" class="w-full border-none focus:ring-0 text-lg placeholder-gray-400 resize-none" placeholder="Update your post...">{{ old('body', $post->body) }}</textarea>
      
      @error('body')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror

      <div x-show="imagePreview" class="relative mt-4">
          <img :src="imagePreview" class="rounded-xl max-h-80 w-full object-cover border border-gray-200 shadow-sm">

          <button type="button" 
                  @click="imagePreview = null; $refs.imageInput.value = ''" 
                  class="absolute top-2 right-2 bg-gray-900 bg-opacity-70 text-white rounded-full p-1.5 hover:bg-opacity-100 transition shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
      </div>
      @error('image')
      <p class="text-red-500 text-sm mt-1">
        {{ $message }}
      </p>
      @enderror

      <input type="file" name="image" x-ref="imageInput" 
             @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }" 
             id="image-upload" class="hidden" accept="image/*">

      <div class="flex items-center justify-between pt-3 border-t border-gray-50 mt-2">
        <div class="flex space-x-2">
          <label for="image-upload" class="flex items-center space-x-2 p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-sm font-medium">Change Photo</span>
          </label>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-full font-bold text-sm shadow-sm transition">
          Update Post
        </button>
      </div>
    </form>
  </div>
</div>
@endsection