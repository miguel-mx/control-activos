<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260623182436 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create levantamiento, levantamiento_ubicacion, levantamiento_escaneo tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE levantamiento (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, slug VARCHAR(180) NOT NULL, descripcion LONGTEXT DEFAULT NULL, fecha_inicio DATETIME NOT NULL, fecha_cierre DATETIME DEFAULT NULL, estado VARCHAR(20) NOT NULL, creado_en DATETIME NOT NULL, creado_por_id INT NOT NULL, UNIQUE INDEX UNIQ_6AA36354989D9B62 (slug), INDEX IDX_6AA36354FE35D8C4 (creado_por_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE levantamiento_ubicacion (id INT AUTO_INCREMENT NOT NULL, estado VARCHAR(20) NOT NULL, iniciado_en DATETIME DEFAULT NULL, cerrado_en DATETIME DEFAULT NULL, levantamiento_id INT NOT NULL, location_id INT NOT NULL, responsable_id INT DEFAULT NULL, INDEX IDX_4F9C4532CFB8900 (levantamiento_id), INDEX IDX_4F9C453264D218E (location_id), INDEX IDX_4F9C453253C59D72 (responsable_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE levantamiento_escaneo (id INT AUTO_INCREMENT NOT NULL, numero_inventario VARCHAR(45) NOT NULL, tipo VARCHAR(20) NOT NULL, registrado_en DATETIME NOT NULL, levantamiento_ubicacion_id INT NOT NULL, asset_id INT DEFAULT NULL, registrado_por_id INT NOT NULL, INDEX IDX_ESC_UB (levantamiento_ubicacion_id), INDEX IDX_ESC_ASSET (asset_id), INDEX IDX_ESC_USER (registrado_por_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE levantamiento ADD CONSTRAINT FK_6AA36354FE35D8C4 FOREIGN KEY (creado_por_id) REFERENCES system_user (id)');
        $this->addSql('ALTER TABLE levantamiento_ubicacion ADD CONSTRAINT FK_4F9C4532CFB8900 FOREIGN KEY (levantamiento_id) REFERENCES levantamiento (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE levantamiento_ubicacion ADD CONSTRAINT FK_4F9C453264D218E FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('ALTER TABLE levantamiento_ubicacion ADD CONSTRAINT FK_4F9C453253C59D72 FOREIGN KEY (responsable_id) REFERENCES system_user (id)');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_UB FOREIGN KEY (levantamiento_ubicacion_id) REFERENCES levantamiento_ubicacion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_ASSET FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_USER FOREIGN KEY (registrado_por_id) REFERENCES system_user (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE levantamiento DROP FOREIGN KEY FK_6AA36354FE35D8C4');
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_UB');
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_ASSET');
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_USER');
        $this->addSql('ALTER TABLE levantamiento_ubicacion DROP FOREIGN KEY FK_4F9C4532CFB8900');
        $this->addSql('ALTER TABLE levantamiento_ubicacion DROP FOREIGN KEY FK_4F9C453264D218E');
        $this->addSql('ALTER TABLE levantamiento_ubicacion DROP FOREIGN KEY FK_4F9C453253C59D72');
        $this->addSql('DROP TABLE levantamiento');
        $this->addSql('DROP TABLE levantamiento_ubicacion');
        $this->addSql('DROP TABLE levantamiento_escaneo');
    }
}
