<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251206AddDatabaseIndexes extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add indexes on frequently queried columns for performance optimization';
    }

    public function up(Schema $schema): void
    {
        // Product table indexes
        $productTable = $schema->getTable('product');
        
        if (!$productTable->hasIndex('IDX_product_category_id')) {
            $this->addSql('CREATE INDEX IDX_product_category_id ON product (category_id)');
        }
        
        if (!$productTable->hasIndex('IDX_product_status')) {
            $this->addSql('CREATE INDEX IDX_product_status ON product (status)');
        }
        
        if (!$productTable->hasIndex('IDX_product_created_at')) {
            $this->addSql('CREATE INDEX IDX_product_created_at ON product (created_at)');
        }
        
        if (!$productTable->hasIndex('IDX_product_name')) {
            $this->addSql('CREATE INDEX IDX_product_name ON product (name)');
        }

        // Category table indexes
        $categoryTable = $schema->getTable('category');
        
        if (!$categoryTable->hasIndex('IDX_category_name')) {
            $this->addSql('CREATE INDEX IDX_category_name ON category (name)');
        }
    }

    public function down(Schema $schema): void
    {
        $productTable = $schema->getTable('product');
        
        if ($productTable->hasIndex('IDX_product_category_id')) {
            $this->addSql('DROP INDEX IDX_product_category_id ON product');
        }
        
        if ($productTable->hasIndex('IDX_product_status')) {
            $this->addSql('DROP INDEX IDX_product_status ON product');
        }
        
        if ($productTable->hasIndex('IDX_product_created_at')) {
            $this->addSql('DROP INDEX IDX_product_created_at ON product');
        }
        
        if ($productTable->hasIndex('IDX_product_name')) {
            $this->addSql('DROP INDEX IDX_product_name ON product');
        }

        $categoryTable = $schema->getTable('category');
        
        if ($categoryTable->hasIndex('IDX_category_name')) {
            $this->addSql('DROP INDEX IDX_category_name ON category');
        }
    }
}
