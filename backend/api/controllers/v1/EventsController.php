<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use app\\models\\Event;

final class EventsController extends PublishedContentController
{
    public $modelClass = Event::class;

    protected array $searchableFields = ['title', 'description', 'venue', 'city', 'country'];

    protected function defaultSort(): array
    {
        return ['starts_at' => SORT_ASC, 'id' => SORT_ASC];
    }

    protected function sortableAttributes(): array
    {
        return ['id', 'title', 'starts_at', 'city', 'country'];
    }
}
