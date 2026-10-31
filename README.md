<!-- statamic:hide -->

# Distill 

<!-- /statamic:hide -->

This Statamic addon allows you to filter, fetch or index the individual values, sets and relations within your entries, from both root and deeply nested fields. It's useful for things like:

* Extracting the text from every Bard field within a replicator
* Finding every asset in the page, or just the first image
* Filtering, sorting and paginating a Grid field or raw array just like a collection
* Adding individual sections of a page to a search index
* Refactoring nested data and sets

## Examples

Here are a few examples of what's possible. For more information and more examples check [the documentation](https://jacksleight.com/code/statamic-distill/examples).

### Find every image in the page

```antlers
{{ distill:page type="asset:*" is_image:is="true" unique="true" }}
    <img src="{{ url }}" alt="{{ alt }}">
{{ /distill:page }}
```

### Extract all Bard text from a page builder

```antlers
{{ { distill:bard from="builder" } | bard_text }}
```

### Filter, sort and paginate a Grid field

```antlers
{{ distill:parts_list depth="1" paginate="10" :category:is="get:category" :sort="get:sort" }}
    {{ items }}
        {{ name }} {{ price }}
    {{ /items }}
    {{ paginate }}
        <a href="{{ prev_page }}">←</a>
        <a href="{{ next_page }}">→</a>
    {{ /paginate }}
{{ /distill:parts_list }}
```

### Find every video set in an entry

```php
use JackSleight\StatamicDistill\Facades\Distill;

$videos = Distill::query($entry)
    ->type('set:video')
    ->where('url', 'like', '%youtube.com%')
    ->get();
```

## Documentation

[Statamic Distill Documentation](https://jacksleight.com/code/statamic-distill)

<!-- statamic:hide -->

## Sponsoring 

This addon is completely free to use. However fixing bugs, adding features and helping users takes time and effort. If you find this addon useful and would like to support its development any [contribution](https://github.com/sponsors/jacksleight) would be greatly appreciated. Thanks! 🙂

<!-- /statamic:hide -->
