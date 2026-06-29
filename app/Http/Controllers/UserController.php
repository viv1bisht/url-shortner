<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['company', 'role'])->get();

        return view('users.index', compact('users'));
    }

public function create()
{
    if (auth()->user()->role->name != 'SuperAdmin') {
        abort(403, 'Only SuperAdmin can invite Admin.');
    }

    $companies = Company::all();

    $roles = Role::where('name', 'Admin')->get();

    return view('users.create', compact('companies', 'roles'));
}

    public function store(Request $request)
    {

    if (auth()->user()->role->name != 'SuperAdmin') {
        abort(403, 'Only SuperAdmin can invite Admin.');
    }
        $request->validate([
            'company_id' => 'required',
            'role_id' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'company_id' => $request->company_id,
            'role_id' => $request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')
    ->with('success','Admin invitation sent successfully.');
    }

public function createMember()
{
    if (auth()->user()->role->name != 'Admin') {
        abort(403, 'Only Admin can invite users.');
    }

    $roles = Role::whereIn('name', [
        'Member',
        'Sales',
        'Manager'
    ])->get();

    return view('members.create', compact('roles'));
}

public function storeMember(Request $request)
{
    if (auth()->user()->role->name != 'Admin') {
    abort(403, 'Only Admin can invite users.');
}
    $request->validate([

        'role_id'=>'required',

        'name'=>'required',

        'email'=>'required|email|unique:users,email',

        'password'=>'required|min:6'

    ]);

    User::create([

        'company_id'=>auth()->user()->company_id,

        'role_id'=>$request->role_id,

        'name'=>$request->name,

        'email'=>$request->email,

        'password'=>Hash::make($request->password)

    ]);

    return redirect()->route('members.index')
    ->with('success','Invitation sent successfully.');
}

public function members()
{
    $users = User::where('company_id',auth()->user()->company_id)

                 ->whereIn('role_id',[3,4,5])

                 ->get();

    return view('members.index',compact('users'));
}
}