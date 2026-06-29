<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>

<hr>

<h3>User Management</h3>

<a href="{{ route('members.index') }}">
    View Members
</a>

<br><br>

<a href="{{ route('members.create') }}">
    Invite Sales / Manager
</a>

<hr>

<h3>URL Management</h3>

<a href="{{ route('urls.index') }}">
    View URLs
</a>

<br><br>

<a href="{{ route('urls.create') }}">
    Create Short URL
</a>

<hr>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">
        Logout
    </button>
</form>

</body>
</html>