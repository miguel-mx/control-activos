<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260430173245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE persona (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, apellidos VARCHAR(100) NOT NULL, slug VARCHAR(128) NOT NULL, cargo VARCHAR(100) DEFAULT NULL, activo TINYINT NOT NULL, tipo_persona_id INT NOT NULL, UNIQUE INDEX UNIQ_51E5B69B989D9B62 (slug), INDEX IDX_51E5B69B647E8F91 (tipo_persona_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE persona ADD CONSTRAINT FK_51E5B69B647E8F91 FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id)');
        $this->addSql('DROP INDEX IDX_4D346033A76ED395 ON equipament');
        $this->addSql('ALTER TABLE equipament CHANGE user_id persona_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT FK_4D346033F5F88DB9 FOREIGN KEY (persona_id) REFERENCES persona (id)');
        $this->addSql('CREATE INDEX IDX_4D346033F5F88DB9 ON equipament (persona_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, apellidos VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, cargo VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, activo TINYINT NOT NULL, tipo_persona_id INT NOT NULL, slug VARCHAR(128) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, INDEX IDX_8D93D649647E8F91 (tipo_persona_id), UNIQUE INDEX UNIQ_8D93D649989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT `FK_8D93D649647E8F91` FOREIGN KEY (tipo_persona_id) REFERENCES tipo_persona (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE persona DROP FOREIGN KEY FK_51E5B69B647E8F91');
        $this->addSql('DROP TABLE persona');
        $this->addSql('ALTER TABLE equipament DROP FOREIGN KEY FK_4D346033F5F88DB9');
        $this->addSql('DROP INDEX IDX_4D346033F5F88DB9 ON equipament');
        $this->addSql('ALTER TABLE equipament CHANGE persona_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE equipament ADD CONSTRAINT `FK_4D346033A76ED395` FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_4D346033A76ED395 ON equipament (user_id)');
    }
}
