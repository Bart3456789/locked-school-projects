<?php

namespace App\Repository;

use App\Entity\Person;
use App\Entity\Transaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Runs database queries for Transaction objects.
 *
 * By extending ServiceEntityRepository it already has ready-made methods such as
 * find($id), findAll() and findBy(['user' => $user], ['id' => 'DESC'], 5).
 * Custom queries, like getTotalsForUser() below, are added here as extra methods
 * so controllers don't need to write queries themselves.
 *
 * @extends ServiceEntityRepository<Transaction>
 */
class TransactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Transaction::class);
    }

    /**
     * Total income and total expenses of one user, e.g. ['income' => 2573.0, 'expense' => 1573.59].
     * Used by the dashboard, the Transacties page and the charts on the Inzichten page.
     *
     * The database does the adding up. The query below is the same as:
     *   SELECT type, SUM(amt) AS total FROM transaction WHERE user_id = ? GROUP BY type
     * which returns at most two rows: one for 'income' and one for 'expense'.
     *
     * @return array{income: float, expense: float}
     */
    public function getTotalsForUser(Person $user): array
    {
        // 't' is a short name (alias) for the transaction table in this query.
        // setParameter() fills in :user safely, which prevents SQL injection.
        $rows = $this->createQueryBuilder('t')
            ->select('t.type AS type, SUM(t.amt) AS total')
            ->andWhere('t.user = :user')
            ->setParameter('user', $user)
            ->groupBy('t.type')
            ->getQuery()
            ->getArrayResult();

        // Start both totals at 0, so a user without income (or without expenses)
        // still gets 0 instead of a missing value. Then fill in the rows the query found.
        // SUM() comes back as a string like "2573.00", so we convert it to a number.
        $totals = [Transaction::TYPE_INCOME => 0.0, Transaction::TYPE_EXPENSE => 0.0];
        foreach ($rows as $row) {
            $totals[$row['type']] = (float) $row['total'];
        }

        return $totals;
    }

//    /**
//     * @return Transaction[] Returns an array of Transaction objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Transaction
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
