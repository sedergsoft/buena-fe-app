<?php

declare(strict_types=1);

namespace app\\models;

use yii\\db\\ActiveRecord;

final class NewsCategory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%news_categories}}';
    }

    public function getNewsLinks()
    {
        return $this->hasMany(NewsCategoryMap::class, ['category_id' => 'id']);
    }
}
