<?php

declare(strict_types=1);

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Components\User\UserFactory;
use App\Components\User\UserManager;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{
    public function __invoke(
        User $user,
        UserFactory $userFactory,
        UserManager $userManager,
        ValidatorInterface $validator
    ): User {
        $validator->validate($user);
        $user = $userFactory->create(
            $user->getEmail(),
            $user->getPassword(),
            $user->getFullname(),
            $user->getSurname(),
            $user->getAge(),
        );
        $userManager->save($user, true);

        return $user;
    }
}
