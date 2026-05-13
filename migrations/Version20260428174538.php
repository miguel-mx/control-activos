<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260428174538 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE persona ADD tipo_persona_id INT NOT NULL');
        $this->addSql('ALTER TABLE persona ADD CONSTRAINT FK_8D93D649647E8F91 FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id)');
        $this->addSql('CREATE INDEX IDX_8D93D649647E8F91 ON persona (tipo_persona_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE persona DROP FOREIGN KEY FK_8D93D649647E8F91');
        $this->addSql('DROP INDEX IDX_8D93D649647E8F91 ON persona');
        $this->addSql('ALTER TABLE persona DROP tipo_persona_id');
    }
}
