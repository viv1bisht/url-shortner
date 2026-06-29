<h2>Create Short URL</h2>

<form action="{{ route('urls.store') }}" method="POST">

    @csrf

    <input
        type="text"
        name="original_url"
        placeholder="Enter URL"
    >

    <br><br>

    <button type="submit">
        Generate
    </button>

</form>