<?php

namespace App\Command;

use App\Repository\ProductRepository;
use App\Repository\SizeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:sync-product-sizes',
    description: 'Associe les tailles aux produits existants selon leur catégorie',
)]
class SyncProductSizesCommand extends Command
{
    public function __construct(
        private ProductRepository $productRepository,
        private SizeRepository $sizeRepository,
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Récupérer tous les produits
        $products = $this->productRepository->findAll();
        $io->info("Traitement de " . count($products) . " produits...");

        $processedCount = 0;

        foreach ($products as $product) {
            // Récupérer les tailles associées au produit
            $existingSizes = $product->getSizes();

            // Si le produit a déjà des tailles, on le skip
            if ($existingSizes->count() > 0) {
                $io->writeln("<comment>⊘ Produit ID {$product->getId()} ({$product->getName()}) a déjà des tailles, on le skip</comment>");
                continue;
            }

            // Déterminer les tailles selon la catégorie
            $category = $product->getCategory();
            $categoryName = $category ? $category->getName() : '';

            $sizesToAdd = [];

            // Chaussures de foot
            if (stripos($categoryName, 'chaussure') !== false || stripos($categoryName, 'shoes') !== false) {
                // Tailles pour chaussures : 36 à 46
                $sizesToAdd = $this->sizeRepository->findBy(['type' => 'shoe']);
            }
            // Maillots et vêtements
            elseif (stripos($categoryName, 'maillot') !== false || stripos($categoryName, 'clothing') !== false || stripos($categoryName, 'vêtement') !== false) {
                // Tailles pour vêtements : XS, S, M, L, XL, XXL
                $sizesToAdd = $this->sizeRepository->findBy(['type' => 'clothing']);
            }
            // Accessoires
            elseif (stripos($categoryName, 'accessoire') !== false) {
                // Les accessoires n'ont généralement pas de taille
                $io->writeln("<info>✓ Produit ID {$product->getId()} ({$product->getName()}) - Catégorie Accessoire (pas de tailles)</info>");
                continue;
            }

            // Ajouter les tailles au produit
            if (!empty($sizesToAdd)) {
                foreach ($sizesToAdd as $size) {
                    if (!$product->getSizes()->contains($size)) {
                        $product->addSize($size);
                    }
                }
                $this->em->persist($product);
                $processedCount++;
                $io->writeln("<info>✓ Produit ID {$product->getId()} ({$product->getName()}) - {$category->getName()} - " . count($sizesToAdd) . " tailles ajoutées</info>");
            } else {
                $io->writeln("<comment>⊘ Produit ID {$product->getId()} ({$product->getName()}) - Pas de tailles correspondant à la catégorie '{$categoryName}'</comment>");
            }
        }

        // Flush toutes les modifications
        $this->em->flush();

        $io->success("Synchronisation terminée ! {$processedCount} produit(s) mis à jour.");
        return Command::SUCCESS;
    }
}
