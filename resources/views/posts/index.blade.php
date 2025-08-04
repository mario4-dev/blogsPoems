<x-layout meta-title="Blog" meta-description="Blog Description">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-4">My Blog</h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Create New Post</a>
        <ul class="space-y-4">
            @foreach ($posts as $post)
                <li class="bg-white shadow-md rounded-lg p-4 flex items-baseline">
                    <h2 class="text-xl font-semibold mr-auto">
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800">{{ $post->title }}</a>
                    </h2>
                    <a href="{{ route('posts.edit', $post) }}" class="text-yellow-600 hover:text-yellow-800 mr-2">Edit</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 bg-transparent border-none cursor-pointer">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>
