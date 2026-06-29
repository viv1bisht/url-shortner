<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<a class="navbar-brand" href="/dashboard">

URL Shortener

</a>

<form method="POST" action="{{ route('logout') }}">
@csrf

<button class="btn btn-danger">

Logout

</button>

</form>

</div>

</nav>

<div class="container mt-4">

@yield('content')

</div>

</body>
</html>