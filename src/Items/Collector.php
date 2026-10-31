<?php

namespace JackSleight\StatamicDistill\Items;

use Illuminate\Support\Collection;
use JackSleight\StatamicDistill\Distill;
use Statamic\Contracts\Assets\Asset;
use Statamic\Contracts\Auth\User;
use Statamic\Contracts\Entries\Entry;
use Statamic\Contracts\Query\Builder;
use Statamic\Contracts\Taxonomies\Term;
use Statamic\Fields\Value;
use Statamic\Fields\Values;
use Statamic\Fieldtypes\Bard;
use Statamic\Structures\Page;
use Statamic\Support\Arr;
use Statamic\Support\Str;
use stdClass;

class Collector
{
    protected $query;

    protected $value;

    public $index = [];

    public $items = [];

    public $parent = null;

    public function __construct(QueryBuilder $query)
    {
        $this->query = $query;
    }

    public function collect($value)
    {
        if ($value instanceof Page) {
            $value = $value->entry();
        }
        if ($value instanceof Collection) {
            $value = $value->all();
        }

        $this->value = $value;

        $this->index = [];
        $this->items = [];
        $this->parent = null;

        $this->collectValue($this->value);

        return $this->items;
    }

    protected function collectValue($value, $path = [], $type = null, $setType = null)
    {
        if ($value instanceof Values) {
            $value = $value->getProxiedInstance();
        }
        if ($value instanceof Collection) {
            $value = $value->all();
        }

        $depth = count($path);

        if (! $type) {
            if ($value instanceof Entry) {
                $type = Distill::TYPE_ENTRY.':'.$value->collection()->handle();
            } elseif ($value instanceof Term) {
                $type = Distill::TYPE_TERM.':'.$value->taxonomy()->handle();
            } elseif ($value instanceof Asset) {
                $type = Distill::TYPE_ASSET.':'.$value->container()->handle();
            } elseif ($value instanceof User) {
                $type = Distill::TYPE_USER;
            } elseif ($value instanceof Value) {
                if ($fieldtype = optional($value->fieldtype())->handle()) {
                    $type = Distill::TYPE_VALUE.':'.$fieldtype;
                } else {
                    $type = Distill::TYPE_VALUE_UNKNOWN;
                }
            } else {
                $raw = Str::slug(gettype($value));
                if ($raw === 'double') {
                    $raw = 'float';
                }
                $type = Distill::TYPE_RAW.':'.$raw;
                if (! in_array($type, [
                    Distill::TYPE_RAW_ARRAY,
                    Distill::TYPE_RAW_BOOLEAN,
                    Distill::TYPE_RAW_FLOAT,
                    Distill::TYPE_RAW_INTEGER,
                    Distill::TYPE_RAW_NULL,
                    Distill::TYPE_RAW_OBJECT,
                    Distill::TYPE_RAW_STRING,
                ])) {
                    $type = Distill::TYPE_RAW_UNKNOWN;
                } elseif ($type === Distill::TYPE_RAW_OBJECT && ! $value instanceof stdClass) {
                    $type = Distill::TYPE_CLASS.':'.get_class($value);
                }
            }
        }

        $primary = Str::before($type, ':');
        $name = Arr::last($path);
        $self = implode('.', $path);
        $info = [
            'type' => $type,
            'name' => $name,
            'path' => $self,
            'source' => &$this->value,
            'parent' => $this->parent,
            'signature' => $this->generateSignature($primary, $value),
        ];
        $item = $value;

        if (in_array($primary, [
            Distill::TYPE_ENTRY,
            Distill::TYPE_TERM,
            Distill::TYPE_ASSET,
            Distill::TYPE_USER,
        ])) {
            $item = clone $item;
        }

        if (in_array($primary, [
            Distill::TYPE_VALUE,
            Distill::TYPE_CLASS,
        ]) || in_array($type, [
            Distill::TYPE_RAW_BOOLEAN,
            Distill::TYPE_RAW_INTEGER,
            Distill::TYPE_RAW_FLOAT,
            Distill::TYPE_RAW_STRING,
            Distill::TYPE_RAW_NULL,
            Distill::TYPE_RAW_UNKNOWN,
        ])) {
            $item = ['value' => $item];
        }
        if ($type === Distill::TYPE_RAW_OBJECT) {
            $item = get_object_vars($item);
        }
        if (is_array($item)) {
            $item = new Item($item);
        }

        $item->setSupplement('info', new Info($info));

        if ($this->query->shouldCollect($item, $depth, $this->index)) {
            $this->items[] = $item;
            $this->index[] = $item->getSupplement('info')->raw('signature');
        }

        $continue = $this->query->shouldContinue(count($this->items));
        if (! $continue) {
            return false;
        }

        if ($setType === Distill::SET_TYPE_BARD) {
            $path = array_merge($path, ['attrs', 'values']);
        }

        if ($depth === 0 || $this->query->shouldExpand($item, $depth)) {
            $parent = $this->parent;
            if (in_array($type, [
                Distill::TYPE_VALUE_REPLICATOR,
                Distill::TYPE_VALUE_BARD,
                Distill::TYPE_VALUE_GRID,
            ]) || in_array($primary, [
                Distill::TYPE_SET,
                Distill::TYPE_ROW,
            ])) {
                $this->parent = $item;
            }
            if (in_array($primary, [
                Distill::TYPE_ENTRY,
                Distill::TYPE_TERM,
                Distill::TYPE_ASSET,
                Distill::TYPE_USER,
            ]) && $depth === 0) {
                $continue = $this->collectRelationship($value, $path);
            } elseif (in_array($type, [
                Distill::TYPE_VALUE_ENTRIES,
                Distill::TYPE_VALUE_TERMS,
                Distill::TYPE_VALUE_ASSETS,
                Distill::TYPE_VALUE_USERS,
            ])) {
                $continue = $this->collectRelationships($value, $path);
            } elseif ($type === Distill::TYPE_VALUE_REPLICATOR) {
                $continue = $this->collectReplicator($value, $path);
            } elseif ($type === Distill::TYPE_VALUE_BARD) {
                $continue = $this->collectBard($value, $path);
            } elseif ($type === Distill::TYPE_VALUE_GRID) {
                $continue = $this->collectGrid($value, $path);
            } elseif ($primary === Distill::TYPE_SET) {
                $continue = $this->collectSet($value, $path);
            } elseif ($primary === Distill::TYPE_ROW) {
                $continue = $this->collectRow($value, $path);
            } elseif ($type === Distill::TYPE_RAW_ARRAY) {
                $continue = $this->collectRawArray($value, $path);
            } elseif ($type === Distill::TYPE_RAW_OBJECT) {
                $continue = $this->collectRawObject($value, $path);
            }
            $this->parent = $parent;
        }

        return $continue;
    }

    protected function collectRelationship(Entry|Term|Asset|User $object, $path)
    {
        $stack = $object->blueprint()->fields()->all()->keys()->all();

        $continue = true;
        while ($continue && count($stack)) {
            $name = array_shift($stack);
            $current = array_merge($path, [$name]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $value = $object->augmentedValue($name);
            $continue = $this->collectValue($value, $current);
        }

        return $continue;
    }

    protected function collectRelationships(Value $value, $path)
    {
        if (! $this->query->couldCollectPrimary($this->relationshipPrimary($value))) {
            return true;
        }

        $data = Arr::wrap($value->raw()) ?? [];
        $stack = array_keys($data);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $item = $data[$index];
            $object = $value->fieldtype()->augment($item);
            if ($object instanceof Builder) {
                $object = $object->first();
            }
            $continue = $this->collectValue($object, $current);
        }

        return $continue;
    }

    protected function relationshipPrimary(Value $value)
    {
        return match ($value->fieldtype()->handle()) {
            'entries' => Distill::TYPE_ENTRY,
            'terms' => Distill::TYPE_TERM,
            'assets' => Distill::TYPE_ASSET,
            'users' => Distill::TYPE_USER,
            default => null,
        };
    }

    protected function collectReplicator(Value $value, $path)
    {
        $data = $value->raw() ?? [];
        $stack = array_keys($data);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $item = $data[$index];
            $disabled = Arr::get($item, 'enabled', true) === false;
            if ($disabled && ! $this->query->shouldIncludeDisabled()) {
                continue;
            }
            if ($disabled) {
                $item['enabled'] = true;
            }
            if (empty($augmentedValue = $value->fieldtype()->augment([$item]))) {
                continue;
            }
            $set = $augmentedValue[0];
            if (is_array($set)) {
                continue;
            }
            $set = $set->getProxiedInstance()->all();
            if ($disabled) {
                $set['enabled'] = false;
            }
            $continue = $this->collectValue($set, $current, Distill::TYPE_SET.':'.$set['type'], Distill::SET_TYPE_REPLICATOR);
        }

        return $continue;
    }

    protected function collectBard(Value $value, $path)
    {
        $raw = $value->raw();
        if (is_string($raw)) {
            return true;
        }

        return $this->collectBardNodes($raw ?? [], $path, $value->fieldtype());
    }

    protected function collectBardNodes($nodes, $path, Bard $fieldtype)
    {
        $stack = array_keys($nodes);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $node = $nodes[$index];
            if ($node['type'] === 'set') {
                $disabled = Arr::get($node, 'attrs.enabled', true) === false;
                if ($disabled && ! $this->query->shouldIncludeDisabled()) {
                    continue;
                }
                if ($disabled) {
                    $node['attrs']['enabled'] = true;
                }
                if (empty($augmentedValue = $fieldtype->augment([$node]))) {
                    continue;
                }
                $set = $augmentedValue[0];
                if (is_array($set)) {
                    continue;
                }
                $set = $set->getProxiedInstance()->all();
                if ($disabled) {
                    $set['enabled'] = false;
                }
                $continue = $this->collectValue($set, $current, Distill::TYPE_SET.':'.$set['type'], Distill::SET_TYPE_BARD);
            } else {
                $continue = $this->collectBardNode($node, $current, $fieldtype);
            }
        }

        return $continue;
    }

    protected function collectBardNode($item, $path, Bard $fieldtype)
    {
        $continue = $this->collectValue($item, $path, Distill::TYPE_NODE.':'.$item['type']);

        if ($continue) {
            $current = array_merge($path, ['marks']);
            $continue = $this->collectBardMarks($item['marks'] ?? [], $current, $fieldtype);
        }
        if ($continue) {
            $current = array_merge($path, ['content']);
            $continue = $this->collectBardNodes($item['content'] ?? [], $current, $fieldtype);
        }

        return $continue;
    }

    protected function collectBardMarks($marks, $path)
    {
        $stack = array_keys($marks);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $mark = $marks[$index];
            $continue = $this->collectValue($mark, $current, Distill::TYPE_MARK.':'.$mark['type']);
        }

        return $continue;
    }

    protected function collectGrid(Value $value, $path)
    {
        $type = $value->field()->get('dtl_type', 'unknown');

        $data = $value->raw() ?? [];
        $stack = array_keys($data);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $item = $data[$index];
            $row = $value->fieldtype()->augment([$item])[0];
            if (is_array($row)) {
                continue;
            }
            $row = $row->getProxiedInstance()->all();
            $continue = $this->collectValue($row, $current, Distill::TYPE_ROW.':'.$type);
        }

        return $continue;
    }

    protected function collectSet(array $set, $path)
    {
        $stack = array_keys(Arr::except($set, ['id', 'type', 'enabled']));

        $continue = true;
        while ($continue && count($stack)) {
            $name = array_shift($stack);
            $current = array_merge($path, [$name]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $value = $set[$name];
            $continue = $this->collectValue($value, $current);
        }

        return $continue;
    }

    protected function collectRow(array $row, $path)
    {
        $stack = array_keys(Arr::except($row, ['id']));

        $continue = true;
        while ($continue && count($stack)) {
            $name = array_shift($stack);
            $current = array_merge($path, [$name]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $value = $row[$name];
            $continue = $this->collectValue($value, $current);
        }

        return $continue;
    }

    protected function collectRawArray(array $value, $path)
    {
        $data = $value;
        $stack = array_keys($data);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $item = $data[$index];
            $continue = $this->collectValue($item, $current);
        }

        return $continue;
    }

    protected function collectRawObject(stdClass $value, $path)
    {
        $data = get_object_vars($value);
        $stack = array_keys($data);

        $continue = true;
        while ($continue && count($stack)) {
            $index = array_shift($stack);
            $current = array_merge($path, [$index]);
            if (! $this->query->shouldTraverse($current)) {
                continue;
            }
            $item = $data[$index];
            $continue = $this->collectValue($item, $current);
        }

        return $continue;
    }

    protected function generateSignature($primary, $value)
    {
        if (in_array($primary, [
            Distill::TYPE_ENTRY,
            Distill::TYPE_TERM,
            Distill::TYPE_ASSET,
            Distill::TYPE_USER,
        ])) {
            $reference = $value->reference();
        } else {
            $reference = uniqid();
        }

        return md5($reference);
    }
}
