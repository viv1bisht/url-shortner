<!DOCTYPE html>
<html>
<head>
    <title>Create Company</title>
</head>
<body>

<h2>Create Company</h2>

<form action="{{ route('companies.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Company Name">

    <button type="submit">
        Save
    </button>

</form>

</body>
</html>