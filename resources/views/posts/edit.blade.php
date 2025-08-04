<x-layout :meta-title="$post->title" :meta-description="$post->content">
<h1>Edit Form</h1>

<form method="POST" action="{{route('posts.update', $post)}}">
    @csrf @method('PATCH')
    @include('posts.form-fields')
    <button type="submit">
        Create Post
    </button>
</form>

<a href="/blog">Back</a>

</x-layout>

