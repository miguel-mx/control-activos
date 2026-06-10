<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260520192427 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE computer_detail (id INT AUTO_INCREMENT NOT NULL, nucleos_cpu INT DEFAULT NULL, frecuencia_cpu_ghz NUMERIC(4, 2) DEFAULT NULL, ram_gb INT DEFAULT NULL, disco_capacidad_gb INT DEFAULT NULL, tipo_disco VARCHAR(255) DEFAULT NULL, factor_formato VARCHAR(255) DEFAULT NULL, direccion_mac VARCHAR(17) DEFAULT NULL, ip VARCHAR(45) DEFAULT NULL, equipament_id INT NOT NULL, procesador_id INT DEFAULT NULL, sistema_operativo_id INT DEFAULT NULL, version_so_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_F143E24D42501A6 (equipament_id), INDEX IDX_F143E24D4DD634CC (procesador_id), INDEX IDX_F143E24DC616A017 (sistema_operativo_id), INDEX IDX_F143E24D85C94270 (version_so_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE modelo_procesador (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, fabricante VARCHAR(255) NOT NULL, categoria VARCHAR(255) NOT NULL, activo TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE printer_detail (id INT AUTO_INCREMENT NOT NULL, tecnologia VARCHAR(255) DEFAULT NULL, es_color TINYINT NOT NULL, duplex TINYINT NOT NULL, red_enabled TINYINT NOT NULL, wifi_enabled TINYINT NOT NULL, modelo_cartucho VARCHAR(100) DEFAULT NULL, equipament_id INT NOT NULL, UNIQUE INDEX UNIQ_1B5FD86042501A6 (equipament_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE server_detail (id INT AUTO_INCREMENT NOT NULL, cantidad_procesadores INT DEFAULT NULL, nucleos_por_procesador INT DEFAULT NULL, ram_gb INT DEFAULT NULL, configuracion_disco VARCHAR(50) DEFAULT NULL, capacidad_total_disco_gb INT DEFAULT NULL, factor_formato VARCHAR(255) DEFAULT NULL, unidades_rack INT DEFAULT NULL, ip VARCHAR(45) DEFAULT NULL, ip_gestion VARCHAR(45) DEFAULT NULL, equipament_id INT NOT NULL, procesador_id INT DEFAULT NULL, sistema_operativo_id INT DEFAULT NULL, version_so_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_577A465542501A6 (equipament_id), INDEX IDX_577A46554DD634CC (procesador_id), INDEX IDX_577A4655C616A017 (sistema_operativo_id), INDEX IDX_577A465585C94270 (version_so_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sistema_operativo (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(50) NOT NULL, slug VARCHAR(128) NOT NULL, activo TINYINT NOT NULL, UNIQUE INDEX UNIQ_91F2D043989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tablet_detail (id INT AUTO_INCREMENT NOT NULL, ram_gb INT DEFAULT NULL, almacenamiento_gb INT DEFAULT NULL, tamano_pantalla_inches NUMERIC(4, 1) DEFAULT NULL, equipament_id INT NOT NULL, procesador_id INT DEFAULT NULL, sistema_operativo_id INT DEFAULT NULL, version_so_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_711AA71F42501A6 (equipament_id), INDEX IDX_711AA71F4DD634CC (procesador_id), INDEX IDX_711AA71FC616A017 (sistema_operativo_id), INDEX IDX_711AA71F85C94270 (version_so_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE version_so (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(50) NOT NULL, activo TINYINT NOT NULL, sistema_operativo_id INT NOT NULL, INDEX IDX_6C430456C616A017 (sistema_operativo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT FK_F143E24D42501A6 FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT FK_F143E24D4DD634CC FOREIGN KEY (procesador_id) REFERENCES modelo_procesador (id)');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT FK_F143E24DC616A017 FOREIGN KEY (sistema_operativo_id) REFERENCES sistema_operativo (id)');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT FK_F143E24D85C94270 FOREIGN KEY (version_so_id) REFERENCES version_so (id)');
        $this->addSql('ALTER TABLE printer_detail ADD CONSTRAINT FK_1B5FD86042501A6 FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT FK_577A465542501A6 FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT FK_577A46554DD634CC FOREIGN KEY (procesador_id) REFERENCES modelo_procesador (id)');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT FK_577A4655C616A017 FOREIGN KEY (sistema_operativo_id) REFERENCES sistema_operativo (id)');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT FK_577A465585C94270 FOREIGN KEY (version_so_id) REFERENCES version_so (id)');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT FK_711AA71F42501A6 FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT FK_711AA71F4DD634CC FOREIGN KEY (procesador_id) REFERENCES modelo_procesador (id)');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT FK_711AA71FC616A017 FOREIGN KEY (sistema_operativo_id) REFERENCES sistema_operativo (id)');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT FK_711AA71F85C94270 FOREIGN KEY (version_so_id) REFERENCES version_so (id)');
        $this->addSql('ALTER TABLE version_so ADD CONSTRAINT FK_6C430456C616A017 FOREIGN KEY (sistema_operativo_id) REFERENCES sistema_operativo (id)');
        $this->addSql('ALTER TABLE equipament ADD fecha_compra DATE DEFAULT NULL, ADD fecha_vencimiento_garantia DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE tipo_equipo ADD categoria_activo VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY FK_F143E24D42501A6');
        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY FK_F143E24D4DD634CC');
        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY FK_F143E24DC616A017');
        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY FK_F143E24D85C94270');
        $this->addSql('ALTER TABLE printer_detail DROP FOREIGN KEY FK_1B5FD86042501A6');
        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY FK_577A465542501A6');
        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY FK_577A46554DD634CC');
        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY FK_577A4655C616A017');
        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY FK_577A465585C94270');
        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY FK_711AA71F42501A6');
        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY FK_711AA71F4DD634CC');
        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY FK_711AA71FC616A017');
        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY FK_711AA71F85C94270');
        $this->addSql('ALTER TABLE version_so DROP FOREIGN KEY FK_6C430456C616A017');
        $this->addSql('DROP TABLE computer_detail');
        $this->addSql('DROP TABLE modelo_procesador');
        $this->addSql('DROP TABLE printer_detail');
        $this->addSql('DROP TABLE server_detail');
        $this->addSql('DROP TABLE sistema_operativo');
        $this->addSql('DROP TABLE tablet_detail');
        $this->addSql('DROP TABLE version_so');
        $this->addSql('ALTER TABLE equipament DROP fecha_compra, DROP fecha_vencimiento_garantia');
        $this->addSql('ALTER TABLE tipo_equipo DROP categoria_activo');
    }
}
