<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260528192920 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Move tipo_persona from persona to asset, copying existing values';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE asset ADD tipo_persona_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE asset ADD CONSTRAINT FK_2AF5A5C647E8F91 FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id)');
        $this->addSql('CREATE INDEX IDX_2AF5A5C647E8F91 ON asset (tipo_persona_id)');

        // Copiar tipo_persona de la persona al equipo asignado
        $this->addSql('UPDATE asset a JOIN persona p ON a.persona_id = p.id SET a.tipo_persona_id = p.tipo_persona_id WHERE p.tipo_persona_id IS NOT NULL');

        $this->addSql('ALTER TABLE persona DROP FOREIGN KEY `FK_51E5B69B647E8F91`');
        $this->addSql('DROP INDEX IDX_51E5B69B647E8F91 ON persona');
        $this->addSql('ALTER TABLE persona DROP tipo_persona_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asset DROP FOREIGN KEY FK_2AF5A5C647E8F91');
        $this->addSql('DROP INDEX IDX_2AF5A5C647E8F91 ON asset');
        $this->addSql('ALTER TABLE asset DROP tipo_persona_id');
        $this->addSql('ALTER TABLE persona ADD tipo_persona_id INT NOT NULL');
        $this->addSql('ALTER TABLE persona ADD CONSTRAINT `FK_51E5B69B647E8F91` FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_51E5B69B647E8F91 ON persona (tipo_persona_id)');
    }
}
