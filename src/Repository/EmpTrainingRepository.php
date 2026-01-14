<?php

namespace App\Repository;

use App\Entity\EmpTraining;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmpTraining>
 *
 * @method EmpTraining|null find($id, $lockMode = null, $lockVersion = null)
 * @method EmpTraining|null findOneBy(array $criteria, array $orderBy = null)
 * @method EmpTraining[]    findAll()
 * @method EmpTraining[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EmpTrainingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmpTraining::class);
    }

//    /**
//     * @return EmpTraining[] Returns an array of EmpTraining objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?EmpTraining
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
