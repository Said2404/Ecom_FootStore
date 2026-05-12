<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Drop deprecated name column from product table
 */
final class Version20251214DropDeprecatedName extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Drop deprecated name column from product table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP name');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD name VARCHAR(255) NOT NULL AFTER id');
    }
}
