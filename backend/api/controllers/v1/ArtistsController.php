<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use app\\models\\Artist;

final class ArtistsController extends PublishedContentController
{
    public $modelClass = Artist::class;

    protected array $searchableFields = ['name', 'biography'];

    protected function defaultSort(): array
    {
        return ['sort_order' => SORT_ASC, 'name' => SORT_ASC];
    }

    protected function sortableAttributes(): array
    {
        return ['id', 'name', 'sort_order'];
    }
}
