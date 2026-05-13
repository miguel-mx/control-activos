<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260430165650 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE equipament ADD slug VARCHAR(128) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4D346033989D9B62 ON equipament (slug)');
        $this->addSql('ALTER TABLE estado_equipo ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_97253BBD989D9B62 ON estado_equipo (slug)');
        $this->addSql('ALTER TABLE location ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5E9E89CB989D9B62 ON location (slug)');
        $this->addSql('ALTER TABLE marca ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_70A0113989D9B62 ON marca (slug)');
        $this->addSql('ALTER TABLE tipo_equipo ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5125A513989D9B62 ON tipo_equipo (slug)');
        $this->addSql('ALTER TABLE tipo_mantenimiento ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_3DF3408B989D9B62 ON tipo_mantenimiento (slug)');
        $this->addSql('ALTER TABLE tipo_persona ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_421C973B989D9B62 ON tipo_persona (slug)');
        $this->addSql('ALTER TABLE persona ADD slug VARCHAR(128) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649989D9B62 ON persona (slug)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_4D346033989D9B62 ON equipament');
        $this->addSql('ALTER TABLE equipament DROP slug');
        $this->addSql('DROP INDEX UNIQ_97253BBD989D9B62 ON estado_equipo');
        $this->addSql('ALTER TABLE estado_equipo DROP slug');
        $this->addSql('DROP INDEX UNIQ_5E9E89CB989D9B62 ON location');
        $this->addSql('ALTER TABLE location DROP slug');
        $this->addSql('DROP INDEX UNIQ_70A0113989D9B62 ON marca');
        $this->addSql('ALTER TABLE marca DROP slug');
        $this->addSql('DROP INDEX UNIQ_5125A513989D9B62 ON tipo_equipo');
        $this->addSql('ALTER TABLE tipo_equipo DROP slug');
        $this->addSql('DROP INDEX UNIQ_3DF3408B989D9B62 ON tipo_mantenimiento');
        $this->addSql('ALTER TABLE tipo_mantenimiento DROP slug');
        $this->addSql('DROP INDEX UNIQ_421C973B989D9B62 ON tipo_persona');
        $this->addSql('ALTER TABLE tipo_persona DROP slug');
        $this->addSql('DROP INDEX UNIQ_8D93D649989D9B62 ON persona');
        $this->addSql('ALTER TABLE persona DROP slug');
    }
}
