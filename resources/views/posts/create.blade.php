@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="mb-6">
        <h1 class="text-2xl font-bold" style="color: #E8EAED;">Create Post</h1>
        <p class="mt-1 text-sm" style="color: #9BA1A6;">Share your perspective, prediction, or verified fact</p>
    </div>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="card p-6" style="border: 1px solid #1E2329;">
        @csrf

        <!-- Post Type -->
        <div class="mb-6">
            <label class="block text-sm font-medium mb-3" style="color: #E8EAED;">Post Type</label>
            <div class="grid grid-cols-3 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="opinion" checked class="peer sr-only">
                    <div class="p-4 rounded-lg border-2 transition-all peer-checked:border-blue-500" style="border-color: #1E2329; background-color: #0A0E14;">
                        <div class="text-center">
                            <span class="text-2xl mb-2 block">💭</span>
                            <span class="text-sm font-medium" style="color: #E8EAED;">Opinion</span>
                            <p class="text-xs mt-1" style="color: #9BA1A6;">Your take on something</p>
                        </div>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="type" value="prediction" class="peer sr-only">
                    <div class="p-4 rounded-lg border-2 transition-all peer-checked:border-blue-500" style="border-color: #1E2329; background-color: #0A0E14;">
                        <div class="text-center">
                            <span class="text-2xl mb-2 block">🔮</span>
                            <span class="text-sm font-medium" style="color: #E8EAED;">Prediction</span>
                            <p class="text-xs mt-1" style="color: #9BA1A6;">What you think will happen</p>
                        </div>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="type" value="fact" class="peer sr-only">
                    <div class="p-4 rounded-lg border-2 transition-all peer-checked:border-blue-500" style="border-color: #1E2329; background-color: #0A0E14;">
                        <div class="text-center">
                            <span class="text-2xl mb-2 block">✓</span>
                            <span class="text-sm font-medium" style="color: #E8EAED;">Fact</span>
                            <p class="text-xs mt-1" style="color: #9BA1A6;">Verifiable claim</p>
                        </div>
                    </div>
                </label>
            </div>
            @error('type')
                <p class="mt-2 text-sm" style="color: #EF4444;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div class="mb-6">
            <label for="content" class="block text-sm font-medium mb-2" style="color: #E8EAED;">
                What's your claim?
            </label>
            <textarea 
                id="content" 
                name="content" 
                rows="6" 
                class="w-full px-4 py-3 rounded-lg border focus:border-blue-500 focus:outline-none transition-colors text-lg"
                style="background-color: #0A0E14; border-color: #1E2329; color: #E8EAED;"
                placeholder="State your position clearly and concisely..."
                required
            >{{ old('content') }}</textarea>
            <div class="flex items-center justify-between mt-2">
                <p class="text-xs" style="color: #9BA1A6;">
                    Be clear and specific. This can be upgraded to a verified claim later.
                </p>
                <span id="charCount" class="text-xs" style="color: #9BA1A6;">0 / 5000</span>
            </div>
            @error('content')
                <p class="mt-2 text-sm" style="color: #EF4444;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Optional Media -->
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2" style="color: #E8EAED;">
                Media (Optional)
            </label>
            <div class="flex items-center justify-center w-full">
                <label for="media" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer transition-all hover:border-blue-500" style="border-color: #1E2329; background-color: #0A0E14;">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <span class="text-2xl mb-2">📎</span>
                        <p class="mb-2 text-sm" style="color: #9BA1A6;">
                            <span class="font-semibold">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-xs" style="color: #9BA1A6;">Image or Video (MAX. 20MB)</p>
                    </div>
                    <input id="media" name="media" type="file" class="hidden" accept="image/*,video/*">
                </label>
            </div>
            <div id="mediaPreview" class="mt-4 hidden">
                <p class="text-sm mb-2" style="color: #E8EAED;">Selected file:</p>
                <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: #0A0E14; border: 1px solid #1E2329;">
                    <span id="fileName" class="text-sm" style="color: #9BA1A6;"></span>
                    <button type="button" id="removeMedia" class="text-sm hover:underline" style="color: #EF4444;">Remove</button>
                </div>
            </div>
            @error('media')
                <p class="mt-2 text-sm" style="color: #EF4444;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-6" style="border-top: 1px solid #1E2329;">
            <a href="{{ route('posts.index') }}" class="text-sm font-medium hover:underline" style="color: #9BA1A6;">
                Cancel
            </a>
            <button type="submit" class="btn-primary">
                Post
            </button>
        </div>
    </form>

</div>

<script>
// Character counter
const textarea = document.getElementById('content');
const charCount = document.getElementById('charCount');

textarea.addEventListener('input', function() {
    const count = this.value.length;
    charCount.textContent = `${count} / 5000`;
    
    if (count > 5000) {
        charCount.style.color = '#EF4444';
    } else {
        charCount.style.color = '#9BA1A6';
    }
});

// Media preview
const mediaInput = document.getElementById('media');
const mediaPreview = document.getElementById('mediaPreview');
const fileName = document.getElementById('fileName');
const removeMedia = document.getElementById('removeMedia');

mediaInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
        fileName.textContent = this.files[0].name;
        mediaPreview.classList.remove('hidden');
    }
});

removeMedia.addEventListener('click', function() {
    mediaInput.value = '';
    mediaPreview.classList.add('hidden');
});
</script>
@endsection
