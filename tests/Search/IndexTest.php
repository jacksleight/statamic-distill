<?php

use JackSleight\StatamicDistill\Stills\Still;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;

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

    config([
        'statamic.search.drivers.local.path' => sys_get_temp_dir().'/distill-search-'.uniqid(),
        'statamic.search.indexes.sections' => [
            'driver' => 'local',
            'searchables' => ['distill:collection:pages:sections'],
            'fields' => ['heading'],
        ],
    ]);

    $blueprint = Blueprint::makeFromFields([
        'builder' => [
            'type' => 'replicator',
            'sets' => makeSets(['section' => ['heading' => 'text']]),
        ],
    ]);
    $empty = Blueprint::makeFromFields([]);

    Blueprint::shouldReceive('in')->with('collections/pages')->andReturn(collect([$blueprint]));
    Blueprint::shouldReceive('in')->with('collections/places')->andReturn(collect([$empty]));

    Collection::make('pages')->save();
    Collection::make('places')->save();
});

function makePage()
{
    $entry = Entry::make()->collection('pages')->id('page-one')->slug('one')->data([
        'builder' => [
            makeReplicatorSet('section', ['heading' => 'Arrival']),
            makeReplicatorSet('section', ['heading' => 'Departure']),
        ],
    ]);

    $entry->save();

    return $entry;
}

it('saves a new entry in any collection', function () {
    Entry::make()->collection('places')->slug('pier')->save();

    expect(makePage()->id())->toBe('page-one');
});
