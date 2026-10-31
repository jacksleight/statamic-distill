<?php

namespace JackSleight\StatamicDistill;

use JackSleight\StatamicDistill\Items\ItemCollection;
use JackSleight\StatamicDistill\Items\QueryBuilder;
use Statamic\Fieldtypes\Bard\Augmentor;
use Statamic\Statamic;

class Distill
{
    const TYPE_ASSET = 'asset';

    const TYPE_ENTRY = 'entry';

    const TYPE_MARK = 'mark';

    const TYPE_NODE = 'node';

    const TYPE_RAW = 'raw';

    const TYPE_CLASS = 'class';

    const TYPE_RAW_ARRAY = 'raw:array';

    const TYPE_RAW_BOOLEAN = 'raw:boolean';

    const TYPE_RAW_FLOAT = 'raw:float';

    const TYPE_RAW_INTEGER = 'raw:integer';

    const TYPE_RAW_NULL = 'raw:null';

    const TYPE_RAW_OBJECT = 'raw:object';

    const TYPE_RAW_STRING = 'raw:string';

    const TYPE_RAW_UNKNOWN = 'raw:unknown';

    const TYPE_ROW = 'row';

    const TYPE_SET = 'set';

    const TYPE_TERM = 'term';

    const TYPE_USER = 'user';

    const TYPE_VALUE = 'value';

    const TYPE_VALUE_ASSETS = 'value:assets';

    const TYPE_VALUE_BARD = 'value:bard';

    const TYPE_VALUE_ENTRIES = 'value:entries';

    const TYPE_VALUE_GRID = 'value:grid';

    const TYPE_VALUE_REPLICATOR = 'value:replicator';

    const TYPE_VALUE_TERMS = 'value:terms';

    const TYPE_VALUE_USERS = 'value:users';

    const TYPE_VALUE_UNKNOWN = 'value:unknown';

    const SET_TYPE_BARD = 'bard';

    const SET_TYPE_REPLICATOR = 'replicator';

    public function query($value)
    {
        return new QueryBuilder($value);
    }

    public function bard($value)
    {
        $items = (new QueryBuilder($value))
            ->type('value:bard')
            ->includeSource(true)
            ->get();

        return $this->extractBard($items);
    }

    public function extractBard(ItemCollection $items)
    {
        return $items
            ->map(fn ($item) => $item->originalValue('value'))
            ->filter(fn ($value) => $value->fieldtype()->handle() === 'bard' && $value->raw())
            ->map(fn ($value) => is_string($value->raw())
                ? (new Augmentor($value->fieldtype()))->renderHtmlToProsemirror(str_replace('src="statamic://', 'src="', $value->raw()))['content']
                : $value->raw())
            ->flatten(1)
            ->all();
    }

    public function text($value)
    {
        $items = (new QueryBuilder($value))
            ->type([
                'value:text',
                'value:textarea',
                'value:bard',
                'value:markdown',
            ])
            ->includeSource(true)
            ->get();

        return $this->extractText($items);
    }

    public function extractText(ItemCollection $items)
    {
        return $items
            ->map(fn ($item) => $item->originalValue('value'))
            ->map(fn ($value) => match ($value->fieldtype()->handle()) {
                'text' => $value->value(),
                'textarea' => $value->value(),
                'bard' => Statamic::modify($value)->bardText()->fetch(),
                'markdown' => Statamic::modify($value)->stripTags()->fetch(),
                default => null,
            })
            ->filter()
            ->join(' ');
    }
}
