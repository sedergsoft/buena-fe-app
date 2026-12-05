<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

final class NewsCategoryMap extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%news_category_map}}';
    }

    public function getNews()
    {
        return $this->hasOne(News::class, ['id' => 'news_id']);
    }

    public function getCategory()
    {
        return $this->hasOne(NewsCategory::class, ['id' => 'category_id']);
    }
}
