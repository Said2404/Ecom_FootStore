<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify it to your needs!
 */
final class Version20251208UpdateProductName extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update Adidas Predator Accuracy AG product name (remove enfant)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE product SET name = 'Adidas Predator Accuracy AG' WHERE name = 'Adidas Predator Accuracy AG enfant'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE product SET name = 'Adidas Predator Accuracy AG enfant' WHERE name = 'Adidas Predator Accuracy AG'");
    }
}
