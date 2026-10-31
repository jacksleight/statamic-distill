<?php

use JackSleight\StatamicDistill\Stills\Still;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;
use Statamic\Facades\Search;
use Statamic\Search\Documents;

class SectionsStill extends Still
{
    protected static $handle = 'sections';

    public function apply($query, $values)
    {
        $query->path('builder.*')->type('set:section');
    }
}

beforeEach(function () {
    SectionsStill::register();

    $blueprint = Blueprint::makeFromFields([
        'title' => ['type' => 'text'],
        'builder' => [
            'type' => 'replicator',
            'sets' => makeSets([
                'section' => ['heading' => 'text'],
                'quote' => ['heading' => 'text'],
            ]),
        ],
    ]);
    $plain = Blueprint::makeFromFields(['title' => ['type' => 'text']]);

    Blueprint::shouldReceive('in')->with('collections/pages')->andReturn(collect([$blueprint]));
    Blueprint::shouldReceive('in')->with('collections/places')->andReturn(collect([$plain]));

    Collection::make('pages')->save();
    Collection::make('places')->save();

    useSearchIndexes([
        'sections' => ['distill:collection:pages:sections'],
    ]);
});

function useSearchIndexes(array $indexes)
{
    config([
        'statamic.search.drivers.local.path' => sys_get_temp_dir().'/distill-search-'.uniqid(),
        'statamic.search.indexes' => collect($indexes)
            ->map(fn ($searchables) => [
                'driver' => 'local',
                'searchables' => $searchables,
                'fields' => ['title', 'heading'],
            ])
            ->all(),
    ]);
}

function createSearchIndexes()
{
    collect(config('statamic.search.indexes'))
        ->keys()
        ->each(fn ($name) => Search::index($name)->insertDocuments(new Documents([])));
}

function makePage(array $sets = [], bool $quietly = false)
{
    $entry = Entry::make()->collection('pages')->id('page-one')->slug('one')->data([
        'title' => 'Page',
        'builder' => $sets ?: [
            makeReplicatorSet('section', ['heading' => 'Arrival']),
            makeReplicatorSet('quote', ['heading' => 'Departure']),
        ],
    ]);

    $quietly ? $entry->saveQuietly() : $entry->save();

    return $entry;
}

function searchReferences(string $index, string $query): array
{
    return Search::index($index)->search($query)->get()->map->getSearchReference()->all();
}

it('saves a new entry in any collection', function () {
    Entry::make()->collection('places')->slug('pier')->save();

    expect(makePage()->id())->toBe('page-one');
});

it('indexes items when the index is rebuilt', function () {
    makePage(quietly: true);

    Search::index('sections')->update();

    expect(searchReferences('sections', 'Arrival'))->toBe(['distill::entry::page-one::builder.0']);
});
