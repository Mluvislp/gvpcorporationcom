<?php

namespace App\Repositories;

use App\Models\VisaCorp\TypeUser;

class TypeUserRepository
{
    public static function findByID($id)
    {
        return TypeUser::where('typeuser_id', $id)->first();
    }
}
