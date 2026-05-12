<?php

namespace App\Command;

use App\Entity\Product;
use App\Entity\Image;
use App\Enum\ProductStatus;
use App\Repository\CategoryRepository;
use App\Repository\SizeRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:test-product',
    description: 'Crée un produit de test pour vérifier le workflow',
)]
class TestProductCommand extends Command
{
    public function __construct(
        private CategoryRepository $categoryRepository,
        private SizeRepository $sizeRepository,
        private ProductRepository $productRepository,
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Récupérer une catégorie
        $category = $this->categoryRepository->findOneBy(['name' => 'Maillots']);
        if (!$category) {
            $output->writeln('<error>Catégorie Maillots non trouvée</error>');
            return Command::FAILURE;
        }

        // Créer un produit test
        $product = new Product();
        $product->setName('Maillot Test - Manchester United 2024');
        $product->setPrice('89.99');
        $product->setDescription('Magnifique maillot officiel de Manchester United pour la saison 2024. Matière de haute qualité, confortable et durable.');
        $product->setStock(50);
        $product->setStatus(ProductStatus::AVAILABLE);
        $product->setCategory($category);

        // Ajouter une image via URL
        $image = new Image();
        $image->setUrl('https://via.placeholder.com/400x500?text=Manchester+United+Jersey');
        $image->setProduct($product);
        $product->addImage($image);

        // Ajouter les tailles
        $sizes = $this->sizeRepository->findBy(['type' => 'clothing'], null, 3);
        foreach ($sizes as $size) {
            $product->addSize($size);
        }

        $this->em->persist($product);
        $this->em->flush();

        $output->writeln('<info>Produit de test créé avec succès !</info>');
        $output->writeln("Produit ID: {$product->getId()}");
        $output->writeln("Nom: {$product->getName()}");
        $output->writeln("Tailles: " . implode(', ', $product->getSizes()->map(fn($s) => $s->getSize())->toArray()));

        return Command::SUCCESS;
    }
}
