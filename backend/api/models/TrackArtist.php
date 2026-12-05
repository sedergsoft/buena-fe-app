<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

final class TrackArtist extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%track_artists}}';
    }

    public function getTrack()
    {
        return $this->hasOne(Track::class, ['id' => 'track_id']);
    }

    public function getArtist()
    {
        return $this->hasOne(Artist::class, ['id' => 'artist_id']);
    }
}
