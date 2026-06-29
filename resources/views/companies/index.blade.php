<!DOCTYPE html>
<html>
<head>
    <title>Company List</title>
</head>
<body>

<h2>Companies</h2>

<a href="{{ route('companies.create') }}">
    Add Company
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>

<th>Name</th>

</tr>

@foreach($companies as $company)

<tr>

<td>{{ $company->id }}</td>

<td>{{ $company->name }}</td>

</tr>

@endforeach

</table>

</body>
</html>