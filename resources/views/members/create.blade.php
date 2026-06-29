<!DOCTYPE html>
<html>
<head>
    <title>Create Member</title>
</head>
<body>

<h2>Create Member / Sales / Manager</h2>

<form action="{{ route('members.store') }}" method="POST">
    @csrf

    <label>Role</label><br>

    <select name="role_id">
        @foreach($roles as $role)
            <option value="{{ $role->id }}">
                {{ $role->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Name</label><br>
    <input type="text" name="name">

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email">

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password">

    <br><br>

    <button type="submit">
        Send Invitation
    </button>

</form>

</body>
</html>