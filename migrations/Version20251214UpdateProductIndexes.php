<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Update indexes for multilingual names
 */
final class Version20251214UpdateProductIndexes extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update product table indexes for multilingual names';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE INDEX IDX_product_name_fr ON product (name_fr)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX IDX_product_name_fr ON product');
    }
}
