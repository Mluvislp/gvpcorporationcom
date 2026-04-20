<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpType;

class TypeRepository
{
    public function getByParentType($type_parent, $orderColumn, $prefixOrder, $limit)
    {
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpType::query()->where('type_parent_id', '=', $type_parent)->where('type_active', '=', 'Y')->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }

    public function getByParentTypeAllActive($type_parent, $orderColumn, $prefixOrder, $limit)
    {
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpType::query()->where('type_parent_id', '=', $type_parent)->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }

    public function getByIDAndParentTypeID($id, $parent_id){
        return GvpType::query()->where('type_parent_id', '=', $parent_id)->where('type_id', '=', $id)->first();
    }

    public function getByKeywordAndParentTypeID($keyword, $parent_id){
        return GvpType::query()->where('type_parent_id', '=', $parent_id)->where('type_keyword', '=', $keyword)->first();
    }
}
