<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\TypeRepository;

class TypeService
{
    private $typeRepository;

    public function __construct(TypeRepository $typeRepository)
    {
        $this->typeRepository = $typeRepository;
    }

    public function getByParentType($type, $orderColumn = 'type_order', $prefixOrder = 'ASC', $limit = null){
        return $this->typeRepository->getByParentType($type, $orderColumn, $prefixOrder, $limit);
    }

    public function getByParentTypeAllActive($type, $orderColumn = 'type_order', $prefixOrder = 'ASC', $limit = null){
        return $this->typeRepository->getByParentTypeAllActive($type, $orderColumn, $prefixOrder, $limit);
    }

    public function getByIDAndParentTypeID($id, $parent_id){
        return $this->typeRepository->getByIDAndParentTypeID($id, $parent_id);
    }

    public function getByKeywordAndParentTypeID($keyword, $parent_id){
        return $this->typeRepository->getByKeywordAndParentTypeID($keyword, $parent_id);
    }
}
