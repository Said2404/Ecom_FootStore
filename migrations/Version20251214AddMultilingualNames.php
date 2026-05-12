<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add multilingual product names (FR/EN)
 */
final class Version20251214AddMultilingualNames extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add multilingual product names (FR/EN) to product table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD name_fr VARCHAR(255) NOT NULL DEFAULT "", ADD name_en VARCHAR(255) NOT NULL DEFAULT ""');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP name_fr, DROP name_en');
    }
}
