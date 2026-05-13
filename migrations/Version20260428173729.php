<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260428173729 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE equipament (id INT AUTO_INCREMENT NOT NULL, numero_inventario VARCHAR(45) DEFAULT NULL, numero_serie VARCHAR(45) DEFAULT NULL, observaciones LONGTEXT DEFAULT NULL, activo TINYINT NOT NULL, marca_id INT NOT NULL, tipo_equipo_id INT NOT NULL, estado_equipo_id INT NOT NULL, user_id INT DEFAULT NULL, location_id INT DEFAULT NULL, INDEX IDX_4D34603381EF0041 (marca_id), INDEX IDX_4D346033E05544A3 (tipo_equipo_id), INDEX IDX_4D346033DC71939B (estado_equipo_id), INDEX IDX_4D346033A76ED395 (user_id), INDEX IDX_4D34603364D218E (location_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D34603381EF0041 FOREIGN KEY (marca_id) REFERENCES marca (id)');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D346033E05544A3 FOREIGN KEY (tipo_equipo_id) REFERENCES tipo_equipo (id)');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D346033DC71939B FOREIGN KEY (estado_equipo_id) REFERENCES estado_equipo (id)');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D346033A76ED395 FOREIGN KEY (user_id) REFERENCES persona (id)');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D34603364D218E FOREIGN KEY (location_id) REFERENCES location (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D34603381EF0041');
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D346033E05544A3');
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D346033DC71939B');
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D346033A76ED395');
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D34603364D218E');
        $this->addSql('DROP TABLE equipament');
    }
}
