<?php

namespace JackSleight\StatamicDistill\Search;

use Illuminate\Support\Collection;
use JackSleight\StatamicDistill\Facades\Distill;
use JackSleight\StatamicDistill\Items\Item;
use Statamic\Facades\Data;
use Statamic\Search\Searchables\Provider;
use Statamic\Search\Searchables\Providers;
use Statamic\Support\Str;

class ItemProvider extends Provider
{
    protected static $handle = 'distill';

    protected static $referencePrefix = 'distill';

    public function find(array $keys): Collection
    {
        return collect($keys)
            ->map(function ($key) {
                $ref = Str::beforeLast($key, '::');
                $path = Str::afterLast($key, '::');
                $object = Data::find($ref);
                $item = Distill::query($object)
                    ->path($path)
                    ->get()
                    ->first();

                return $item;
            })
            ->filter()
            ->values();
    }

    public function provide(): Collection
    {
        $manager = app(Manager::class);

        $types = $manager->restructureKeys($this->keys);

        $stack = collect();
        foreach ($types as $type => $keys) {
            foreach ($keys as $key => $stills) {
                $sources = $this->getSourceProvider($type, [$key])->provide();
                $references = is_string($sources->first());
                $items = $manager->processSources($sources->map(fn ($source) => $references ? Data::find($source) : $source), $stills);
                $stack = $stack->concat($references ? $items->map->getSearchReference() : $items);
            }
        }

        return $stack;
    }

    public function contains($searchable): bool
    {
        if (! $searchable instanceof Item) {
            return false;
        }

        $source = $searchable->info->source;
        $stills = collect(app(Manager::class)->getSourceStills($source, $this->keys));
        if (! $stills->intersect($searchable->getSupplement('stills'))->count()) {
            return false;
        }

        return $this->getSourceProvider($source, [$this->getSourceHandle($source)])->contains($source);
    }

    protected function getSourceProvider($source, $keys)
    {
        $type = is_string($source) ? $source : app(Manager::class)->getSourceType($source);

        $provider = clone app(Providers::class)->providers()->get($type);

        return $provider
            ->setIndex($this->index)
            ->setKeys($keys);
    }

    protected function getSourceHandle($source)
    {
        return match (app(Manager::class)->getSourceType($source)) {
            'collection' => $source->collection()->handle(),
            'taxonomy' => $source->taxonomy()->handle(),
        };
    }
}
