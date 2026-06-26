<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260626003608 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add registrado_por_id to asignacion_historial; initialize existing rows with user id=5 (Miguel)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE asignacion_historial ADD registrado_por_id INT DEFAULT NULL');
        $this->addSql(<<<'SQL'
            ALTER TABLE
              asignacion_historial
            ADD
              CONSTRAINT FK_99AA92ACEC7D893C FOREIGN KEY (registrado_por_id) REFERENCES system_user (id) ON DELETE
            SET
              NULL
        SQL);
        $this->addSql('CREATE INDEX IDX_99AA92ACEC7D893C ON asignacion_historial (registrado_por_id)');
        $this->addSql('UPDATE asignacion_historial SET registrado_por_id = 5');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asignacion_historial DROP FOREIGN KEY FK_99AA92ACEC7D893C');
        $this->addSql('DROP INDEX IDX_99AA92ACEC7D893C ON asignacion_historial');
        $this->addSql('ALTER TABLE asignacion_historial DROP registrado_por_id');
    }
}
