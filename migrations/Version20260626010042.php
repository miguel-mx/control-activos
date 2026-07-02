<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260626010042 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE actividad_log (
              id INT AUTO_INCREMENT NOT NULL,
              accion VARCHAR(30) NOT NULL,
              entidad VARCHAR(60) NOT NULL,
              entidad_id INT DEFAULT NULL,
              entidad_slug VARCHAR(255) DEFAULT NULL,
              descripcion VARCHAR(255) NOT NULL,
              ip VARCHAR(45) DEFAULT NULL,
              fecha DATETIME NOT NULL,
              usuario_id INT DEFAULT NULL,
              INDEX IDX_9F3A3F02DB38439E (usuario_id),
              INDEX idx_actividad_fecha (fecha),
              PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
              actividad_log
            ADD
              CONSTRAINT FK_9F3A3F02DB38439E FOREIGN KEY (usuario_id) REFERENCES system_user (id) ON DELETE
            SET
              NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE actividad_log DROP FOREIGN KEY FK_9F3A3F02DB38439E');
        $this->addSql('DROP TABLE actividad_log');
    }
}
