<h2>Short URLs</h2>

<a href="{{ route('urls.create') }}">
Create New
</a>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>

<th>Original URL</th>

<th>Short URL</th>

<th>Clicks</th>
<th>Action</th>
</tr>

@foreach($urls as $url)

<tr>

<td>{{ $url->id }}</td>

<td>{{ $url->original_url }}</td>

<td>

<a href="{{ url('/s/'.$url->short_code) }}">

{{ url('/s/'.$url->short_code) }}

</a>

</td>

<td>

{{ $url->clicks }}

</td>
<td>

    <a href="{{ route('urls.edit', $url->id) }}">
        Edit
    </a>

    <form action="{{ route('urls.destroy', $url->id) }}"
          method="POST"
          style="display:inline">

        @csrf
        @method('DELETE')

        <button type="submit">
            Delete
        </button>

    </form>

</td>
</tr>

@endforeach

</table>