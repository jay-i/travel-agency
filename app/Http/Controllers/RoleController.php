<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\Permission;
use Auth;

class RoleController extends Controller
{
     public function getRoles()
    {
        $permissionRole =  PermissionRole::getPermission('Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $data['permissionAdd'] = PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        $data['permissionRoleEdit'] = PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        $data['permissionRoleDelete'] = PermissionRole::getPermission('Delete Role', Auth::user()->role_id);


        $data['getRole'] = Role::getRole();
        return view('panel.role.list', $data);
    }

    public function addRole()
    {
        $permissionRole =  PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $getPermission  = Permission::getRecord();
        $data['getPermission'] = $getPermission;
        return view('panel.role.add', $data);
    }

    public function createRole(Request $request)
    {
        $permissionRole =  PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ], [
            'name.unique' => 'This role already exists!',
        ]);
    
        $role = new Role;
        $role->name = $request->name;
        
        if ($role->save()) {

            PermissionRole::InsertUpdateRecord($request->permission_id, $role->id);

            return redirect('panel/role')->with('success', 'Role successfully created!');
        }
    
        return redirect('panel/role')->with('error', 'Oops, something went wrong, please, try again!');
    }
    

    public function editRole($id)
    {
        $permissionRole =  PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $data['getRole'] = Role::getSingle($id);
        $data['getPermission']  = Permission::getRecord();
        $data['getRolePermission'] = PermissionRole::getRolePermission($id);
        
        return view('panel.role.edit', $data);
    }

    public function updateRole(Request $request, $id)
    {
        $permissionRole =  PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $role = Role::getSingle($id);
        $role->name = $request->name;
        $role->save();

        if ($role->save()) {

            PermissionRole::InsertUpdateRecord($request->permission_id, $role->id);
            
            return redirect('panel/role')->with('success', 'Role successfully updated!');
        }

        return redirect('panel/role')->with('error', 'Oops, something went wrong, try again!');
    }

    public function deleteRole($id)
    {
        $permissionRole =  PermissionRole::getPermission('Delete Role', Auth::user()->role_id);
        if(empty($permissionRole))
        {
            abort(404);
        }

        $save = Role::getSingle($id);
        $save->delete();

        return redirect('panel/role')->with('success', 'Role successfully deleted!');
        
    }
}
