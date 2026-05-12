<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Drop deprecated description column from product table
 */
final class Version20251214DropDeprecatedDescription extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Drop deprecated description column from product table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP description');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD description LONGTEXT NOT NULL');
    }
}
