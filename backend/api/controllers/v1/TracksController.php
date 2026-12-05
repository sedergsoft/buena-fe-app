<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use app\\models\\Track;

final class TracksController extends PublishedContentController
{
    public $modelClass = Track::class;

    protected array $searchableFields = ['title'];

    protected function defaultSort(): array
    {
        return ['album_id' => SORT_ASC, 'track_number' => SORT_ASC, 'id' => SORT_ASC];
    }

    protected function sortableAttributes(): array
    {
        return ['id', 'title', 'album_id', 'track_number', 'duration_seconds'];
    }
}
