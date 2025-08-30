<?php

declare(strict_types=1);

namespace App\Components\User;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Types\Integer;

class UserManager
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function save(User $user, bool $needToFlush = false): void
    {
        $this->entityManager->persist($user);

        if ($needToFlush) {
            $this->entityManager->flush();
        }
    }
}
