<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Seed asignacion_historial with one entry per asset that already has
 * a persona or location assigned, representing the current (open) assignment.
 */
final class Version20260603175928 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Seed asignacion_historial from existing asset assignments';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            'INSERT INTO asignacion_historial (asset_id, persona_id, location_id, tipo_persona_id, fecha_inicio, fecha_fin, notas)
             SELECT id, persona_id, location_id, tipo_persona_id, NOW(), NULL, NULL
             FROM asset
             WHERE persona_id IS NOT NULL OR location_id IS NOT NULL'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM asignacion_historial WHERE fecha_fin IS NULL');
    }
}
