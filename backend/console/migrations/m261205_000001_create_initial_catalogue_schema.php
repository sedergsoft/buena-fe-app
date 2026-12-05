<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Creates the initial Buena Fe content catalogue schema.
 *
 * @see docs/architecture/data-model.md
 */
final class m261205_000001_create_initial_catalogue_schema extends Migration
{
    private const OPTIONS = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    public function safeUp(): void
    {
        $this->createTable('{{%admin_users}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'email' => $this->string(190)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'display_name' => $this->string(120)->notNull(),
            'status' => $this->string(20)->notNull()->defaultValue('active'),
            'last_login_at' => $this->dateTime()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);

        $this->createTable('{{%admin_roles}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'code' => $this->string(60)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'description' => $this->text()->null(),
        ], self::OPTIONS);

        $this->createTable('{{%admin_user_roles}}', [
            'admin_user_id' => $this->bigInteger()->unsigned()->notNull(),
            'admin_role_id' => $this->bigInteger()->unsigned()->notNull(),
            'PRIMARY KEY(admin_user_id, admin_role_id)',
        ], self::OPTIONS);
        $this->addForeignKey('fk_admin_user_roles_user', '{{%admin_user_roles}}', 'admin_user_id', '{{%admin_users}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_admin_user_roles_role', '{{%admin_user_roles}}', 'admin_role_id', '{{%admin_roles}}', 'id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%artists}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'name' => $this->string(160)->notNull(),
            'slug' => $this->string(180)->notNull()->unique(),
            'biography' => $this->text()->null(),
            'image_url' => $this->string(2048)->null(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->string(20)->notNull()->defaultValue('published'),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_artists_status_order', '{{%artists}}', ['status', 'sort_order']);

        $this->createTable('{{%albums}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'title' => $this->string(200)->notNull(),
            'slug' => $this->string(220)->notNull()->unique(),
            'description' => $this->text()->null(),
            'release_year' => $this->smallInteger()->unsigned()->null(),
            'release_date' => $this->date()->null(),
            'cover_url' => $this->string(2048)->null(),
            'album_type' => $this->string(30)->notNull()->defaultValue('album'),
            'status' => $this->string(20)->notNull()->defaultValue('draft'),
            'published_at' => $this->dateTime()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_albums_status_published', '{{%albums}}', ['status', 'published_at']);

        $this->createTable('{{%tracks}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'album_id' => $this->bigInteger()->unsigned()->null(),
            'title' => $this->string(200)->notNull(),
            'duration_seconds' => $this->integer()->unsigned()->null(),
            'track_number' => $this->smallInteger()->unsigned()->null(),
            'external_url' => $this->string(2048)->null(),
            'status' => $this->string(20)->notNull()->defaultValue('draft'),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_tracks_album_number', '{{%tracks}}', ['album_id', 'track_number']);
        $this->addForeignKey('fk_tracks_album', '{{%tracks}}', 'album_id', '{{%albums}}', 'id', 'SET NULL', 'CASCADE');

        $this->createTable('{{%album_artists}}', [
            'album_id' => $this->bigInteger()->unsigned()->notNull(),
            'artist_id' => $this->bigInteger()->unsigned()->notNull(),
            'PRIMARY KEY(album_id, artist_id)',
        ], self::OPTIONS);
        $this->addForeignKey('fk_album_artists_album', '{{%album_artists}}', 'album_id', '{{%albums}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_album_artists_artist', '{{%album_artists}}', 'artist_id', '{{%artists}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createTable('{{%track_artists}}', [
            'track_id' => $this->bigInteger()->unsigned()->notNull(),
            'artist_id' => $this->bigInteger()->unsigned()->notNull(),
            'PRIMARY KEY(track_id, artist_id)',
        ], self::OPTIONS);
        $this->addForeignKey('fk_track_artists_track', '{{%track_artists}}', 'track_id', '{{%tracks}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_track_artists_artist', '{{%track_artists}}', 'artist_id', '{{%artists}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createTable('{{%news_categories}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'name' => $this->string(100)->notNull(),
            'slug' => $this->string(120)->notNull()->unique(),
        ], self::OPTIONS);

        $this->createTable('{{%news}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'admin_user_id' => $this->bigInteger()->unsigned()->null(),
            'title' => $this->string(220)->notNull(),
            'slug' => $this->string(240)->notNull()->unique(),
            'summary' => $this->text()->null(),
            'body' => $this->mediumText()->null(),
            'image_url' => $this->string(2048)->null(),
            'status' => $this->string(20)->notNull()->defaultValue('draft'),
            'published_at' => $this->dateTime()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_news_status_published', '{{%news}}', ['status', 'published_at']);
        $this->addForeignKey('fk_news_admin_user', '{{%news}}', 'admin_user_id', '{{%admin_users}}', 'id', 'SET NULL', 'CASCADE');

        $this->createTable('{{%news_category_map}}', [
            'news_id' => $this->bigInteger()->unsigned()->notNull(),
            'category_id' => $this->bigInteger()->unsigned()->notNull(),
            'PRIMARY KEY(news_id, category_id)',
        ], self::OPTIONS);
        $this->addForeignKey('fk_news_category_map_news', '{{%news_category_map}}', 'news_id', '{{%news}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_news_category_map_category', '{{%news_category_map}}', 'category_id', '{{%news_categories}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createTable('{{%events}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'title' => $this->string(220)->notNull(),
            'slug' => $this->string(240)->notNull()->unique(),
            'description' => $this->text()->null(),
            'venue' => $this->string(180)->null(),
            'city' => $this->string(120)->null(),
            'country' => $this->string(120)->null(),
            'address' => $this->string(255)->null(),
            'starts_at' => $this->dateTime()->notNull(),
            'ends_at' => $this->dateTime()->null(),
            'image_url' => $this->string(2048)->null(),
            'tickets_url' => $this->string(2048)->null(),
            'status' => $this->string(20)->notNull()->defaultValue('draft'),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_events_status_starts', '{{%events}}', ['status', 'starts_at']);

        $this->createTable('{{%media_assets}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'media_type' => $this->string(20)->notNull(),
            'provider' => $this->string(80)->null(),
            'url' => $this->string(2048)->notNull(),
            'mime_type' => $this->string(120)->null(),
            'alt_text' => $this->string(255)->null(),
            'credit' => $this->string(255)->null(),
            'rights_status' => $this->string(30)->notNull()->defaultValue('unverified'),
            'metadata_json' => $this->json()->null(),
            'status' => $this->string(20)->notNull()->defaultValue('active'),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], self::OPTIONS);
        $this->createIndex('idx_media_type_status', '{{%media_assets}}', ['media_type', 'status']);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%media_assets}}');
        $this->dropTable('{{%events}}');
        $this->dropTable('{{%news_category_map}}');
        $this->dropTable('{{%news}}');
        $this->dropTable('{{%news_categories}}');
        $this->dropTable('{{%track_artists}}');
        $this->dropTable('{{%album_artists}}');
        $this->dropTable('{{%tracks}}');
        $this->dropTable('{{%albums}}');
        $this->dropTable('{{%artists}}');
        $this->dropTable('{{%admin_user_roles}}');
        $this->dropTable('{{%admin_roles}}');
        $this->dropTable('{{%admin_users}}');
    }
}
