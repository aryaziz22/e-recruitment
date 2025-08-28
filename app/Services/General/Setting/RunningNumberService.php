<?php

namespace App\Services\General\Setting;

use App\Models\General\RunningNumber;
use Illuminate\Support\Facades\DB;

class RunningNumberService
{
    public function store(array $request): RunningNumber
    {
        DB::beginTransaction();
        try {
            $model = RunningNumber::create($request);

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request): RunningNumber
    {
        DB::beginTransaction();
        try {
            $model = (new RunningNumber())->findDataByID($request['id']);
            if (empty($model)) {
                abort(404, 'Running Number not found');
            }
            $model->update($request);

            DB::commit();
            return RunningNumber::find($request['id']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $model = (new RunningNumber())->findDataByID($id);

            if (empty($model)) {
                throw new \Exception('Running Number not found', 404);
            }

            $model->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['message' => $e->getMessage()], $e->getCode() == 404 ?: 500)->send();
            exit;
        }
    }
}
