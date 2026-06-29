<h1>Member Dashboard</h1>

<p>Welcome, {{ auth()->user()->name }}</p>

<br>

<a href="{{ route('urls.index') }}">
    My Short URLs
</a>

<br><br>

<a href="{{ route('urls.create') }}">
    Create Short URL
</a>

<br><br>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">
        Logout
    </button>
</form>