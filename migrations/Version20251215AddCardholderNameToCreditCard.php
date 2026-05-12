<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251215AddCardholderNameToCreditCard extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add cardholder_name field to credit_card table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE credit_card ADD cardholder_name VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE credit_card DROP cardholder_name');
    }
}
