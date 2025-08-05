<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    //    /**
    //     * @return Article[] Returns an array of Article objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Article
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findByTextSearch(string $value, bool $public = true, int $user = 0): array
    {
        $qb = $this->createQueryBuilder('a');

        $qb->where(
            $qb->expr()->orX(
                'a.titre LIKE :val',
                'a.chapeau LIKE :val'
            )
        )
        ->andWhere('a.publication = :pub')
        ->setParameter('val', '%' . $value . '%')
        ->setParameter('pub', $public);

        if($user != 0){
            $qb->andWhere('a.utilisateur = :user')
            ->setParameter('user', $user);
        }

        $qb->orderBy('a.date_modification', 'DESC');

        return $qb->getQuery()->getResult();
    }

        public function findByCategorie(bool $public = true, $cat=0, $user=0): ?Article
        {
            $qb = $this->createQueryBuilder('a');

            $qb->where ('a.publication = :pub')
            ->setParameter('pub', $public);

            if($user != 0){
                $qb->andWhere('a.utilisateur = :user')
                ->setParameter('user', $user);
            }

            if($cat != 0){
                $qb->andWhere('a.categorie = :cat')
                ->setParameter('cat', $cat);
            }
            $qb->orderBy('a.date_modification', 'DESC');

            return $qb->getQuery()->getResult();
        }


    public function countByAttribut($attribut): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.$attribut)')
            ->getQuery()->getResult();
    }


}
