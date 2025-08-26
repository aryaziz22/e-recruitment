<?php

namespace App\Services\General\Setting;

use App\Models\General\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function store(array $request) : User {
        DB::beginTransaction();
        try {
            $user = User::create($request);

            $user->syncRoles($request['g_role_id']);

            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request) : User {
        DB::beginTransaction();
        try {
            $user = (new User())->findUserByID($request['id']);
            if(empty($user)){
                abort(404, 'User not found');
            }
            $user->update($request);

            $user->syncRoles($request['g_role_id']);

            DB::commit();
            return User::find($request['id']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy($id) {
        DB::beginTransaction();
        try {
            $user = (new User())->findUserByID($id);

            if(empty($user)){
                throw new \Exception('User not found', 404);
            }

            $user->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['message' => $e->getMessage()], $e->getCode() == 404 ?: 500)->send();
            exit;
        }
    }
}
