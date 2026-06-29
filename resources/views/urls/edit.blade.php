<!DOCTYPE html>
<html>
<head>
    <title>Edit URL</title>
</head>
<body>

<h2>Edit URL</h2>

<form action="{{ route('urls.update', $url->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input
        type="text"
        name="original_url"
        value="{{ $url->original_url }}"
    >

    <br><br>

    <button type="submit">
        Update
    </button>
</form>

</body>
</html>