<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-lg space-y-6">
    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
        Title
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $post->title) }}"
            class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition"
            placeholder="Post title..."
        >
        @error('title')
            <small class="block mt-1 text-red-600 font-medium">{{ $message }}</small>
        @enderror
    </label>

    <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
        Content
        <textarea
            name="content"
            id="content"
            rows="6"
            class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 transition"
            placeholder="Write your content here..."
        >{{ old('content', $post->content) }}</textarea>
        @error('content')
            <small class="block mt-1 text-red-600 font-medium">{{ $message }}</small>
        @enderror
    </label>
</div>
