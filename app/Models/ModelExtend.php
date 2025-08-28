<?php

namespace App\Models;

use App\Models\General\Branch;
use App\Models\General\Company;
use App\Models\General\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class ModelExtend extends Model
{
    public static function getFirstDocument($modelClass, $conditions)
    {
        if (!class_exists($modelClass)) {
            throw new \Exception("Model class $modelClass does not exist.");
        }

        $model = new $modelClass;

        return $model::where($conditions)->first();
    }

    public function validate($data = null) {
        // make a new validator object
        if (is_object($this)) {
            $data = json_decode(json_encode($this), true);
        }
        $v = Validator::make($data, $this->rules);

        //custom unique
        if (isset($this->unique) && !empty($this->unique)) {
            $model = clone $this;
            foreach ($this->unique as $i => $unique) {
                $unique_val = Validator::make($data, [
                    $unique[0] => Rule::unique($this->table)->where(function ($query) use($unique, $model) {
                        unset($unique[0]);
                        foreach($unique as $u){
                            $query = $query->where($u, $model->{$u});
                       }
                        if($model->exists){
                            if(is_array($model->primaryKey)){
                                foreach($model->primaryKey as $pk){
                                    $query = $query->where($pk, '!=' , $model->{$pk});
                                }
                            } else {
                                $query = $query->where($model->primaryKey, '!=' , $model->{$model->primaryKey});
                            }
                        }
                        return $query;
                    })
                ]);
                $v->getMessageBag()->merge($unique_val->errors());
            }
        }

        // check for failure
        if ($v->getMessageBag()->isNotEmpty()) {
            // set errors and return false
            View::share('errors', $v->errors());
            return false;
        }

        // validation pass
        return true;
    }

    public function errors() {
        return $this->errors;
    }

    public function label($key) {
        return $this->label[$key] ?? $key;
    }

    public function getRules(){
        return $this->rules;
    }

    public function userCreated() {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function userUpdated() {
        return $this->hasOne(User::class, 'id', 'updated_by');
    }

    public function company(){
        return $this->hasOne(Company::class, 'id', 'g_company_id');
    }

    public function branch(){
        return $this->hasOne(Branch::class, 'id', 'g_branch_id');
    }

    public function scopeCompany($q) {
        return $q->where($this->table.'.g_company_id', auth()->user()->g_company_id);
    }

    public function scopeBranch($q){
        return $q->where($this->table.'.g_branch_id', auth()->user()->g_branch_id);
    }

    public function findDataByID($id){
        return $this->where($this->table.'.id', $id)->first();
    }

    public function findDataByCode($code){
        return $this->where($this->table.'.code', $code)->first();
    }

    public static function getByID($id) {
        return self::where(self::getModel()->getTable().'.id', $id)->select(self::getModel()->getTable().'.*');
    }
}
