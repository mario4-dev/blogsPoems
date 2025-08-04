<x-layout :meta-title="$post->title" :meta-description="$post->content">
    <div class="max-w-2xl mx-auto mt-8 bg-white px-8 py-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Post Details</h1>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-blue-600 mb-2">Post Title:</h2>
            <p class="text-lg text-gray-800">{{ $post->title }}</p>
        </div>

        <div class="mb-8">
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $post->content }}</p>
        </div>

        <a href="/blog" class="inline-block px-5 py-2 bg-blue-500 text-white font-semibold rounded-lg shadow hover:bg-blue-600 transition-colors duration-200">
            ← Back to Blog
        </a>
    </div>
</x-layout>
