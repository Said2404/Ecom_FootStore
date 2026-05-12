<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207175332 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE product_size (product_id INT NOT NULL, size_id INT NOT NULL, INDEX IDX_7A2806CB4584665A (product_id), INDEX IDX_7A2806CB498DA827 (size_id), PRIMARY KEY(product_id, size_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `size` (id INT AUTO_INCREMENT NOT NULL, size VARCHAR(50) NOT NULL, type VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE product_size ADD CONSTRAINT FK_7A2806CB4584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE product_size ADD CONSTRAINT FK_7A2806CB498DA827 FOREIGN KEY (size_id) REFERENCES `size` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE category RENAME INDEX idx_category_name TO IDX_64C19C15E237E06');
        $this->addSql('ALTER TABLE credit_card CHANGE is_default is_default TINYINT(1) DEFAULT NULL');
        $this->addSql('DROP INDEX IDX_product_category_id ON product');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_product_status TO IDX_D34A04AD7B00651C');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_product_created_at TO IDX_D34A04AD8B8E8428');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_product_name TO IDX_D34A04AD5E237E06');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product_size DROP FOREIGN KEY FK_7A2806CB4584665A');
        $this->addSql('ALTER TABLE product_size DROP FOREIGN KEY FK_7A2806CB498DA827');
        $this->addSql('DROP TABLE product_size');
        $this->addSql('DROP TABLE `size`');
        $this->addSql('ALTER TABLE category RENAME INDEX idx_64c19c15e237e06 TO IDX_category_name');
        $this->addSql('ALTER TABLE credit_card CHANGE is_default is_default TINYINT(1) DEFAULT 0');
        $this->addSql('CREATE INDEX IDX_product_category_id ON product (category_id)');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_d34a04ad5e237e06 TO IDX_product_name');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_d34a04ad8b8e8428 TO IDX_product_created_at');
        $this->addSql('ALTER TABLE product RENAME INDEX idx_d34a04ad7b00651c TO IDX_product_status');
    }
}
