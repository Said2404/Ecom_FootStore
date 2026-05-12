<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify your needs!
 */
final class Version20251214AddMultilingualDescriptions extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add multilingual descriptions (FR/EN) to product table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product ADD description_fr LONGTEXT NOT NULL, ADD description_en LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product DROP description_fr, DROP description_en');
    }
}
