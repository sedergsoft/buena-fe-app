<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use app\\models\\Album;

final class AlbumsController extends PublishedContentController
{
    public $modelClass = Album::class;

    protected array $searchableFields = ['title', 'description'];

    protected function defaultSort(): array
    {
        return ['release_date' => SORT_DESC, 'id' => SORT_DESC];
    }

    protected function sortableAttributes(): array
    {
        return ['id', 'title', 'release_year', 'release_date', 'published_at'];
    }
}
