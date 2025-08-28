<?php

namespace App\Http\Controllers\Utils;

use Illuminate\Http\Request;
use Exception;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class DataProviderUtil
{
    protected static $query;
    protected static $customAlias;

    public static function of($model, $customAlias = null)
    {
        static::$query = $model;
        static::$customAlias = $customAlias;

        return new self;
    }

    public function make(Request $request, $default = [])
    {
        $page = (intval($request->page) - 1) ?? 0;
        $pageSize = intval($request->size) ?? 10;

        //FILTERING
        $this->filtering($request);

        //GET ITEM COUNT
        $total = self::$query->count();

        //PAGING
        if ($pageSize > 0) {
            self::$query->limit($pageSize)->offset($page * $pageSize);
        }

        //SORTING
        $this->sorting($request, $default['sorting'] ?? []);

        return [
            'data' => self::$query->get(),
            'totalCount' => $total,
            'page' => $page,
            'pageCount' => ceil($total / ($pageSize == 0 ? 1 : $pageSize)),
        ];
    }

    public function filtering($request)
    {
        if (!$request->has('filter')) {
            return;
        }

        $filter = $request->filter;
        if ($filter) {
            foreach ($filter as $k => $f) {
                if (!isset($f['value'])) {
                    continue;
                }

                if (!isset($f['column']) || $f['column'] == null) {
                    continue;
                }

                //check if relation
                $relationColumn = $this->resolveRelationColumn($f['column']);

                if (!$relationColumn) {
                    $from = self::getQuery()->from;
                    if(self::$customAlias != null){
                        $from = self::$customAlias;
                    }

                    $column = $from . '.' . $f['column'];
                } else {
                    $column = $relationColumn;
                }

                if (!isset($f['operator']) || $f['operator'] == 'like' || $f['operator'] == 'not like') {
                    if (!isset($f['operator'])) {
                        $f['operator'] = 'like';
                    }
                    $f['value'] = '%' . $f['value'] . '%';
                    self::$query->where(DB::raw('LOWER(' . (!$column ? $f['column'] : $column) . ')'), $f['operator'], strtolower($f['value']));
                } else {
                    self::$query->where(!$column ? $f['column'] : $column, $f['operator'], $f['value']);
                }
            }
        }
    }

    public function sorting($request, $defaultSorting = [])
    {
        if (!$request->has('sort') || empty($request->sort[0]['column'])) {
            return;
        }

        if(isset($defaultSorting['prepend']) && !empty($defaultSorting['prepend'])){
            foreach ($defaultSorting['prepend'] as $s) {

                //check if relation
                $column = $this->resolveRelationColumn($s['column']);
                self::$query->orderBy(!$column ? $s['column'] : $column, $s['order']);
            }
        }

        $sort = $request->sort;
        if ($sort) {
            foreach ($sort as $k => $s) {

                //check if relation
                $column = $this->resolveRelationColumn($s['column']);
                self::$query->orderBy(!$column ? $s['column'] : $column, $s['order']);
            }
        }

        if(isset($defaultSorting['append']) && !empty($defaultSorting['append'])){
            foreach ($defaultSorting['append'] as $s) {

                //check if relation
                $column = $this->resolveRelationColumn($s['column']);
                self::$query->orderBy(!$column ? $s['column'] : $column, $s['order']);
            }
        }
    }

    protected function isNotEagerLoaded($relation)
    {
        return !$relation
            || !array_key_exists($relation, self::$query->getEagerLoads())
            || $relation === self::$query->getModel()->getTable();
    }

    public function resolveRelationColumn($column)
    {
        $parts = explode('.', $column);
        $columnName = array_pop($parts);
        $relation = implode('.', $parts);

        if ($this->isNotEagerLoaded($relation)) {
            return false;
        }

        return $this->joinEagerLoadedColumn($relation, $columnName);
    }

    public function joinEagerLoadedColumn($relation, $relationColumn)
    {
        $table = '';
        $lastQuery = self::$query;
        foreach (explode('.', $relation) as $rel) {
            $model = $lastQuery->getRelation($rel);
            // dump($model);
            switch (true) {
                case $model instanceof BelongsToMany:
                    $pivot = $model->getTable();
                    $pivotPK = $model->getExistenceCompareKey();
                    $pivotFK = $model->getQualifiedParentKeyName();
                    $this->performJoin($pivot, $pivotPK, $pivotFK);

                    $related = $model->getRelated();
                    $table = $related->getTable();
                    $tablePK = $model->getRelatedPivotKeyName();
                    $foreign = $pivot . '.' . $tablePK;
                    $other = $related->getQualifiedKeyName();

                    $lastQuery->addSelect($table . '.' . $relationColumn);
                    $this->performJoin($table, $foreign, $other);

                    break;

                case $model instanceof HasOneThrough:
                    $pivot = explode('.', $model->getQualifiedParentKeyName())[0]; // extract pivot table from key
                    $pivotPK = $pivot . '.' . $model->getFirstKeyName();
                    $pivotFK = $model->getQualifiedLocalKeyName();
                    $this->performJoin($pivot, $pivotPK, $pivotFK);

                    $related = $model->getRelated();
                    $table = $related->getTable();
                    $tablePK = $model->getSecondLocalKeyName();
                    $foreign = $pivot . '.' . $tablePK;
                    $other = $related->getQualifiedKeyName();

                    $lastQuery->addSelect($lastQuery->getModel()->getTable() . '.*');

                    break;

                case $model instanceof HasOneOrMany:
                    $table = $model->getRelated()->getTable();
                    $foreign = $model->getQualifiedForeignKeyName();
                    $other = $model->getQualifiedParentKeyName();
                    break;

                case $model instanceof BelongsTo:
                    $table = $model->getRelated()->getTable();
                    $foreign = $model->getQualifiedForeignKeyName();
                    $other = $model->getQualifiedOwnerKeyName();
                    break;

                default:
                    throw new Exception('Relation ' . get_class($model) . ' is not yet supported.');
            }
            $this->performJoin($table, $foreign, $other);
            $lastQuery = $model->getQuery();
        }
        // die;
        return $table . '.' . $relationColumn;
    }

    protected function performJoin($table, $foreign, $other, $type = 'left'): void
    {
        $joins = [];
        foreach ((array) self::getQuery()->joins as $key => $join) {
            $joins[] = $join->table;
        }

        if (!in_array($table, $joins)) {
            self::getQuery()->join($table, $foreign, '=', $other, $type);
        }
    }

    protected static function getQuery()
    {
        return match (true) {
            self::$query instanceof EloquentBuilder => self::$query->getQuery(),
            self::$query instanceof Builder => self::$query,
        };
    }

}
