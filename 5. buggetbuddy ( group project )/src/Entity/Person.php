<?php

namespace App\Entity;

use App\Repository\PersonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * A user of Budget Buddy. Each Person is one row in the "person" database table.
 *
 * The #[ORM\...] attributes tell Doctrine how to store each property in the database
 * (column type, length, ...). After changing them you create a migration with
 * "php bin/console make:migration" and apply it with "doctrine:migrations:migrate".
 *
 * This class is also the login user. Implementing UserInterface and
 * PasswordAuthenticatedUserInterface is what lets Symfony's security system use it:
 * it needs getUserIdentifier() (what you log in with: the email), getRoles() and
 * getPassword() (the hashed password). security.yaml loads users from this class.
 *
 * #[UniqueEntity] makes the registration form show an error when the email address
 * is already used, instead of crashing on the unique database index.
 */
#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Er bestaat al een account met dit e-mailadres.')]
class Person implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // The email address is also the login name, so it must be unique.
    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    /**
     * Extra permissions, e.g. ['ROLE_ADMIN']. Stored as JSON in the database.
     * Normal users have an empty list; getRoles() always adds ROLE_USER.
     * @var list<string>
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * The HASHED password (e.g. "$2y$13$..."), never the real password.
     * The hash is made in SecurityController::register().
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * All transactions of this person ("one person has many transactions").
     * Doctrine loads them automatically when you call getTransactions().
     * mappedBy: 'user' means the link is stored in the user_id column of the transaction table.
     * @var Collection<int, Transaction>
     */
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Transaction::class)]
    private Collection $transactions;

    // An ArrayCollection is Doctrine's list type; it starts empty for a new person.
    public function __construct()
    {
        $this->transactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * The identifier used to log in (the email address).
     * Symfony calls this to know which user is logged in.
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * The roles (permissions) of this user. Symfony compares them with the
     * access_control rules in security.yaml, e.g. "/budget needs ROLE_USER".
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // every logged-in user has at least ROLE_USER, so it is never empty
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Required by UserInterface. Symfony calls it after login to remove sensitive
     * temporary data. We never keep the plain password on this object, so there is
     * nothing to clear.
     */
    public function eraseCredentials(): void
    {
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    /**
     * Adds a transaction to this person and sets the transaction's user to this person,
     * so both sides of the relation stay in sync.
     */
    public function addTransaction(Transaction $transaction): static
    {
        if (!$this->transactions->contains($transaction)) {
            $this->transactions->add($transaction);
            $transaction->setUser($this);
        }

        return $this;
    }

    /**
     * Removes a transaction from this person's list and clears its user.
     */
    public function removeTransaction(Transaction $transaction): static
    {
        if ($this->transactions->removeElement($transaction)) {
            // set the owning side to null (unless already changed)
            if ($transaction->getUser() === $this) {
                $transaction->setUser(null);
            }
        }

        return $this;
    }
}
