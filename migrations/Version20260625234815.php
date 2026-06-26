<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260625234815 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace levantamiento_detalle with levantamiento_escaneo';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE levantamiento_detalle DROP FOREIGN KEY FK_D3493AA5351990AE');
        $this->addSql('ALTER TABLE levantamiento_detalle DROP FOREIGN KEY FK_D3493AA55DA1941');
        $this->addSql('ALTER TABLE levantamiento_detalle DROP FOREIGN KEY FK_D3493AA5EC7D893C');
        $this->addSql('DROP TABLE levantamiento_detalle');

        $this->addSql('CREATE TABLE levantamiento_escaneo (id INT AUTO_INCREMENT NOT NULL, numero_inventario VARCHAR(45) NOT NULL, tipo VARCHAR(20) NOT NULL, registrado_en DATETIME NOT NULL, levantamiento_ubicacion_id INT NOT NULL, asset_id INT DEFAULT NULL, registrado_por_id INT NOT NULL, INDEX IDX_ESC_UB (levantamiento_ubicacion_id), INDEX IDX_ESC_ASSET (asset_id), INDEX IDX_ESC_USER (registrado_por_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_UB FOREIGN KEY (levantamiento_ubicacion_id) REFERENCES levantamiento_ubicacion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_ASSET FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('ALTER TABLE levantamiento_escaneo ADD CONSTRAINT FK_ESC_USER FOREIGN KEY (registrado_por_id) REFERENCES system_user (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_UB');
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_ASSET');
        $this->addSql('ALTER TABLE levantamiento_escaneo DROP FOREIGN KEY FK_ESC_USER');
        $this->addSql('DROP TABLE levantamiento_escaneo');

        $this->addSql('CREATE TABLE levantamiento_detalle (id INT AUTO_INCREMENT NOT NULL, numero_inventario VARCHAR(45) NOT NULL, tipo VARCHAR(20) NOT NULL, registrado_en DATETIME NOT NULL, levantamiento_ubicacion_id INT NOT NULL, asset_id INT DEFAULT NULL, registrado_por_id INT NOT NULL, INDEX IDX_D3493AA5351990AE (levantamiento_ubicacion_id), INDEX IDX_D3493AA55DA1941 (asset_id), INDEX IDX_D3493AA5EC7D893C (registrado_por_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE levantamiento_detalle ADD CONSTRAINT FK_D3493AA5351990AE FOREIGN KEY (levantamiento_ubicacion_id) REFERENCES levantamiento_ubicacion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE levantamiento_detalle ADD CONSTRAINT FK_D3493AA55DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('ALTER TABLE levantamiento_detalle ADD CONSTRAINT FK_D3493AA5EC7D893C FOREIGN KEY (registrado_por_id) REFERENCES system_user (id)');
    }
}
