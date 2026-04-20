<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductGroupApplicant;

class ProductGroupApplicantRepository
{
    public static function getAll()
    {
        return ProductGroupApplicant::get();
    }

}
