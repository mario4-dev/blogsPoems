<x-layout meta-title="Create a New Post" meta-description="Form a new post on our blog">


<h1>Create New Post</h1>
<form method="POST" action="{{route('posts.store')}}">
    @csrf
    @include('posts.form-fields')

    <button type="submit">
        Create Post
    </button>
</form>

<a href="{{route('posts.index')}}">Back</a>

</x-layout>

