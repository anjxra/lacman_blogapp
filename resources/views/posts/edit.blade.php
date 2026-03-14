<h1>Edit Post</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Title:</label><br>
    <input type="text" name="title" value="{{ old('title', $post->title) }}"><br><br>

    <label>Body:</label><br>
    <textarea name="body">{{ old('body', $post->body) }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="{{ route('posts.index') }}">Back</a>