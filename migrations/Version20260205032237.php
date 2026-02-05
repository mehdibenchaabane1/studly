<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260205032237 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE action (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, type VARCHAR(50) NOT NULL, duree INT NOT NULL, lieu VARCHAR(255) DEFAULT NULL, etat VARCHAR(50) NOT NULL, priorite VARCHAR(50) NOT NULL, difficulte VARCHAR(50) NOT NULL, date_debut DATETIME DEFAULT NULL, date_fin DATETIME DEFAULT NULL, utilisateur_id INT NOT NULL, motivation_id INT DEFAULT NULL, INDEX IDX_47CC8C92FB88E14F (utilisateur_id), INDEX IDX_47CC8C928EDBCD4E (motivation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE activite (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, date DATETIME NOT NULL, duree INT NOT NULL, etat VARCHAR(50) NOT NULL, cours_id INT NOT NULL, INDEX IDX_B87555157ECF78B0 (cours_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE cours (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, reference VARCHAR(50) NOT NULL, lien_cours VARCHAR(255) DEFAULT NULL, enseignant_email VARCHAR(255) NOT NULL, semestre VARCHAR(50) NOT NULL, type VARCHAR(50) NOT NULL, difficulte VARCHAR(50) NOT NULL, coefficient DOUBLE PRECISION NOT NULL, duree INT NOT NULL, etat VARCHAR(50) NOT NULL, commentaires LONGTEXT DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE examen (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, date DATETIME NOT NULL, duree INT NOT NULL, note DOUBLE PRECISION DEFAULT NULL, cours_id INT NOT NULL, INDEX IDX_514C8FEC7ECF78B0 (cours_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE groupe (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, capacite INT NOT NULL, statut VARCHAR(50) NOT NULL, photo VARCHAR(255) DEFAULT NULL, categorie VARCHAR(255) DEFAULT NULL, code_entree VARCHAR(50) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE membre (id INT AUTO_INCREMENT NOT NULL, role VARCHAR(50) NOT NULL, participation INT DEFAULT NULL, points_gamification INT DEFAULT NULL, utilisateur_id INT NOT NULL, groupe_id INT NOT NULL, INDEX IDX_F6B4FB29FB88E14F (utilisateur_id), INDEX IDX_F6B4FB297A45358C (groupe_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE motivation (id INT AUTO_INCREMENT NOT NULL, niveau INT NOT NULL, emotion VARCHAR(50) NOT NULL, recompense VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE objectif (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, duree INT NOT NULL, priorite VARCHAR(50) NOT NULL, statut VARCHAR(50) NOT NULL, pourquoi LONGTEXT DEFAULT NULL, impact LONGTEXT DEFAULT NULL, utilisateur_id INT NOT NULL, INDEX IDX_E2F86851FB88E14F (utilisateur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE projet (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, statut VARCHAR(50) NOT NULL, ressources LONGTEXT DEFAULT NULL, avancement INT DEFAULT NULL, groupe_id INT NOT NULL, INDEX IDX_50159CA97A45358C (groupe_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE tache (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, repetition INT DEFAULT NULL, statut VARCHAR(50) NOT NULL, difficulte VARCHAR(50) NOT NULL, objectif_id INT NOT NULL, INDEX IDX_93872075157D1AD4 (objectif_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, mot_de_passe VARCHAR(255) NOT NULL, role VARCHAR(50) NOT NULL, photo_profil VARCHAR(255) DEFAULT NULL, date_inscription DATETIME NOT NULL, dernier_login DATETIME DEFAULT NULL, statut VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('ALTER TABLE action ADD CONSTRAINT FK_47CC8C92FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE action ADD CONSTRAINT FK_47CC8C928EDBCD4E FOREIGN KEY (motivation_id) REFERENCES motivation (id)');
        $this->addSql('ALTER TABLE activite ADD CONSTRAINT FK_B87555157ECF78B0 FOREIGN KEY (cours_id) REFERENCES cours (id)');
        $this->addSql('ALTER TABLE examen ADD CONSTRAINT FK_514C8FEC7ECF78B0 FOREIGN KEY (cours_id) REFERENCES cours (id)');
        $this->addSql('ALTER TABLE membre ADD CONSTRAINT FK_F6B4FB29FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE membre ADD CONSTRAINT FK_F6B4FB297A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)');
        $this->addSql('ALTER TABLE objectif ADD CONSTRAINT FK_E2F86851FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA97A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075157D1AD4 FOREIGN KEY (objectif_id) REFERENCES objectif (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action DROP FOREIGN KEY FK_47CC8C92FB88E14F');
        $this->addSql('ALTER TABLE action DROP FOREIGN KEY FK_47CC8C928EDBCD4E');
        $this->addSql('ALTER TABLE activite DROP FOREIGN KEY FK_B87555157ECF78B0');
        $this->addSql('ALTER TABLE examen DROP FOREIGN KEY FK_514C8FEC7ECF78B0');
        $this->addSql('ALTER TABLE membre DROP FOREIGN KEY FK_F6B4FB29FB88E14F');
        $this->addSql('ALTER TABLE membre DROP FOREIGN KEY FK_F6B4FB297A45358C');
        $this->addSql('ALTER TABLE objectif DROP FOREIGN KEY FK_E2F86851FB88E14F');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA97A45358C');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_93872075157D1AD4');
        $this->addSql('DROP TABLE action');
        $this->addSql('DROP TABLE activite');
        $this->addSql('DROP TABLE cours');
        $this->addSql('DROP TABLE examen');
        $this->addSql('DROP TABLE groupe');
        $this->addSql('DROP TABLE membre');
        $this->addSql('DROP TABLE motivation');
        $this->addSql('DROP TABLE objectif');
        $this->addSql('DROP TABLE projet');
        $this->addSql('DROP TABLE tache');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
