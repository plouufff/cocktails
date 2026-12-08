<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261207220755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add variants to Cocktail';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE cocktail_variant (cocktail_id INT NOT NULL, variant_id INT NOT NULL, PRIMARY KEY (cocktail_id, variant_id))');
        $this->addSql('CREATE INDEX IDX_32981491CD6F76C6 ON cocktail_variant (cocktail_id)');
        $this->addSql('CREATE INDEX IDX_329814913B69A9AF ON cocktail_variant (variant_id)');
        $this->addSql('ALTER TABLE cocktail_variant ADD CONSTRAINT FK_32981491CD6F76C6 FOREIGN KEY (cocktail_id) REFERENCES cocktail (id) NOT DEFERRABLE');
        $this->addSql('ALTER TABLE cocktail_variant ADD CONSTRAINT FK_329814913B69A9AF FOREIGN KEY (variant_id) REFERENCES cocktail (id) NOT DEFERRABLE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cocktail_variant DROP CONSTRAINT FK_32981491CD6F76C6');
        $this->addSql('ALTER TABLE cocktail_variant DROP CONSTRAINT FK_329814913B69A9AF');
        $this->addSql('DROP TABLE cocktail_variant');
    }
}
