<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use app\\models\\News;

final class NewsController extends PublishedContentController
{
    public $modelClass = News::class;

    protected array $searchableFields = ['title', 'summary', 'body'];

    protected function defaultSort(): array
    {
        return ['published_at' => SORT_DESC, 'id' => SORT_DESC];
    }

    protected function sortableAttributes(): array
    {
        return ['id', 'title', 'published_at'];
    }
}
