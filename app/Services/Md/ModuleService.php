<?php

namespace App\Services\General\Md;

use App\Models\General\Module;
use App\Models\General\ModuleLine;
use Illuminate\Support\Facades\DB;

class ModuleService
{
    public function store(array $request) {
        DB::beginTransaction();
        try {
            $model = Module::create($request);

            if(isset($request['moduleLine'])){
                $model->line()->createMany($request['moduleLine']);
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request) {
        DB::beginTransaction();
        try {
            $module = (new Module())->findDataByID($request['id']);
            if (empty($module)) {
                abort(404, 'Module not found');
            }
            $module->update($request);

            if(isset($request['deleteLine'])){
                ModuleLine::whereIn('id', $request['deleteLine'])->delete();
            }

            if(isset($request['moduleLine'])){
                if(count($module->line) == 0){
                    $module->line()->createMany($request['moduleLine']);
                } else {
                    foreach ($request['moduleLine'] as $key => $value) {
                        $line = (new ModuleLine())->findDataByID($value['id']);
                        if(!empty($line)){
                            $line->update($value);
                        } else {
                            $value['g_module_id'] = $module->id;
                            $line = ModuleLine::create($value);
                        }
                    }
                }
            }

            DB::commit();
            return Module::find($request['id']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy($id) {
        DB::beginTransaction();
        try {
            $module = (new Module())->findDataByID($id);

            if (empty($module)) {
                throw new \Exception('Module not found', 404);
            }

            $module->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['message' => $e->getMessage()], $e->getCode() == 404 ?: 500)->send();
            exit;
        }
    }
}
