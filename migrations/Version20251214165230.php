<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251214165230 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product CHANGE name_fr name_fr VARCHAR(255) NOT NULL, CHANGE name_en name_en VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_product_name_fr TO IDX_D34A04AD25B3548');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product CHANGE name_fr name_fr VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE name_en name_en VARCHAR(255) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_d34a04ad25b3548 TO IDX_product_name_fr');
    }
}
