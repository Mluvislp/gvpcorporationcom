<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository         = $userRepository;
    }

    public function findUserByEmail($site_id, $email)
    {
        $user = $this->userRepository->findUserByEmail($site_id, $email);

        if ($user) return $user;

        return false;
    }

    public function findUserById($id)
    {
        $user = $this->userRepository->findUserById($id);

        if ($user) return $user;

        return false;
    }
}
