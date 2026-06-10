<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260520194315 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asset RENAME INDEX uniq_4d346033989d9b62 TO UNIQ_2AF5A5C989D9B62');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_4d34603381ef0041 TO IDX_2AF5A5C81EF0041');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_4d346033e05544a3 TO IDX_2AF5A5CE05544A3');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_4d346033dc71939b TO IDX_2AF5A5CDC71939B');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_4d346033f5f88db9 TO IDX_2AF5A5CF5F88DB9');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_4d34603364d218e TO IDX_2AF5A5C64D218E');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_2af5a5c81ef0041 TO IDX_4D34603381EF0041');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_2af5a5c64d218e TO IDX_4D34603364D218E');
        $this->addSql('ALTER TABLE asset RENAME INDEX uniq_2af5a5c989d9b62 TO UNIQ_4D346033989D9B62');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_2af5a5ce05544a3 TO IDX_4D346033E05544A3');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_2af5a5cdc71939b TO IDX_4D346033DC71939B');
        $this->addSql('ALTER TABLE asset RENAME INDEX idx_2af5a5cf5f88db9 TO IDX_4D346033F5F88DB9');
    }
}
