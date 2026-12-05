<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

/**
 * @property int $id
 * @property int|null $admin_user_id
 * @property string $title
 * @property string $slug
 * @property string|null $summary
 * @property string|null $body
 * @property string|null $image_url
 * @property string $status
 * @property string|null $published_at
 */
final class News extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%news}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'slug'], 'required'],
            [['admin_user_id'], 'integer'],
            [['summary', 'body'], 'string'],
            [['published_at'], 'safe'],
            [['title'], 'string', 'max' => 220],
            [['slug'], 'string', 'max' => 240],
            [['image_url'], 'string', 'max' => 2048],
            [['status'], 'in', 'range' => ['draft', 'published', 'archived']],
            [['slug'], 'unique'],
        ];
    }

    public function getCategoryLinks()
    {
        return $this->hasMany(NewsCategoryMap::class, ['news_id' => 'id']);
    }

    public function getCategories()
    {
        return $this->hasMany(NewsCategory::class, ['id' => 'category_id'])->via('categoryLinks');
    }
}
