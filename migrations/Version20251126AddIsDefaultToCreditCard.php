<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add is_default column to credit_card table
 */
final class Version20251126AddIsDefaultToCreditCard extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add is_default column to credit_card table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE credit_card ADD is_default TINYINT(1) DEFAULT 0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE credit_card DROP COLUMN is_default');
    }
}
