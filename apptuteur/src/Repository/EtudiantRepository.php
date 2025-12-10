<?php

namespace App\Repository;

use App\Entity\Etudiant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Etudiant>
 */
class EtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiant::class);
    }

    // Exemple de méthode personnalisée pour récupérer les étudiants par nom
    // /**
    //  * @return Etudiant[] Returns an array of Etudiant objects
    //  */
    // public function findByNom($nom): array
    // {
    //     return $this->createQueryBuilder('e')
    //         ->andWhere('e.nom = :nom')
    //         ->setParameter('nom', $nom)
    //         ->orderBy('e.id', 'ASC')
    //         ->getQuery()
    //         ->getResult()
    //     ;
    // }

    // Exemple pour récupérer un étudiant par email
    // public function findOneByEmail($email): ?Etudiant
    // {
    //     return $this->createQueryBuilder('e')
    //         ->andWhere('e.email = :email')
    //         ->setParameter('email', $email)
    //         ->getQuery()
    //         ->getOneOrNullResult()
    //     ;
    // }


public function findByEtudiantWithFilterAndSort(int $etudiantId, ?string $statut = null, string $order = 'ASC'): array
    {
        $qb = $this->createQueryBuilder('v')
            ->andWhere('v.etudiant = :etudiantId')
            ->setParameter('etudiantId', $etudiantId)
            ->orderBy('v.date', $order);

        if ($statut && in_array($statut, ['prévue', 'réalisée', 'annulée'])) {
            $qb->andWhere('v.statut = :statut')
               ->setParameter('statut', $statut);
        }

        return $qb->getQuery()->getResult();
    }

}
