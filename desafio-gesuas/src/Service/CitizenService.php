<?php

namespace App\Service;

use App\Entity\Citizen;
use App\Repository\CitizenRepository;
use Doctrine\ORM\EntityManagerInterface;

class CitizenService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CitizenRepository $citizenRepository,
        private CpfValidatorService $cpfValidatorService
    ) {
    }

    public function create(Citizen $citizen): void
    {
        if (!$this->cpfValidatorService->isValid($citizen->getCpf())) {
            throw new \InvalidArgumentException('CPF inválido.');
        }

        $this->entityManager->persist($citizen);
        $this->entityManager->flush();
    }
}