<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Restore real product names from fixtures
 */
final class Version20251214RestoreProductNames extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Restore real product names from fixtures to name_fr and name_en columns';
    }

    public function up(Schema $schema): void
    {
        // CHAUSSURES (12)
        $this->addSql("UPDATE product SET name_fr = 'Nike Phantom 6 Elite FG', name_en = 'Nike Phantom 6 Elite FG' WHERE id = 1");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Predator Pro FT FG', name_en = 'Adidas Predator Pro FT FG' WHERE id = 2");
        $this->addSql("UPDATE product SET name_fr = 'Puma Future Pro FG/AG', name_en = 'Puma Future Pro FG/AG' WHERE id = 3");
        $this->addSql("UPDATE product SET name_fr = 'Nike Mercurial Superfly 10 Elite FG', name_en = 'Nike Mercurial Superfly 10 Elite FG' WHERE id = 4");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Copa Sense.1 FG', name_en = 'Adidas Copa Sense.1 FG' WHERE id = 5");
        $this->addSql("UPDATE product SET name_fr = 'Puma Ultra Ultimate FG/AG', name_en = 'Puma Ultra Ultimate FG/AG' WHERE id = 6");
        $this->addSql("UPDATE product SET name_fr = 'Nike Phantom 6 Low Elite FG', name_en = 'Nike Phantom 6 Low Elite FG' WHERE id = 7");
        $this->addSql("UPDATE product SET name_fr = 'Adidas Predator Accuracy AG', name_en = 'Adidas Predator Accuracy AG' WHERE id = 8");
        $this->addSql("UPDATE product SET name_fr = 'New Balance Tekela V4 FG', name_en = 'New Balance Tekela V4 FG' WHERE id = 9");
        $this->addSql("UPDATE product SET name_fr = 'Puma Ultra Ultimate FG', name_en = 'Puma Ultra Ultimate FG' WHERE id = 10");
        $this->addSql("UPDATE product SET name_fr = 'Mercurial Vapor 16 Elite « Kylian Mbappé » FG', name_en = 'Mercurial Vapor 16 Elite « Kylian Mbappé » FG' WHERE id = 11");
        $this->addSql("UPDATE product SET name_fr = 'Nike Air Zoom Mercurial Superfly 10 Elite FG', name_en = 'Nike Air Zoom Mercurial Superfly 10 Elite FG' WHERE id = 12");

        // MAILLOTS (12)
        $this->addSql("UPDATE product SET name_fr = 'Maillot Third Liverpool FC 2025/26', name_en = 'Liverpool FC Third Jersey 2025/26' WHERE id = 13");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Authentique Real Madrid 2025/26', name_en = 'Real Madrid Home Authentic Jersey 2025/26' WHERE id = 14");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile PSG 2025/26', name_en = 'PSG Home Jersey 2025/26' WHERE id = 15");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Extérieur OL 2025/26', name_en = 'OL Away Jersey 2025/26' WHERE id = 16");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Third Authentique Arsenal 2025/26', name_en = 'Arsenal Third Authentic Jersey 2025/26' WHERE id = 17");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile FC Barcelone 2025/26', name_en = 'FC Barcelona Home Jersey 2025/26' WHERE id = 18");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Manchester United 2025/26', name_en = 'Manchester United Home Jersey 2025/26' WHERE id = 19");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile OM 2025/26', name_en = 'OM Home Jersey 2025/26' WHERE id = 20");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Milan AC 2025/26', name_en = 'AC Milan Home Jersey 2025/26' WHERE id = 21");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Fourth Manchester City 2025/26', name_en = 'Manchester City Fourth Jersey 2025/26' WHERE id = 22");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Juventus Turin 2025/26', name_en = 'Juventus Turin Home Jersey 2025/26' WHERE id = 23");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Metz 2025/26', name_en = 'FC Metz Home Jersey 2025/26' WHERE id = 24");
        $this->addSql("UPDATE product SET name_fr = 'Maillot Domicile Al-Nassr FC 2025/26', name_en = 'Al-Nassr FC Home Jersey 2025/26' WHERE id = 25");

        // PROTECTIONS (10)
        $this->addSql("UPDATE product SET name_fr = 'Protège-chevilles Pro-X Ankle', name_en = 'Pro-X Ankle Protector' WHERE id = 26");
        $this->addSql("UPDATE product SET name_fr = 'Chevillère Support Lace Up', name_en = 'Support Lace Up Ankle Brace' WHERE id = 27");
        $this->addSql("UPDATE product SET name_fr = 'Genouillère à double charnière articulée', name_en = 'Double Articulated Hinge Knee Brace' WHERE id = 28");
        $this->addSql("UPDATE product SET name_fr = 'Genouillère pro open patella 3.0', name_en = 'Pro Open Patella Knee Brace 3.0' WHERE id = 29");
        $this->addSql("UPDATE product SET name_fr = 'Manchon de compression jambe hex', name_en = 'Hex Leg Compression Sleeve' WHERE id = 30");
        $this->addSql("UPDATE product SET name_fr = 'Manchon jambe football Confortables', name_en = 'Comfortable Football Leg Sleeve' WHERE id = 31");
        $this->addSql("UPDATE product SET name_fr = 'Coudière LO1628', name_en = 'Elbow Guard LO1628' WHERE id = 32");
        $this->addSql("UPDATE product SET name_fr = 'Coudière pro elite 2.0', name_en = 'Pro Elite Elbow Brace 2.0' WHERE id = 33");
        $this->addSql("UPDATE product SET name_fr = 'Protège-tibias Mercurial Lite \"Kylian Mbappé\" FG/MG', name_en = 'Mercurial Lite Shin Guard \"Kylian Mbappé\" FG/MG' WHERE id = 34");
        $this->addSql("UPDATE product SET name_fr = 'Protège-tibias Mercurial Lite', name_en = 'Mercurial Lite Shin Guard' WHERE id = 35");

        // BALLONS (5)
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Coupe du Monde 2026', name_en = 'Adidas FIFA World Cup 2026 Football' WHERE id = 36");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas du Real Madrid 2025/26', name_en = 'Adidas Real Madrid Football 2025/26' WHERE id = 37");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Ligue des Champions 2025/2026 Match Officiel', name_en = 'Adidas UEFA Champions League 2025/2026 Official Match Football' WHERE id = 38");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas de la Juventus 2025/2026', name_en = 'Adidas Juventus Football 2025/2026' WHERE id = 39");
        $this->addSql("UPDATE product SET name_fr = 'Ballon de Football Adidas Coupe du monde Féminine Espagne 2023', name_en = 'Adidas FIFA Womens World Cup Spain 2023 Football' WHERE id = 40");
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql("UPDATE product SET name_fr = 'Product_1', name_en = 'Product_1' WHERE id = 1");
        $this->addSql("UPDATE product SET name_fr = 'Product_2', name_en = 'Product_2' WHERE id = 2");
        $this->addSql("UPDATE product SET name_fr = 'Product_3', name_en = 'Product_3' WHERE id = 3");
        $this->addSql("UPDATE product SET name_fr = 'Product_4', name_en = 'Product_4' WHERE id = 4");
        $this->addSql("UPDATE product SET name_fr = 'Product_5', name_en = 'Product_5' WHERE id = 5");
        $this->addSql("UPDATE product SET name_fr = 'Product_6', name_en = 'Product_6' WHERE id = 6");
        $this->addSql("UPDATE product SET name_fr = 'Product_7', name_en = 'Product_7' WHERE id = 7");
        $this->addSql("UPDATE product SET name_fr = 'Product_8', name_en = 'Product_8' WHERE id = 8");
        $this->addSql("UPDATE product SET name_fr = 'Product_9', name_en = 'Product_9' WHERE id = 9");
        $this->addSql("UPDATE product SET name_fr = 'Product_10', name_en = 'Product_10' WHERE id = 10");
        $this->addSql("UPDATE product SET name_fr = 'Product_11', name_en = 'Product_11' WHERE id = 11");
        $this->addSql("UPDATE product SET name_fr = 'Product_12', name_en = 'Product_12' WHERE id = 12");
        $this->addSql("UPDATE product SET name_fr = 'Product_13', name_en = 'Product_13' WHERE id = 13");
        $this->addSql("UPDATE product SET name_fr = 'Product_14', name_en = 'Product_14' WHERE id = 14");
        $this->addSql("UPDATE product SET name_fr = 'Product_15', name_en = 'Product_15' WHERE id = 15");
        $this->addSql("UPDATE product SET name_fr = 'Product_16', name_en = 'Product_16' WHERE id = 16");
        $this->addSql("UPDATE product SET name_fr = 'Product_17', name_en = 'Product_17' WHERE id = 17");
        $this->addSql("UPDATE product SET name_fr = 'Product_18', name_en = 'Product_18' WHERE id = 18");
        $this->addSql("UPDATE product SET name_fr = 'Product_19', name_en = 'Product_19' WHERE id = 19");
        $this->addSql("UPDATE product SET name_fr = 'Product_20', name_en = 'Product_20' WHERE id = 20");
        $this->addSql("UPDATE product SET name_fr = 'Product_21', name_en = 'Product_21' WHERE id = 21");
        $this->addSql("UPDATE product SET name_fr = 'Product_22', name_en = 'Product_22' WHERE id = 22");
        $this->addSql("UPDATE product SET name_fr = 'Product_23', name_en = 'Product_23' WHERE id = 23");
        $this->addSql("UPDATE product SET name_fr = 'Product_24', name_en = 'Product_24' WHERE id = 24");
        $this->addSql("UPDATE product SET name_fr = 'Product_25', name_en = 'Product_25' WHERE id = 25");
        $this->addSql("UPDATE product SET name_fr = 'Product_26', name_en = 'Product_26' WHERE id = 26");
        $this->addSql("UPDATE product SET name_fr = 'Product_27', name_en = 'Product_27' WHERE id = 27");
        $this->addSql("UPDATE product SET name_fr = 'Product_28', name_en = 'Product_28' WHERE id = 28");
        $this->addSql("UPDATE product SET name_fr = 'Product_29', name_en = 'Product_29' WHERE id = 29");
        $this->addSql("UPDATE product SET name_fr = 'Product_30', name_en = 'Product_30' WHERE id = 30");
        $this->addSql("UPDATE product SET name_fr = 'Product_31', name_en = 'Product_31' WHERE id = 31");
        $this->addSql("UPDATE product SET name_fr = 'Product_32', name_en = 'Product_32' WHERE id = 32");
        $this->addSql("UPDATE product SET name_fr = 'Product_33', name_en = 'Product_33' WHERE id = 33");
        $this->addSql("UPDATE product SET name_fr = 'Product_34', name_en = 'Product_34' WHERE id = 34");
        $this->addSql("UPDATE product SET name_fr = 'Product_35', name_en = 'Product_35' WHERE id = 35");
        $this->addSql("UPDATE product SET name_fr = 'Product_36', name_en = 'Product_36' WHERE id = 36");
        $this->addSql("UPDATE product SET name_fr = 'Product_37', name_en = 'Product_37' WHERE id = 37");
        $this->addSql("UPDATE product SET name_fr = 'Product_38', name_en = 'Product_38' WHERE id = 38");
        $this->addSql("UPDATE product SET name_fr = 'Product_39', name_en = 'Product_39' WHERE id = 39");
        $this->addSql("UPDATE product SET name_fr = 'Product_40', name_en = 'Product_40' WHERE id = 40");
    }
}
