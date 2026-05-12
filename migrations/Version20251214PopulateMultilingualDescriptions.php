<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration to populate description_fr and description_en from existing description field
 */
final class Version20251214PopulateMultilingualDescriptions extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Populate description_fr and description_en from existing description field';
    }

    public function up(Schema $schema): void
    {
        // Copy existing description to both description_fr and description_en
        $this->addSql('UPDATE product SET description_fr = description WHERE description_fr IS NULL OR description_fr = ""');
        $this->addSql('UPDATE product SET description_en = description WHERE description_en IS NULL OR description_en = ""');
    }

    public function down(Schema $schema): void
    {
        // Clear the new columns on downgrade
        $this->addSql('UPDATE product SET description_fr = "", description_en = ""');
    }
}
