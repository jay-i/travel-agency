<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Permission extends Model
{
     protected $guarded = ['id'];

    
    static public function getSingle($id)
    {
        return Role::find($id);
    }

    // static public function getRecord()
    // {
    //     $getPermission = Permission::groupBy('groupby')->get();
    //     return $getPermission;
    // }

    static public function getRecord()
    {
        $getPermission = Permission::select('groupby', DB::raw('MIN(id) as id'), DB::raw('MIN(name) as name'))
                                    ->groupBy('groupby')
                                    ->get();
        $result = array();
        foreach ($getPermission as $value) 
        {
            $getPermissionGroup = Permission::getPermissionGroup($value->groupby);
            $data = array();
            $data['id'] = $value->id;
            $data['name'] = $value->name;
            $group = array();
            foreach($getPermissionGroup as $valueG)
            {
                $dataG = array();
                $dataG['id'] = $valueG->id;
                $dataG['name'] = $valueG->name;
                $group[] = $dataG;
            }
            $data['group'] = $group;
            $result[] = $data;
        }

        return $result;
    }

    static public function getPermissionGroup($groupby)
    {
        return Permission::where('groupby', '=', $groupby)->get();
    }
}
