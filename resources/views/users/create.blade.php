<h2>Invite Admin</h2>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <label>Company</label><br>

    <select name="company_id">

        @foreach($companies as $company)

        <option value="{{ $company->id }}">
            {{ $company->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Role</label><br>

    <select name="role_id">

        @foreach($roles as $role)

        <option value="{{ $role->id }}">
            {{ $role->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <input type="text" name="name" placeholder="Name">

    <br><br>

    <input type="email" name="email" placeholder="Email">

    <br><br>

    <input type="password" name="password" placeholder="Password">

    <br><br>

    <button type="submit">
        Save
    </button>

</form>