<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Populate multilingual names from existing name field
 */
final class Version20251214PopulateMultilingualNames extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Populate name_fr and name_en from existing name field';
    }

    public function up(Schema $schema): void
    {
        // Remplir avec des valeurs par défaut si les colonnes sont vides
        // Les données existantes seront null, on met une valeur par défaut
        $this->addSql('UPDATE product SET name_fr = CONCAT("Product_", id) WHERE name_fr = "" OR name_fr IS NULL');
        $this->addSql('UPDATE product SET name_en = CONCAT("Product_", id) WHERE name_en = "" OR name_en IS NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('UPDATE product SET name_fr = "", name_en = ""');
    }
}
