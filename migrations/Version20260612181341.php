<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260612181341 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE mantenimiento (id INT AUTO_INCREMENT NOT NULL, problema LONGTEXT NOT NULL, solucion LONGTEXT DEFAULT NULL, proveedor VARCHAR(150) DEFAULT NULL, costo NUMERIC(10, 2) DEFAULT NULL, notas LONGTEXT DEFAULT NULL, fecha_inicio DATE NOT NULL, fecha_fin DATE DEFAULT NULL, asset_id INT NOT NULL, tipo_mantenimiento_id INT NOT NULL, estado_anterior_id INT DEFAULT NULL, INDEX IDX_3D4013D55DA1941 (asset_id), INDEX IDX_3D4013D55FECDDCF (tipo_mantenimiento_id), INDEX IDX_3D4013D52DE312B8 (estado_anterior_id), INDEX idx_mantenimiento_asset_fechafin (asset_id, fecha_fin), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE mantenimiento ADD CONSTRAINT FK_3D4013D55DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE mantenimiento ADD CONSTRAINT FK_3D4013D55FECDDCF FOREIGN KEY (tipo_mantenimiento_id) REFERENCES tipo_mantenimiento (id)');
        $this->addSql('ALTER TABLE mantenimiento ADD CONSTRAINT FK_3D4013D52DE312B8 FOREIGN KEY (estado_anterior_id) REFERENCES estado_equipo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE mantenimiento DROP FOREIGN KEY FK_3D4013D55DA1941');
        $this->addSql('ALTER TABLE mantenimiento DROP FOREIGN KEY FK_3D4013D55FECDDCF');
        $this->addSql('ALTER TABLE mantenimiento DROP FOREIGN KEY FK_3D4013D52DE312B8');
        $this->addSql('DROP TABLE mantenimiento');
    }
}
