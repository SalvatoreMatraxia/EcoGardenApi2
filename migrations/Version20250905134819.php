<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250905134819 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE conseil_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE "user_id_seq" INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE conseil (id INT NOT NULL, content TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN conseil.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN conseil.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE conseil_month (conseil_id INT NOT NULL, month_id SMALLINT NOT NULL, PRIMARY KEY(conseil_id, month_id))');
        $this->addSql('CREATE INDEX IDX_D95D841D668A3E03 ON conseil_month (conseil_id)');
        $this->addSql('CREATE INDEX IDX_D95D841DA0CBDE4 ON conseil_month (month_id)');
        $this->addSql('CREATE TABLE month (id SMALLINT NOT NULL, name VARCHAR(20) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE "user" (id INT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, city VARCHAR(100) NOT NULL, country_code VARCHAR(2) DEFAULT \'FR\' NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('COMMENT ON COLUMN "user".created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE conseil_month ADD CONSTRAINT FK_D95D841D668A3E03 FOREIGN KEY (conseil_id) REFERENCES conseil (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE conseil_month ADD CONSTRAINT FK_D95D841DA0CBDE4 FOREIGN KEY (month_id) REFERENCES month (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE conseil_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE "user_id_seq" CASCADE');
        $this->addSql('ALTER TABLE conseil_month DROP CONSTRAINT FK_D95D841D668A3E03');
        $this->addSql('ALTER TABLE conseil_month DROP CONSTRAINT FK_D95D841DA0CBDE4');
        $this->addSql('DROP TABLE conseil');
        $this->addSql('DROP TABLE conseil_month');
        $this->addSql('DROP TABLE month');
        $this->addSql('DROP TABLE "user"');
    }
}
