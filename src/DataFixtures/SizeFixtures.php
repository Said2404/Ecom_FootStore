<?php

namespace App\DataFixtures;

use App\Entity\Size;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SizeFixtures extends Fixture
{
    public const CLOTHING_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    public const SHOE_SIZES = ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46'];

    public function load(ObjectManager $manager): void
    {
        // Ajouter les tailles de vêtements
        foreach (self::CLOTHING_SIZES as $size) {
            $sizeEntity = new Size();
            $sizeEntity->setSize($size);
            $sizeEntity->setType('clothing');
            $manager->persist($sizeEntity);
        }

        // Ajouter les tailles de chaussures
        foreach (self::SHOE_SIZES as $size) {
            $sizeEntity = new Size();
            $sizeEntity->setSize($size);
            $sizeEntity->setType('shoe');
            $manager->persist($sizeEntity);
        }

        $manager->flush();
    }
}
