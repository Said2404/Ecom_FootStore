<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Fix product names with correct IDs
 */
final class Version20251214FixProductNamesCorrectIds extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix product names with correct IDs from database';
    }

    public function up(Schema $schema): void
    {
        // CHAUSSURES (12) - IDs 284-295
        $this->addSql("UPDATE product SET name_fr = 'Nike Phantom 6 Elite FG', name_en = 'Nike Phantom 6 Elite FG' WHERE id = 284");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Predator Pro FT FG', name_en = 'Adidas Predator Pro FT FG' WHERE id = 285");
        $this->addSql("UPDATE product SET name_fr = 'Puma Future Pro FG/AG', name_en = 'Puma Future Pro FG/AG' WHERE id = 286");
        $this->addSql("UPDATE product SET name_fr = 'Nike Mercurial Superfly 10 Elite FG', name_en = 'Nike Mercurial Superfly 10 Elite FG' WHERE id = 287");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Copa Sense.1 FG', name_en = 'Adidas Copa Sense.1 FG' WHERE id = 288");
        $this->addSql("UPDATE product SET name_fr = 'Puma Ultra Ultimate FG/AG', name_en = 'Puma Ultra Ultimate FG/AG' WHERE id = 289");
        $this->addSql("UPDATE product SET name_fr = 'Nike Phantom 6 Low Elite FG', name_en = 'Nike Phantom 6 Low Elite FG' WHERE id = 290");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Predator Accuracy AG', name_en = 'Adidas Predator Accuracy AG' WHERE id = 291");
        $this->addSql("UPDATE product SET name_fr = 'New Balance Tekela V4 FG', name_en = 'New Balance Tekela V4 FG' WHERE id = 292");
        $this->addSql("UPDATE product SET name_fr = 'Puma Ultra Ultimate FG', name_en = 'Puma Ultra Ultimate FG' WHERE id = 293");
        $this->addSql("UPDATE product SET name_fr = 'Mercurial Vapor 16 Elite « Kylian Mbappé » FG', name_en = 'Mercurial Vapor 16 Elite « Kylian Mbappé » FG' WHERE id = 294");
        $this->addSql("UPDATE product SET name_fr = 'Nike Air Zoom Mercurial Superfly 10 Elite FG', name_en = 'Nike Air Zoom Mercurial Superfly 10 Elite FG' WHERE id = 295");

        // MAILLOTS (12) - IDs 296-307
        $this->addSql("UPDATE product SET name_fr = 'Maillot Third Liverpool FC 2025/26', name_en = 'Liverpool FC Third Jersey 2025/26' WHERE id = 296");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Authentique Real Madrid 2025/26', name_en = 'Real Madrid Home Authentic Jersey 2025/26' WHERE id = 297");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile PSG 2025/26', name_en = 'PSG Home Jersey 2025/26' WHERE id = 298");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Extérieur OL 2025/26', name_en = 'OL Away Jersey 2025/26' WHERE id = 299");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Third Authentique Arsenal 2025/26', name_en = 'Arsenal Third Authentic Jersey 2025/26' WHERE id = 300");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile FC Barcelone 2025/26', name_en = 'FC Barcelona Home Jersey 2025/26' WHERE id = 301");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Manchester United 2025/26', name_en = 'Manchester United Home Jersey 2025/26' WHERE id = 302");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile OM 2025/26', name_en = 'OM Home Jersey 2025/26' WHERE id = 303");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Milan AC 2025/26', name_en = 'AC Milan Home Jersey 2025/26' WHERE id = 304");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Fourth Manchester City 2025/26', name_en = 'Manchester City Fourth Jersey 2025/26' WHERE id = 305");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Juventus Turin 2025/26', name_en = 'Juventus Turin Home Jersey 2025/26' WHERE id = 306");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Metz 2025/26', name_en = 'FC Metz Home Jersey 2025/26' WHERE id = 307");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Al-Nassr FC 2025/26', name_en = 'Al-Nassr FC Home Jersey 2025/26' WHERE id = 308");

        // PROTECTIONS (10) - IDs 309-318
        $this->addSql("UPDATE product SET name_fr = 'Protège-chevilles Pro-X Ankle', name_en = 'Pro-X Ankle Protector' WHERE id = 309");
        $this->addSql("UPDATE product SET name_fr = 'Chevillère Support Lace Up', name_en = 'Support Lace Up Ankle Brace' WHERE id = 310");
        $this->addSql("UPDATE product SET name_fr = 'Genouillère à double charnière articulée', name_en = 'Double Articulated Hinge Knee Brace' WHERE id = 311");
        $this->addSql("UPDATE product SET name_fr = 'Genouillère pro open patella 3.0', name_en = 'Pro Open Patella Knee Brace 3.0' WHERE id = 312");
        $this->addSql("UPDATE product SET name_fr = 'Manchon de compression jambe hex', name_en = 'Hex Leg Compression Sleeve' WHERE id = 313");
        $this->addSql("UPDATE product SET name_fr = 'Manchon jambe football Confortables', name_en = 'Comfortable Football Leg Sleeve' WHERE id = 314");
        $this->addSql("UPDATE product SET name_fr = 'Coudière LO1628', name_en = 'Elbow Guard LO1628' WHERE id = 315");
        $this->addSql("UPDATE product SET name_fr = 'Coudière pro elite 2.0', name_en = 'Pro Elite Elbow Brace 2.0' WHERE id = 316");
        $this->addSql("UPDATE product SET name_fr = 'Protège-tibias Mercurial Lite \"Kylian Mbappé\" FG/MG', name_en = 'Mercurial Lite Shin Guard \"Kylian Mbappé\" FG/MG' WHERE id = 317");
        $this->addSql("UPDATE product SET name_fr = 'Protège-tibias Mercurial Lite', name_en = 'Mercurial Lite Shin Guard' WHERE id = 318");

        // BALLONS (5) - IDs 319-323
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Coupe du Monde 2026', name_en = 'Adidas FIFA World Cup 2026 Football' WHERE id = 319");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas du Real Madrid 2025/26', name_en = 'Adidas Real Madrid Football 2025/26' WHERE id = 320");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Ligue des Champions 2025/2026 Match Officiel', name_en = 'Adidas UEFA Champions League 2025/2026 Official Match Football' WHERE id = 321");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas de la Juventus 2025/2026', name_en = 'Adidas Juventus Football 2025/2026' WHERE id = 322");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Coupe du monde Féminine Espagne 2023', name_en = 'Adidas FIFA Womens World Cup Spain 2023 Football' WHERE id = 323");
    }

    public function down(Schema $schema): void
    {
        // Revert to Product_X naming
        for ($i = 284; $i <= 323; $i++) {
            $this->addSql("UPDATE product SET name_fr = 'Product_$i', name_en = 'Product_$i' WHERE id = $i");
        }
    }
}
