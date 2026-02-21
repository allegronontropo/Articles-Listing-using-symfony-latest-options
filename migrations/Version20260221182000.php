<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260221182000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add authors and comments entities and relate articles to authors';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE authors (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(180) NOT NULL, UNIQUE INDEX UNIQ_9F8B8A2392FC23A8 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE comments (id INT AUTO_INCREMENT NOT NULL, article_id INT NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_5F9E962A7294869C (article_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE article ADD author_id INT NOT NULL, ADD INDEX IDX_23A0E661F675F31B (author_id)');
        $this->addSql('ALTER TABLE article ADD CONSTRAINT FK_23A0E661F675F31B FOREIGN KEY (author_id) REFERENCES authors (id)');
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962A7294869C FOREIGN KEY (article_id) REFERENCES article (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962A7294869C');
        $this->addSql('ALTER TABLE article DROP FOREIGN KEY FK_23A0E661F675F31B');
        $this->addSql('DROP TABLE comments');
        $this->addSql('DROP TABLE authors');
        $this->addSql('ALTER TABLE article DROP INDEX IDX_23A0E661F675F31B, DROP author_id');
    }
}

