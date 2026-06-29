<!DOCTYPE html>
<html>
<head>
    <title>Members</title>
</head>
<body>

<h2>Members</h2>

<a href="{{ route('members.create') }}">
    Create Member
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

@foreach($users as $user)

<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->role->name }}</td>
</tr>

@endforeach

</table>

</body>
</html>