<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

/**
 * @property int $id
 * @property int|null $album_id
 * @property string $title
 * @property int|null $duration_seconds
 * @property int|null $track_number
 * @property string|null $external_url
 * @property string $status
 */
final class Track extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tracks}}';
    }

    public function rules(): array
    {
        return [
            [['title'], 'required'],
            [['album_id', 'duration_seconds', 'track_number'], 'integer', 'min' => 0],
            [['title'], 'string', 'max' => 200],
            [['external_url'], 'string', 'max' => 2048],
            [['status'], 'in', 'range' => ['draft', 'published', 'archived']],
        ];
    }

    public function getAlbum()
    {
        return $this->hasOne(Album::class, ['id' => 'album_id']);
    }

    public function getArtistLinks()
    {
        return $this->hasMany(TrackArtist::class, ['track_id' => 'id']);
    }

    public function getArtists()
    {
        return $this->hasMany(Artist::class, ['id' => 'artist_id'])->via('artistLinks');
    }
}
