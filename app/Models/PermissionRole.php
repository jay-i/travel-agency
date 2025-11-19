<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Model
{
   protected $guarded = ['id'];

    static public function InsertUpdateRecord($permission_ids, $role_id)
    {
        PermissionRole::where('role_id', '=', $role_id)->delete();

        foreach($permission_ids as $permission_id)
        {
            $permRole = new PermissionRole;
            $permRole->permission_id = $permission_id;
            $permRole->role_id = $role_id;
            $permRole->save();
        }
    }
    
    static public function getRolePermission($role_id)
    {
        return PermissionRole::where('role_id', '=', $role_id)->get();
    }

    static public function getPermission($slug, $role_id)
    {
        return PermissionRole::select('permission_roles.id')
                ->join('permissions', 'permissions.id', '=', 'permission_roles.permission_id')
                ->where('permission_roles.role_id', '=', $role_id)
                ->where('permissions.slug', '=', $slug)
                ->count();
    }
}
