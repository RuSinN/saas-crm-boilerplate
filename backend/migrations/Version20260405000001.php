<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260405000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add company_id (NOT NULL FK) to users table — truncates existing dev users';
    }

    public function up(Schema $schema): void
    {
        // Truncate existing dev users: they predate the company requirement
        // and have no valid company_id to assign. Re-seed with app:user:create.
        $this->addSql('TRUNCATE TABLE users CASCADE');
        $this->addSql("ALTER TABLE users ADD COLUMN company_id VARCHAR(36) NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE users ALTER COLUMN company_id DROP DEFAULT");
        $this->addSql("ALTER TABLE users ADD CONSTRAINT fk_users_company_id FOREIGN KEY (company_id) REFERENCES companies(id)");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE users DROP CONSTRAINT fk_users_company_id');
        $this->addSql('ALTER TABLE users DROP COLUMN company_id');
    }
}
