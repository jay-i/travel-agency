<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
     public function getUsers()
    {
        $data['getUser'] = User::getUser();
        return view('panel.user.list', $data);
    }

    public function addUser()
    {
        $data['getRole'] = Role::getRole();
        return view('panel.user.add', $data);
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:users,email',
        ], [
            'email.unique' => 'This email already exists!',
        ]);

        $user = new User;
        $user->name = trim($request->name);
        $user->email = trim($request->email);
        $user->password =  Hash::make($request->password);
        $user->role_id = trim($request->role_id);
        $user->save();

        if ($user->save()) {
            return redirect('panel/user')->with('success', 'User successfully created!');
        }

        return redirect('panel/user')->with('error', 'Oops, something went wrong, try again!');
    }

    public function editUser($id)
    {
        $data['getSingle'] = User::getSingle($id);
        $data['getRole'] = Role::getRole();
        return view('panel.user.edit', $data);
    }

    public function updateUser(Request $request, $id)
    {

        $user = User::getSingle($id);
        $user->name = trim($request->name);
        $user->email = trim($request->email);
        if (!empty($request->password))
        {
            $user->password =  Hash::make($request->password);
        }
        $user->role_id = trim($request->role_id);
        $user->save();

        if ($user->save()) {
            return redirect('panel/user')->with('success', 'User successfully updated!');
        }

        return redirect('panel/user')->with('error', 'Oops, something went wrong, try again!');
    }

    public function deleteUser($id)
    {
        $user = User::getSingle($id);
        $user->delete();

        return redirect('panel/user')->with('success', 'User successfully deleted!');
    } 
}
