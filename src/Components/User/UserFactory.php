<?php

declare(strict_types=1);

namespace App\Components\User;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {

    }
    public function create(string $email, string $password, string $fullname, string $surname, int $age):User
    {
        $user = new User();

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setFullname($fullname);
        $user->setSurname($surname);
        $user->setAge($age);


        return $user;
    }
}
