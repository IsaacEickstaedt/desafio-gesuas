<?php

namespace App\Repository;

use App\Entity\Citizen;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CitizenRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Citizen::class);
    }

    public function searchByNameOrCpf(string $term): array
    {
        $cpf = preg_replace('/\D/', '', $term);

        return $this->createQueryBuilder('c')
            ->where('c.name LIKE :term')
            ->orWhere('c.cpf = :cpf')
            ->setParameter('term', '%' . $term . '%')
            ->setParameter('cpf', $cpf)
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}