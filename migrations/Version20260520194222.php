<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260520194222 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename equipament table to asset; rename FK columns equipament_id → asset_id in detail tables';
    }

    public function up(Schema $schema): void
    {
        // Rename main table
        $this->addSql('RENAME TABLE equipament TO asset');

        // computer_detail: rename FK column and update constraint
        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY `FK_F143E24D42501A6`');
        $this->addSql('DROP INDEX UNIQ_F143E24D42501A6 ON computer_detail');
        $this->addSql('ALTER TABLE computer_detail CHANGE equipament_id asset_id INT NOT NULL');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT FK_F143E24D5DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F143E24D5DA1941 ON computer_detail (asset_id)');

        // printer_detail: rename FK column and update constraint
        $this->addSql('ALTER TABLE printer_detail DROP FOREIGN KEY `FK_1B5FD86042501A6`');
        $this->addSql('DROP INDEX UNIQ_1B5FD86042501A6 ON printer_detail');
        $this->addSql('ALTER TABLE printer_detail CHANGE equipament_id asset_id INT NOT NULL');
        $this->addSql('ALTER TABLE printer_detail ADD CONSTRAINT FK_1B5FD8605DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1B5FD8605DA1941 ON printer_detail (asset_id)');

        // server_detail: rename FK column and update constraint
        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY `FK_577A465542501A6`');
        $this->addSql('DROP INDEX UNIQ_577A465542501A6 ON server_detail');
        $this->addSql('ALTER TABLE server_detail CHANGE equipament_id asset_id INT NOT NULL');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT FK_577A46555DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_577A46555DA1941 ON server_detail (asset_id)');

        // tablet_detail: rename FK column and update constraint
        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY `FK_711AA71F42501A6`');
        $this->addSql('DROP INDEX UNIQ_711AA71F42501A6 ON tablet_detail');
        $this->addSql('ALTER TABLE tablet_detail CHANGE equipament_id asset_id INT NOT NULL');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT FK_711AA71F5DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_711AA71F5DA1941 ON tablet_detail (asset_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('RENAME TABLE asset TO equipament');

        $this->addSql('ALTER TABLE computer_detail DROP FOREIGN KEY FK_F143E24D5DA1941');
        $this->addSql('DROP INDEX UNIQ_F143E24D5DA1941 ON computer_detail');
        $this->addSql('ALTER TABLE computer_detail CHANGE asset_id equipament_id INT NOT NULL');
        $this->addSql('ALTER TABLE computer_detail ADD CONSTRAINT `FK_F143E24D42501A6` FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F143E24D42501A6 ON computer_detail (equipament_id)');

        $this->addSql('ALTER TABLE printer_detail DROP FOREIGN KEY FK_1B5FD8605DA1941');
        $this->addSql('DROP INDEX UNIQ_1B5FD8605DA1941 ON printer_detail');
        $this->addSql('ALTER TABLE printer_detail CHANGE asset_id equipament_id INT NOT NULL');
        $this->addSql('ALTER TABLE printer_detail ADD CONSTRAINT `FK_1B5FD86042501A6` FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1B5FD86042501A6 ON printer_detail (equipament_id)');

        $this->addSql('ALTER TABLE server_detail DROP FOREIGN KEY FK_577A46555DA1941');
        $this->addSql('DROP INDEX UNIQ_577A46555DA1941 ON server_detail');
        $this->addSql('ALTER TABLE server_detail CHANGE asset_id equipament_id INT NOT NULL');
        $this->addSql('ALTER TABLE server_detail ADD CONSTRAINT `FK_577A465542501A6` FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_577A465542501A6 ON server_detail (equipament_id)');

        $this->addSql('ALTER TABLE tablet_detail DROP FOREIGN KEY FK_711AA71F5DA1941');
        $this->addSql('DROP INDEX UNIQ_711AA71F5DA1941 ON tablet_detail');
        $this->addSql('ALTER TABLE tablet_detail CHANGE asset_id equipament_id INT NOT NULL');
        $this->addSql('ALTER TABLE tablet_detail ADD CONSTRAINT `FK_711AA71F42501A6` FOREIGN KEY (equipament_id) REFERENCES equipament (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_711AA71F42501A6 ON tablet_detail (equipament_id)');
    }
}
