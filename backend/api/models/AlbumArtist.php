<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

final class AlbumArtist extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%album_artists}}';
    }

    public function getAlbum()
    {
        return $this->hasOne(Album::class, ['id' => 'album_id']);
    }

    public function getArtist()
    {
        return $this->hasOne(Artist::class, ['id' => 'artist_id']);
    }
}
