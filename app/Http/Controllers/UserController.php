<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::orderBy('id', 'DESC')->get();
        return view('users.index', compact('users'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('users.create', compact('roles'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        $user = User::create([
            "name" => $request->name,
            "password" => Hash::make($request->password),
            "email" => $request->email,
            "status" => "مفعل",
            "roles_name" => $request->roles_name

        ]);

        $roles = Role::whereIn("name", $request->roles_name)
            ->where("guard_name", "web")->get();

        foreach ($roles as $role) {
            DB::table('model_has_roles')->insert([
                'role_id' => $role->id,
                'model_type' => \App\Models\User::class,
                'model_id' => $user->id,
            ]);
        }

        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::findorFail($id);
        return view('users.show', compact('user'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        return view('users.edit', compact('user', 'roles'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {

    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }

    public function uptodate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'same:confirm-password',
            'roles_name' => 'required'
        ]);
        $user = User::findOrFail($id)->update([
            "name" => $request->name,
            "email" => $request->email,
            "roles_name" => $request->roles_name,
        ]);


        if (!empty($request->password)) {
            $user["password"] = Hash::make($request->password);
        }

        $user = User::find($id);
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        $roles = Role::whereIn('name', $request->roles_name)
            ->where('guard_name', 'web')
            ->get();
        foreach ($roles as $role) {
            DB::table('model_has_roles')->insert([
                'role_id' => $role->id,
                'model_type' => \App\Models\User::class,
                'model_id' => $user->id,
            ]);
        }
        return redirect()->route('users.index')
            ->with('success', 'User updated successfully');
    }
}
