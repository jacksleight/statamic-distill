<?php

use Illuminate\Support\Facades\Route;
use JackSleight\StatamicDistill\Facades\Distill;
use Statamic\Facades\Entry;

Route::statamic('/', 'index', [
    'title' => 'Distill Lab',
]);

foreach (config('lab.surfaces') as $surface) {
    Route::statamic("/tests/{$surface['slug']}", "tests/{$surface['slug']}", [
        'load' => config('lab.sink'),
        'surface' => $surface,
    ]);
}

Route::get('/tests/php', function () {
    $entry = Entry::find(config('lab.sink'));

    $queries = [
        "type('set:video')->where('url', 'like', '%youtube%')" => Distill::query($entry)
            ->type('set:video')
            ->where('url', 'like', '%youtube%')
            ->get(),
        "type(['set:image', 'set:gallery'])" => Distill::query($entry)
            ->type(['set:image', 'set:gallery'])
            ->get(),
        "type('set:image|set:gallery') (pipes are not split here)" => Distill::query($entry)
            ->type('set:image|set:gallery')
            ->get(),
        "type('row:part')->where('category', 'sensor')->orderBy('price')" => Distill::query($entry)
            ->type('row:part')
            ->where('category', 'sensor')
            ->orderBy('price')
            ->get(),
        "type('asset:*')->unique(true)" => Distill::query($entry)
            ->type('asset:*')
            ->unique(true)
            ->get(),
        "Value source: augmentedValue('parts_list')->depth(1)->paginate(3)" => Distill::query($entry->augmentedValue('parts_list'))
            ->depth(1)
            ->paginate(3)
            ->getCollection(),
    ];

    $lines = [];
    foreach ($queries as $label => $items) {
        $lines[] = "# {$label}: {$items->count()}";
        foreach ($items as $item) {
            $lines[] = sprintf('  %-28s %-34s %s', $item->info->type, $item->info->path, $item->title ?? $item->name ?? $item->url ?? '');
        }
        $lines[] = '';
    }

    $again = Entry::find(config('lab.sink'));
    $lines[] = '# Entry::find returns the same instance: '.($again === $entry ? 'yes' : 'no');
    $lines[] = '# Info supplement left on the source entry after a query: '.($entry->getSupplement('info') ? $entry->getSupplement('info')->raw('type') : 'none');
    $lines[] = '# Distill::text($entry): '.Distill::text($entry);

    return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
});

foreach (collect(config('lab.demos'))->where('slug', '!=', 'php') as $demo) {
    Route::statamic("/demos/brighton/{$demo['slug']}", "demos/{$demo['slug']}", [
        'load' => config('lab.demo'),
        'layout' => 'demo',
        'slide' => $demo['title'],
    ]);
}

Route::statamic('/demos/brighton/php', 'demos/php', function () {
    $entry = Entry::find(config('lab.demo'));

    $videos = Distill::query($entry)
        ->type('set:video')
        ->where('url', 'like', '%youtube%')
        ->get()
        ->pluck('title', 'info.path');

    return [
        'load' => $entry->id(),
        'layout' => 'demo',
        'slide' => collect(config('lab.demos'))->firstWhere('slug', 'php')['title'],
        'output' => var_export($videos->all(), true),
    ];
});
