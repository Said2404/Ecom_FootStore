<?php

namespace App\Entity;

use App\Repository\CreditCardRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CreditCardRepository::class)]
class CreditCard
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 19)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^\d{13,19}$/')]
    private ?string $number = null;

    #[ORM\Column(length: 5)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^\d{2}\/\d{2}$/')]
    private ?string $expirationDate = null;

    #[ORM\Column(length: 3)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^\d{3}$/')]
    private ?string $cvv = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'creditCards')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?bool $isDefault = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cardholderName = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->isDefault = false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(string $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getExpirationDate(): ?string
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(string $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }

    public function getCvv(): ?string
    {
        return $this->cvv;
    }

    public function setCvv(string $cvv): static
    {
        $this->cvv = $cvv;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Retourne les 4 derniers chiffres de la carte masqués
     */
    public function getMaskedNumber(): string
    {
        return '****' . substr($this->number, -4);
    }

    // ===== ALIAS METHODS FOR CONTROLLERS =====
    public function setCardNumber(string $number): static
    {
        return $this->setNumber($number);
    }

    public function getCardNumber(): ?string
    {
        return $this->getNumber();
    }

    public function setCardholderName(string $name): static
    {
        $this->cardholderName = $name;
        return $this;
    }

    public function getCardholderName(): ?string
    {
        return $this->cardholderName;
    }

    public function setExpiryMonth(string $month): static
    {
        // Extrait le mois de expirationDate et le remplace
        $parts = explode('/', $this->expirationDate ?? '00/00');
        $parts[0] = $month;
        $this->expirationDate = implode('/', $parts);
        return $this;
    }

    public function getExpiryMonth(): ?string
    {
        $parts = explode('/', $this->expirationDate ?? '00/00');
        return $parts[0] ?? null;
    }

    public function setExpiryYear(string $year): static
    {
        // Extrait l'année de expirationDate et la remplace
        $parts = explode('/', $this->expirationDate ?? '00/00');
        $parts[1] = $year;
        $this->expirationDate = implode('/', $parts);
        return $this;
    }

    public function getExpiryYear(): ?string
    {
        $parts = explode('/', $this->expirationDate ?? '00/00');
        return $parts[1] ?? null;
    }

    public function isDefault(): bool
    {
        return $this->isDefault ?? false;
    }

    public function setIsDefault(bool $isDefault): static
    {
        $this->isDefault = $isDefault;
        return $this;
    }
}
