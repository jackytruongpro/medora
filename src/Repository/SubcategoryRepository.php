<?php

namespace App\Repository;

use App\Entity\Subcategory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Subcategory>
 */
class SubcategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subcategory::class);
    }

    // Exemples de méthodes personnalisées (optionnel)
    /**
     * Récupère les sous-catégories d'une catégorie donnée.
     * 
     * @param int $categoryId
     * @return Subcategory[]
     */
    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.category = :cat')
            ->setParameter('cat', $categoryId)
            ->orderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

