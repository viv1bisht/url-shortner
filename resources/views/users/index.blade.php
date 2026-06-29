<h2>Users</h2>

<a href="{{ route('users.create') }}">Create Admin</a>

<table border="1" cellpadding="10">

<tr>

<th>Name</th>

<th>Email</th>

<th>Company</th>

<th>Role</th>

</tr>

@foreach($users as $user)

<tr>

<td>{{ $user->name }}</td>

<td>{{ $user->email }}</td>

<td>{{ $user->company?->name }}</td>

<td>{{ $user->role?->name }}</td>

</tr>

@endforeach

</table>