<?php

return [

    'sink' => 'bb367573-1904-4039-b197-b0b071042914',

    'demo' => 'eea709d1-127a-4f83-bf73-20102c801d6a',

    'surfaces' => [
        [
            'slug' => 'paths-depth',
            'title' => 'Paths & Depth',
            'summary' => 'Path wildcards, alternatives, depth bounds, expand, include_source and the attrs.values splice in Bard set paths.',
        ],
        [
            'slug' => 'relationships',
            'title' => 'Relationships',
            'summary' => 'Assets, entries, terms and users from every depth, unique on and off, and the info:path reported for duplicates.',
        ],
        [
            'slug' => 'grid',
            'title' => 'Grid',
            'summary' => 'Filtering, sorting and paginating a Grid from query string parameters, plus as, no_results, count, limit and offset.',
        ],
        [
            'slug' => 'bard',
            'title' => 'Bard',
            'summary' => 'Node and mark types inside Bard fields, inline images, and the paths of Bard sets.',
        ],
        [
            'slug' => 'text-bard',
            'title' => 'Text & Bard',
            'summary' => 'distill:text, distill:bard and both modifiers, piped into bard_html and bard_text.',
        ],
        [
            'slug' => 'raw',
            'title' => 'Raw Values',
            'summary' => 'Inline arrays, stdClass objects, floats, Carbon dates and variables named like the sub-tags.',
        ],
        [
            'slug' => 'stills',
            'title' => 'Stills',
            'summary' => 'The Sections still and a Videos still that reads a provider parameter of its own.',
        ],
        [
            'slug' => 'search',
            'title' => 'Search',
            'summary' => 'Sections indexed as their own search results through the distill searchable, linked back with id anchors.',
        ],
    ],

    'demos' => [
        ['slug' => 'images', 'title' => 'Find every image'],
        ['slug' => 'text', 'title' => 'Excerpts and read times'],
        ['slug' => 'grid', 'title' => 'Query a Grid'],
        ['slug' => 'search', 'title' => 'Index parts of a page'],
        ['slug' => 'php', 'title' => 'A query builder in PHP'],
    ],

];
