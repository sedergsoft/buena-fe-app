<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property int|null $release_year
 * @property string|null $release_date
 * @property string|null $cover_url
 * @property string $album_type
 * @property string $status
 * @property string|null $published_at
 */
final class Album extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%albums}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'slug'], 'required'],
            [['description'], 'string'],
            [['release_year'], 'integer', 'min' => 1, 'max' => 9999],
            [['release_date', 'published_at'], 'safe'],
            [['title'], 'string', 'max' => 200],
            [['slug'], 'string', 'max' => 220],
            [['cover_url'], 'string', 'max' => 2048],
            [['album_type'], 'string', 'max' => 30],
            [['status'], 'in', 'range' => ['draft', 'published', 'archived']],
            [['slug'], 'unique'],
        ];
    }

    public function getTracks()
    {
        return $this->hasMany(Track::class, ['album_id' => 'id'])
            ->andWhere(['{{%tracks}}.status' => 'published'])
            ->orderBy(['track_number' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getArtistLinks()
    {
        return $this->hasMany(AlbumArtist::class, ['album_id' => 'id']);
    }

    public function getArtists()
    {
        return $this->hasMany(Artist::class, ['id' => 'artist_id'])->via('artistLinks');
    }
}
