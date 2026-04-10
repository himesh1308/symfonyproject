<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260130145306 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bracelete (id INT AUTO_INCREMENT NOT NULL, product_id INT NOT NULL, length NUMERIC(10, 2) NOT NULL, braceletetype VARCHAR(255) NOT NULL, adjustable TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_C1FD81AC4584665A (product_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE bracelete ADD CONSTRAINT FK_C1FD81AC4584665A FOREIGN KEY (product_id) REFERENCES product (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bracelete DROP FOREIGN KEY FK_C1FD81AC4584665A');
        $this->addSql('DROP TABLE bracelete');
    }
}
