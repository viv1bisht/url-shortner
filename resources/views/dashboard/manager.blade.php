<h1>Manager Dashboard</h1>

<a href="{{ route('urls.index') }}">View URLs</a>

<br><br>

<a href="{{ route('urls.create') }}">Create URL</a>

<br><br>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>