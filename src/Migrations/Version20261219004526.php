<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261219004526 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE intervention (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, description VARCHAR(255) NOT NULL, statut VARCHAR(20) NOT NULL, date_depot DATETIME NOT NULL, machine_id INTEGER NOT NULL, CONSTRAINT FK_D11814ABF6B75B26 FOREIGN KEY (machine_id) REFERENCES machine (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_D11814ABF6B75B26 ON intervention (machine_id)');
        $this->addSql('CREATE TABLE intervention_piece (intervention_id INTEGER NOT NULL, piece_id INTEGER NOT NULL, PRIMARY KEY (intervention_id, piece_id), CONSTRAINT FK_31AF17A78EAE3863 FOREIGN KEY (intervention_id) REFERENCES intervention (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_31AF17A7C40FCFA8 FOREIGN KEY (piece_id) REFERENCES piece (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_31AF17A78EAE3863 ON intervention_piece (intervention_id)');
        $this->addSql('CREATE INDEX IDX_31AF17A7C40FCFA8 ON intervention_piece (piece_id)');
        $this->addSql('CREATE TABLE machine (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, serie VARCHAR(20) NOT NULL, marque VARCHAR(100) NOT NULL, personne_id INTEGER NOT NULL, CONSTRAINT FK_1505DF84A21BD112 FOREIGN KEY (personne_id) REFERENCES personne (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1505DF84AA3A9334 ON machine (serie)');
        $this->addSql('CREATE INDEX IDX_1505DF84A21BD112 ON machine (personne_id)');
        $this->addSql('CREATE TABLE personne (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL)');
        $this->addSql('CREATE TABLE piece (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON user (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE intervention');
        $this->addSql('DROP TABLE intervention_piece');
        $this->addSql('DROP TABLE machine');
        $this->addSql('DROP TABLE personne');
        $this->addSql('DROP TABLE piece');
        $this->addSql('DROP TABLE user');
    }
}
