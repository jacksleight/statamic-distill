<?php

use Illuminate\Support\Facades\Queue;
use JackSleight\StatamicDistill\Facades\Distill;
use JackSleight\StatamicDistill\Stills\Still;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;
use Statamic\Facades\Search;
use Statamic\Search\Documents;
use Statamic\Search\InsertMultipleJob;

class SectionsStill extends Still
{
    protected static $handle = 'sections';

    public function apply($query, $values)
    {
        $query->path('builder.*')->type('set:section');
    }
}

class QuotesStill extends Still
{
    protected static $handle = 'quotes';

    public function apply($query, $values)
    {
        $query->path('builder.*')->type('set:quote');
    }
}

class SetsStill extends Still
{
    protected static $handle = 'sets';

    public function apply($query, $values)
    {
        $query->path('builder.*')->type('set:*');
    }
}

beforeEach(function () {
    SectionsStill::register();
    QuotesStill::register();
    SetsStill::register();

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

function makePage(?array $sets = null, bool $quietly = false)
{
    $entry = Entry::make()->collection('pages')->id('page-one')->slug('one')->data([
        'title' => 'Page',
        'builder' => $sets ?? [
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

it('leaves the other searchables in the index alone', function () {
    useSearchIndexes([
        'mixed' => ['distill:collection:pages:sections', 'collection:places'],
    ]);
    makePage(quietly: true);
    Entry::make()->collection('places')->id('pier')->slug('pier')->data(['title' => 'Pier'])->saveQuietly();
    Queue::fake();

    Search::index('mixed')->update();

    expect(Queue::pushed(InsertMultipleJob::class)->flatMap->documents->all())->toBe([
        'distill::entry::page-one::builder.0',
        'entry::pier',
    ]);
});

it('indexes items on save when the index lists only Distill searchables', function () {
    useSearchIndexes([
        'places' => ['collection:places'],
        'sections' => ['distill:collection:pages:sections'],
    ]);
    createSearchIndexes();

    makePage();

    expect(searchReferences('sections', 'Arrival'))->toBe(['distill::entry::page-one::builder.0']);
});

it('indexes only the items from the index\'s own stills', function () {
    useSearchIndexes([
        'sections' => ['distill:collection:pages:sections'],
        'quotes' => ['distill:collection:pages:quotes'],
        'sets' => ['distill:collection:pages:sets'],
    ]);
    createSearchIndexes();

    makePage();

    expect([
        'sections' => [searchReferences('sections', 'Arrival'), searchReferences('sections', 'Departure')],
        'quotes' => [searchReferences('quotes', 'Arrival'), searchReferences('quotes', 'Departure')],
        'sets' => [searchReferences('sets', 'Arrival'), searchReferences('sets', 'Departure')],
    ])->toBe([
        'sections' => [['distill::entry::page-one::builder.0'], []],
        'quotes' => [[], ['distill::entry::page-one::builder.1']],
        'sets' => [['distill::entry::page-one::builder.0'], ['distill::entry::page-one::builder.1']],
    ]);
});

it('skips indexed items that no longer exist', function () {
    createSearchIndexes();
    makePage();

    makePage([], quietly: true);

    expect(searchReferences('sections', 'Arrival'))->toBe([]);
});

it('gives the index the raw value of each field', function () {
    $value = makeValue([
        'type' => 'replicator',
        'sets' => makeSets(['block' => ['heading' => 'text', 'body' => 'bard']]),
    ], [
        makeReplicatorSet('block', ['heading' => 'Arrival', 'body' => [makeParagraph('Hello')]]),
    ], 'builder');

    $item = Distill::query($value)->type('set:block')->get()->first();

    expect($item->getSearchValue('heading'))->toBe('Arrival')
        ->and($item->getSearchValue('body'))->toBe([makeParagraph('Hello')]);
});
