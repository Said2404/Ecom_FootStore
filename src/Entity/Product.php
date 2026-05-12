<?php

namespace App\Entity;

use App\Enum\ProductStatus;
use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Index(columns: ['category_id'])]
#[ORM\Index(columns: ['status'])]
#[ORM\Index(columns: ['created_at'])]
#[ORM\Index(columns: ['name_fr'])]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $name_fr = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $name_en = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?string $price = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 10)]
    private ?string $description_fr = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 10)]
    private ?string $description_en = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    private ?int $stock = null;

    #[ORM\Column(type: 'string', enumType: ProductStatus::class)]
    #[Assert\NotNull]
    private ?ProductStatus $status = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Category $category = null;

    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'product', cascade: ['persist', 'remove'])]
    private Collection $images;

    #[ORM\OneToMany(targetEntity: OrderItem::class, mappedBy: 'product')]
    private Collection $orderItems;

    /**
     * @var Collection<int, Size>
     */
    #[ORM\ManyToMany(targetEntity: Size::class, inversedBy: 'products')]
    #[ORM\JoinTable(name: 'product_size')]
    private Collection $sizes;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->orderItems = new ArrayCollection();
        $this->sizes = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->status = ProductStatus::AVAILABLE;
    }

    /**
     * Calcule automatiquement le statut basé sur le stock
     * - Stock = 0 et jamais eu de stock : PRE_ORDER
     * - Stock > 0 : AVAILABLE  
     * - Stock = 0 mais a eu du stock avant : OUT_OF_STOCK
     */
    public function calculateStatusFromStock(): void
    {
        if ($this->stock === 0) {
            // Si c'est un nouveau produit (jamais eu de stock), c'est une précommande
            // Sinon c'est une rupture de stock
            if ($this->id === null) {
                $this->status = ProductStatus::PRE_ORDER;
            } else {
                // Si c'est une modification et qu'on avait du stock avant, c'est rupture
                $this->status = ProductStatus::OUT_OF_STOCK;
            }
        } else {
            // Stock > 0 = disponible (jamais en précommande si stock > 0)
            $this->status = ProductStatus::AVAILABLE;
        }
    }

    /**
     * Force le stock à 0 si le statut est PRE_ORDER
     * Force le statut à AVAILABLE si stock > 0
     */
    public function synchronizeStockWithStatus(): void
    {
        // Si en précommande, le stock DOIT être 0
        if ($this->status === ProductStatus::PRE_ORDER) {
            $this->stock = 0;
        }
        // Si le stock > 0, le statut DOIT être AVAILABLE
        elseif ($this->stock > 0) {
            $this->status = ProductStatus::AVAILABLE;
        }
    }

    /**
     * Retourne le stock "affiché" basé sur le statut
     * Si précommande, retourne toujours 0
     */
    public function getDisplayStock(): int
    {
        if ($this->status === ProductStatus::PRE_ORDER) {
            return 0;
        }
        return $this->stock ?? 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameFr(): ?string
    {
        return $this->name_fr;
    }

    public function setNameFr(string $name_fr): static
    {
        $this->name_fr = $name_fr;

        return $this;
    }

    public function getNameEn(): ?string
    {
        return $this->name_en;
    }

    public function setNameEn(string $name_en): static
    {
        $this->name_en = $name_en;

        return $this;
    }

    // Getter pour rétro-compatibilité - retourne le nom FR par défaut
    public function getName(): ?string
    {
        return $this->name_fr;
    }

    // Setter pour rétro-compatibilité - met à jour le nom FR
    public function setName(string $name): static
    {
        $this->name_fr = $name;
        $this->name_en = $name;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getDescriptionFr(): ?string
    {
        return $this->description_fr;
    }

    public function setDescriptionFr(string $description_fr): static
    {
        $this->description_fr = $description_fr;

        return $this;
    }

    public function getDescriptionEn(): ?string
    {
        return $this->description_en;
    }

    public function setDescriptionEn(string $description_en): static
    {
        $this->description_en = $description_en;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description_fr;
    }

    public function setDescription(string $description): static
    {
        $this->description_fr = $description;
        $this->description_en = $description;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }

    public function getStatus(): ?ProductStatus
    {
        return $this->status;
    }

    public function setStatus(ProductStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(Image $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setProduct($this);
        }

        return $this;
    }

    public function removeImage(Image $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getProduct() === $this) {
                $image->setProduct(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, OrderItem>
     */
    public function getOrderItems(): Collection
    {
        return $this->orderItems;
    }

    public function addOrderItem(OrderItem $orderItem): static
    {
        if (!$this->orderItems->contains($orderItem)) {
            $this->orderItems->add($orderItem);
            $orderItem->setProduct($this);
        }

        return $this;
    }

    public function removeOrderItem(OrderItem $orderItem): static
    {
        if ($this->orderItems->removeElement($orderItem)) {
            if ($orderItem->getProduct() === $this) {
                $orderItem->setProduct(null);
            }
        }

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

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * Récupère la première image du produit ou null si aucune image
     */
    public function getMainImage(): ?Image
    {
        return $this->images->first() ?: null;
    }

    /**
     * Récupère l'URL de la première image ou une image par défaut
     */
    public function getMainImageUrl(): string
    {
        $mainImage = $this->getMainImage();
        return $mainImage ? $mainImage->getUrl() : 'https://via.placeholder.com/400x400?text=No+Image';
    }

    /**
     * @return Collection<int, Size>
     */
    public function getSizes(): Collection
    {
        return $this->sizes;
    }

    public function addSize(Size $size): static
    {
        if (!$this->sizes->contains($size)) {
            $this->sizes->add($size);
            $size->addProduct($this);
        }

        return $this;
    }

    public function removeSize(Size $size): static
    {
        if ($this->sizes->removeElement($size)) {
            $size->removeProduct($this);
        }

        return $this;
    }
}
