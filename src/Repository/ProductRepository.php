<?php

namespace App\Repository;

use App\Entity\Product;
use App\Enum\ProductStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 *
 * @method Product|null find($id, $lockMode = null, $lockVersion = null)
 * @method Product|null findOneBy(array $criteria, array $orderBy = null)
 * @method Product[]    findAll()
 * @method Product[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findByNameSearch(string $search): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->where('p.name_fr LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('p.name_fr', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function searchByName(string $search): array
    {
        return $this->findByNameSearch($search);
    }

    /**
     * Trouver les produits en vedette (récents) avec eager loading des relations
     */
    public function findFeaturedProducts(int $limit = 8): array
    {
        $recentProducts = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.images', 'i')
            ->addSelect('c')
            ->addSelect('i')
            ->andWhere('p.status = :status')
            ->setParameter('status', ProductStatus::AVAILABLE)
            ->orderBy('p.createdAt', 'DESC')
            ->addOrderBy('p.id', 'DESC')
            ->setMaxResults(max($limit * 4, 12))
            ->getQuery()
            ->getResult();

        $featuredProducts = [];
        $usedCategoryIds = [];

        foreach ($recentProducts as $product) {
            $categoryId = $product->getCategory()?->getId();

            if ($categoryId !== null && !in_array($categoryId, $usedCategoryIds, true)) {
                $featuredProducts[] = $product;
                $usedCategoryIds[] = $categoryId;
            }

            if (count($featuredProducts) >= $limit) {
                return $featuredProducts;
            }
        }

        foreach ($recentProducts as $product) {
            if (!in_array($product, $featuredProducts, true)) {
                $featuredProducts[] = $product;
            }

            if (count($featuredProducts) >= $limit) {
                break;
            }
        }

        return $featuredProducts;
    }

    /**
     * Trouver les produits par catégorie avec eager loading
     */
    public function findByCategory($category, ?int $limit = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.images', 'i')
            ->addSelect('c')
            ->addSelect('i')
            ->where('p.category = :category')
            ->setParameter('category', $category)
            ->orderBy('p.name_fr', 'ASC');

        if ($limit) {
            $qb->setMaxResults($limit);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Trouver les produits similaires (même catégorie) en excluant un produit
     */
    public function findSimilar(Product $product, int $limit = 4): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.images', 'i')
            ->addSelect('c')
            ->addSelect('i')
            ->where('p.category = :category')
            ->andWhere('p.id != :productId')
            ->setParameter('category', $product->getCategory())
            ->setParameter('productId', $product->getId())
            ->orderBy('p.name_fr', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupérer tous les produits avec eager loading (attention: pour petit catalogue seulement)
     */
    public function findAllWithCategory(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.images', 'i')
            ->addSelect('c')
            ->addSelect('i')
            ->orderBy('p.name_fr', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupérer les produits d'une catégorie par nom
     */
    public function findByNameAndLimit(string $categoryName, int $limit = 4): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.images', 'i')
            ->addSelect('c')
            ->addSelect('i')
            ->where('c.name = :categoryName')
            ->setParameter('categoryName', $categoryName)
            ->orderBy('p.createdAt', 'DESC')
            ->addOrderBy('p.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function save(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
