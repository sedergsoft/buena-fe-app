<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string|null $venue
 * @property string|null $city
 * @property string|null $country
 * @property string|null $address
 * @property string $starts_at
 * @property string|null $ends_at
 * @property string|null $image_url
 * @property string|null $tickets_url
 * @property string $status
 */
final class Event extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%events}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'slug', 'starts_at'], 'required'],
            [['description'], 'string'],
            [['starts_at', 'ends_at'], 'safe'],
            [['title'], 'string', 'max' => 220],
            [['slug'], 'string', 'max' => 240],
            [['venue'], 'string', 'max' => 180],
            [['city', 'country'], 'string', 'max' => 120],
            [['address'], 'string', 'max' => 255],
            [['image_url', 'tickets_url'], 'string', 'max' => 2048],
            [['status'], 'in', 'range' => ['draft', 'published', 'cancelled', 'archived']],
            [['slug'], 'unique'],
        ];
    }
}
