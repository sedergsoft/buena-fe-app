<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $biography
 * @property string|null $image_url
 * @property int $sort_order
 * @property string $status
 */
final class Artist extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%artists}}';
    }

    public function rules(): array
    {
        return [
            [['name', 'slug'], 'required'],
            [['biography'], 'string'],
            [['sort_order'], 'integer'],
            [['name'], 'string', 'max' => 160],
            [['slug'], 'string', 'max' => 180],
            [['image_url'], 'string', 'max' => 2048],
            [['status'], 'in', 'range' => ['draft', 'published', 'archived']],
            [['slug'], 'unique'],
        ];
    }

    public function getAlbumLinks()
    {
        return $this->hasMany(AlbumArtist::class, ['artist_id' => 'id']);
    }

    public function getAlbums()
    {
        return $this->hasMany(Album::class, ['id' => 'album_id'])->via('albumLinks');
    }

    public function getTrackLinks()
    {
        return $this->hasMany(TrackArtist::class, ['artist_id' => 'id']);
    }

    public function getTracks()
    {
        return $this->hasMany(Track::class, ['id' => 'track_id'])->via('trackLinks');
    }
}
