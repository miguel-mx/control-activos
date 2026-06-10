<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260603175911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE asignacion_historial (id INT AUTO_INCREMENT NOT NULL, fecha_inicio DATETIME NOT NULL, fecha_fin DATETIME DEFAULT NULL, notas LONGTEXT DEFAULT NULL, asset_id INT NOT NULL, persona_id INT DEFAULT NULL, location_id INT DEFAULT NULL, tipo_persona_id INT DEFAULT NULL, INDEX IDX_99AA92AC5DA1941 (asset_id), INDEX IDX_99AA92ACF5F88DB9 (persona_id), INDEX IDX_99AA92AC64D218E (location_id), INDEX IDX_99AA92AC647E8F91 (tipo_persona_id), INDEX idx_historial_asset_fechafin (asset_id, fecha_fin), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE asignacion_historial ADD CONSTRAINT FK_99AA92AC5DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE asignacion_historial ADD CONSTRAINT FK_99AA92ACF5F88DB9 FOREIGN KEY (persona_id) REFERENCES persona (id)');
        $this->addSql('ALTER TABLE asignacion_historial ADD CONSTRAINT FK_99AA92AC64D218E FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('ALTER TABLE asignacion_historial ADD CONSTRAINT FK_99AA92AC647E8F91 FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asignacion_historial DROP FOREIGN KEY FK_99AA92AC5DA1941');
        $this->addSql('ALTER TABLE asignacion_historial DROP FOREIGN KEY FK_99AA92ACF5F88DB9');
        $this->addSql('ALTER TABLE asignacion_historial DROP FOREIGN KEY FK_99AA92AC64D218E');
        $this->addSql('ALTER TABLE asignacion_historial DROP FOREIGN KEY FK_99AA92AC647E8F91');
        $this->addSql('DROP TABLE asignacion_historial');
    }
}
