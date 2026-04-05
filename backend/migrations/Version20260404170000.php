<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260404170000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create contacts table with FK to customers';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE contacts (id VARCHAR(36) NOT NULL, customer_id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(180) DEFAULT NULL, phone VARCHAR(50) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_33401573B6B5FBE ON contacts (customer_id)');
        $this->addSql('COMMENT ON COLUMN contacts.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN contacts.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE contacts ADD CONSTRAINT FK_33401573B6B5FBE FOREIGN KEY (customer_id) REFERENCES customers (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contacts DROP CONSTRAINT FK_33401573B6B5FBE');
        $this->addSql('DROP TABLE contacts');
    }
}
