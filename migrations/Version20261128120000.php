<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// Таблиці описані через Schema API, тому міграція однаково працює і на SQLite, і на MySQL
final class Version20261128120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Таблиці genre, game (ManyToOne на genre) і app_user';
    }

    public function up(Schema $schema): void
    {
        $genre = $schema->createTable('genre');
        $genre->addColumn('id', 'integer', ['autoincrement' => true]);
        $genre->addColumn('name', 'string', ['length' => 100]);
        $genre->addColumn('description', 'text', ['notnull' => false]);
        $genre->setPrimaryKey(['id']);
        $genre->addUniqueIndex(['name'], 'UNIQ_835033F85E237E06');

        $game = $schema->createTable('game');
        $game->addColumn('id', 'integer', ['autoincrement' => true]);
        $game->addColumn('title', 'string', ['length' => 150]);
        $game->addColumn('developer', 'string', ['length' => 100]);
        $game->addColumn('release_year', 'integer');
        $game->addColumn('price', 'decimal', ['precision' => 8, 'scale' => 2]);
        $game->addColumn('rating', 'integer', ['notnull' => false]);
        $game->addColumn('description', 'text', ['notnull' => false]);
        $game->addColumn('genre_id', 'integer');
        $game->setPrimaryKey(['id']);
        $game->addIndex(['genre_id'], 'IDX_232B318C4296D31F');
        // зовнішній ключ game.genre_id -> genre.id
        $game->addForeignKeyConstraint('genre', ['genre_id'], ['id'], [], 'FK_232B318C4296D31F');

        $user = $schema->createTable('app_user');
        $user->addColumn('id', 'integer', ['autoincrement' => true]);
        $user->addColumn('email', 'string', ['length' => 180]);
        $user->addColumn('roles', 'json');
        $user->addColumn('password', 'string', ['length' => 255]);
        $user->setPrimaryKey(['id']);
        $user->addUniqueIndex(['email'], 'UNIQ_88BDF3E9E7927C74');
    }

    public function down(Schema $schema): void
    {
        // спочатку game, бо вона посилається на genre
        $schema->dropTable('game');
        $schema->dropTable('genre');
        $schema->dropTable('app_user');
    }
}
