<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Dashboard</title>
</head>
<body>

<h1>Super Admin Dashboard</h1>

<hr>

<a href="{{ route('companies.index') }}">
    Companies
</a>

<br><br>

<a href="{{ route('users.index') }}">
    Invite Admin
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