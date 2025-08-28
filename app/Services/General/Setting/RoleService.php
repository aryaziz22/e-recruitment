<?php

namespace App\Services\General\Setting;

use App\Models\General\Role;
use Illuminate\Support\Facades\DB;

class RoleService
{
    public function store(array $request) : Role {
        DB::beginTransaction();
        try {
            $request['code'] = str_replace(' ', '', strtolower($request['name']));
            $role = Role::create($request);

            $role->givePermissionTo($request['permissions']);

            DB::commit();
            return $role;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request) : Role {
        DB::beginTransaction();
        try {
            $role = (new Role())->findDataByID($request['id']);
            if(empty($role)){
                abort(404, 'Role not found');
            }
            $request['code'] = str_replace(' ', '', strtolower($request['name']));
            $role->update($request);

            $role->syncPermissions($request['permissions']);

            DB::commit();
            return Role::find($request['id']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy($id) {
        DB::beginTransaction();
        try {
            $role = (new Role())->findDataByID($id);

            if(empty($role)){
                throw new \Exception('Role not found', 404);
            }

            $role->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['message' => $e->getMessage()], $e->getCode() == 404 ?: 500)->send();
            exit;
        }
    }
}
