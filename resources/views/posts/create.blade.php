<h1>Create Post</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <label>Title:</label><br>
    <input type="text" name="title" value="{{ old('title') }}"><br><br>

    <label>Body:</label><br>
    <textarea name="body">{{ old('body') }}</textarea><br><br>

    <button type="submit">Save</button>
</form>

<br>
<a href="{{ route('posts.index') }}">Back</a>