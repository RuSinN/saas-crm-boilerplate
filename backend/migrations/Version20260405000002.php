<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260405000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add company_id to customers and contacts tables (FK to companies)';
    }

    public function up(Schema $schema): void
    {
        // Truncate all pre-company data. CASCADE removes contacts via FK.
        $this->addSql('TRUNCATE TABLE customers CASCADE');

        // customers — company_id NOT NULL FK to companies
        $this->addSql("ALTER TABLE customers ADD COLUMN company_id VARCHAR(36) NOT NULL DEFAULT ''");
        $this->addSql('ALTER TABLE customers ALTER COLUMN company_id DROP DEFAULT');
        $this->addSql('ALTER TABLE customers ADD CONSTRAINT fk_customers_company_id FOREIGN KEY (company_id) REFERENCES companies(id)');

        // contacts — company_id NOT NULL FK to companies
        // (contacts was already cleared by CASCADE above)
        $this->addSql("ALTER TABLE contacts ADD COLUMN company_id VARCHAR(36) NOT NULL DEFAULT ''");
        $this->addSql('ALTER TABLE contacts ALTER COLUMN company_id DROP DEFAULT');
        $this->addSql('ALTER TABLE contacts ADD CONSTRAINT fk_contacts_company_id FOREIGN KEY (company_id) REFERENCES companies(id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contacts DROP CONSTRAINT fk_contacts_company_id');
        $this->addSql('ALTER TABLE contacts DROP COLUMN company_id');
        $this->addSql('ALTER TABLE customers DROP CONSTRAINT fk_customers_company_id');
        $this->addSql('ALTER TABLE customers DROP COLUMN company_id');
    }
}
