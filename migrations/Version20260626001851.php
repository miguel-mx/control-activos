<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260626001851 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename levantamiento_escaneo indexes to match Doctrine conventions';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX idx_esc_ub TO IDX_40E21D3C351990AE');
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX idx_esc_asset TO IDX_40E21D3C5DA1941');
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX idx_esc_user TO IDX_40E21D3CEC7D893C');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX IDX_40E21D3C351990AE TO idx_esc_ub');
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX IDX_40E21D3C5DA1941 TO idx_esc_asset');
        $this->addSql('ALTER TABLE levantamiento_escaneo RENAME INDEX IDX_40E21D3CEC7D893C TO idx_esc_user');
    }
}
