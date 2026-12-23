<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Field notes keep their whole text: field_note.text was varchar(255), so a longer note
 * (field notes upload on the website or via OKAPI) was refused in strict SQL mode or cut.
 * It now has the type of cache_logs.text, the log the draft becomes.
 */
final class Version20261223140000 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE field_note MODIFY `text` LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('UPDATE field_note SET `text` = LEFT(`text`, 255) WHERE CHAR_LENGTH(`text`) > 255');
        $this->addSql('ALTER TABLE field_note MODIFY `text` VARCHAR(255) DEFAULT NULL');
    }
}
