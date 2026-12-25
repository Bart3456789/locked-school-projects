<?php

namespace App\Entity;

use App\Repository\TransactionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * One income or expense entry, e.g. "Huur, expense, 875.00".
 * Each Transaction is one row in the "transaction" database table and always
 * belongs to one Person (the user who added it).
 */
#[ORM\Entity(repositoryClass: TransactionRepository::class)]
class Transaction
{
    // The two allowed values for $type. Using constants instead of typing the text
    // everywhere prevents typos: Transaction::TYPE_INCOME instead of 'income'.
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // The amount, always positive; whether it is money in or out is decided by $type.
    // DECIMAL(10,2) stores exact money values (no rounding errors like with floats).
    // Doctrine returns DECIMAL columns as a string, e.g. "875.00".
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $amt = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    // 'income' (inkomsten) or 'expense' (uitgaven). New transactions default to expense,
    // and the database default is the same, so older rows got 'expense' in the migration.
    #[ORM\Column(length: 10, options: ['default' => self::TYPE_EXPENSE])]
    private string $type = self::TYPE_EXPENSE;

    // The person this transaction belongs to ("many transactions belong to one person").
    // Stored as the user_id column; nullable: false means a transaction must have an owner.
    #[ORM\ManyToOne(inversedBy: 'transactions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAmt(): ?string
    {
        return $this->amt;
    }

    public function setAmt(string $amt): static
    {
        $this->amt = $amt;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getUser(): ?Person
    {
        return $this->user;
    }

    public function setUser(?Person $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Sets the type. Only 'income' or 'expense' are accepted; anything else throws
     * an error, so a wrong value can never end up in the database.
     */
    public function setType(string $type): static
    {
        if (!in_array($type, [self::TYPE_INCOME, self::TYPE_EXPENSE], true)) {
            throw new \InvalidArgumentException(sprintf('Unknown transaction type "%s".', $type));
        }
        $this->type = $type;

        return $this;
    }

    /**
     * Shortcut used by the templates: {{ transaction.income ? '+' : '−' }}.
     * (Twig turns "transaction.income" into a call to isIncome().)
     */
    public function isIncome(): bool
    {
        return $this->type === self::TYPE_INCOME;
    }
}
