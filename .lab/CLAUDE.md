# Distill Lab

A Statamic 6 site that exists only to develop and test `jacksleight/statamic-distill`. The package is pulled in over a composer path repository (`../statamic-distill`, constraint `*`), so `vendor/jacksleight/statamic-distill` is a symlink into the package's working tree and edits there are live here with no rebuild. The lab always sees whatever branch the package is on, including uncommitted work.

Herd parks `~/Packages`, so the site answers on http://statamic-distill--lab.test/ with no vhost step. The control panel is at `/cp`. The addon ships no control panel assets, so there is nothing to symlink into `public/vendor`.

## Structure

There are two kinds of test page, and every one is listed on the home page at `/`.

**Entries** in the `tests` collection, routed at `/tests/{slug}`. Each has its own blueprint in `resources/blueprints/collections/tests/` and its own template on its `template` key. All but `bard_html` import the `surface` fieldset (`resources/fieldsets/surface.yaml`), which holds every field shape Distill walks.

| Entry | Template | What it exercises |
| ----- | -------- | ----------------- |
| `/tests/kitchen-sink` | `tests/types` | The master table: `distill:page type="**"` with `info` type, path, name, parent path and depth for every item, over a builder (section, image, gallery, quote, video, cta, and a cards set whose Bard holds a card set replicator), a root Bard with sets, a typed Grid (`dtl_type: part`), an untyped Grid (`row:unknown`), assets, entries, terms, users, markdown, textarea and a list |
| `/tests/empty-fields` | `tests/types` | The same table over fields saved empty, sets with nothing filled in, and fields never saved |
| `/tests/disabled-sets` | `tests/disabled` | The old lab's `about-our-company` fixture, ported: 3 vs 4 sections and 0 vs 2 cards with `include_disabled`, each count marked PASS or FAIL |
| `/tests/bard-html` | `tests/bard-html` | Bard fields with `save_html`, stored as HTML strings |

**Kitchen sink surfaces**, registered in `routes/web.php` from the `surfaces` list in `config/lab.php`. Each mounts its template with `Route::statamic(..., ['load' => <kitchen-sink id>])`, so the Kitchen Sink entry is the page and every query reads it through `distill:page` and its field names, exactly as the docs write them.

| Surface | What it exercises |
| ------- | ----------------- |
| `/tests/paths-depth` | Path wildcards and alternatives, `depth`, `min_depth`, `max_depth`, `expand`, `include_source`, the `attrs.values` splice in Bard set paths, and `type="*"` |
| `/tests/relationships` | Assets, entries, terms and users from every depth, `unique` on and off, the `info:path` reported for duplicates, inline Bard images, and whether the page keeps an `info` supplement |
| `/tests/grid` | `paginate` with `:category:is="get:category"` and `:sort="get:sort"` (links for each query string), `as`, `no_results`, `total_results`, `distill:count`, `limit`, `offset`, `row:part` vs `row:unknown` |
| `/tests/bard` | Node and mark types, links, headings, inline images, set paths and each card's parent |
| `/tests/text-bard` | `distill:text`, `distill_text`, `distill:bard`, `distill_bard`, `bard_html`, `bard_text` and the `bard_items` headings recipe |
| `/tests/raw` | Inline arrays, stdClass objects, floats, a mixed array with a Carbon date, the list field, and variables named `text`, `bard` and `count` |
| `/tests/stills` | `app/Stills/Sections.php`, `app/Stills/Videos.php` (reads a `provider` parameter), `limit` with a still, and two stills at once |
| `/tests/search` | The `tests` index in `config/statamic/search.php`, results branching on `result_type` with `#id` anchors |
| `/tests/php` | A route closure printing `Distill::query()` results as plain text: array types, unsplit pipes, a `Value` source with `paginate`, and the supplement left on the source entry |

Every panel carries an **Expect** line saying what correct output is. Where a panel shows something else, that is a finding, listed below, not a broken test.

`distill_issue` (`/issue/{slug}`) is the repro slot: an empty collection whose blueprint imports the same `surface` fieldset and whose `issue` template prints the master table. The `places` collection exists to be linked to from the entries fields and CTAs.

## Demos and screenshots

The `demos` collection (`/demos/{slug}`, layout `demo`, template `demos/show`) holds one entry, **A day in Brighton**, written and styled as a real page: a builder with a hero, three sections of several paragraphs each with Bard bold and links, a gallery, a quote, three video sets and a cards set with a CTA inside its nested card replicator, plus a `kiosk_menu` Grid (`dtl_type: menu_item`) long enough to paginate.

**The demo exists to be photographed.** It is the source of the Statamic Marketplace gallery slides. Each slide has a page of its own under `/demos/brighton/{slug}` (the `demos` list in `config/lab.php`), holding exactly the code the slide shows and rendering its real output as a tight white card:

| Page | Slide |
| ---- | ----- |
| `/demos/brighton/images` | Find every image, captioned with `info:path` |
| `/demos/brighton/text` | `distill:text` over the whole builder, headings included, captured once and reused for a `safe_truncate` meta description and excerpt, a `word_count` and a `read_time`. The sections carry several paragraphs each so the numbers read like a real page. Section text is also what the search slide matches, so after changing it re-save the entry and check `/demos/brighton/search?q=sea` still lists the same sections in the same order |
| `/demos/brighton/grid?category=sweet` | The kiosk menu filtered, sorted and paginated |
| `/demos/brighton/search?q=sea` | Section results from the `sections` index |
| `/demos/brighton/php` | The PHP query in `routes/web.php`, run for real |

**The code on each page must match its slide character for character.** If one changes, change the other. The kiosk prices all have non-zero pence so `{{ price }}` prints them without `format_number`, which would push the slide's code line past what fits on a panel.

The capture pipeline is not in this lab. It is the `code-capture` skill in the website project, pointed at these URLs, and the slides are authored on the package entry there with the `code-slides` skill:

```
cd ~/Projects/jacksleight
.claude/skills/code-capture/scripts/capture statamic-distill
.claude/skills/code-capture/scripts/import  statamic-distill
.claude/skills/code-slides/scripts/preview  statamic-distill
```

**Demo copy is light and written from nobody's point of view**: plain guide-style text about Brighton, no narrator. The images in `public/assets/brighton/` are flat illustrations drawn for the lab as SVG and rasterised, so there is no licence question.

**Populate the `sections` index by saving the demo entry before capturing the search slide.** `search:update` indexes the same documents, but Comb keeps tied scores in insertion order, so a rebuild lists Palace Pier before Royal Pavilion where the slide, captured from a save, has them the other way round. Re-save it from the control panel, or with `Entry::find('eea709d1-127a-4f83-bf73-20102c801d6a')->save()` in tinker.

## Findings

Recorded from the lab on 2026-10-30, against the package's `feature/docs` branch, then fixed or settled on the package's `main` on 2026-10-31.

**Fixed on `main`**

- **`search:update` indexed no Distill items on Statamic 6.** Core's searchables return references from `provide()` there, and a rebuild resolves them through each provider's `find()`, while Statamic 5 returns objects. `ItemProvider::provide()` walked the reference strings and found nothing; it now resolves them and returns references when its source provider did.
- **Creating any entry threw a `TypeError` once an index listed a `distill:` searchable.** `Manager::processCurrentSource()` looked up the stored copy of a new entry, got null and processed it anyway, and `getSourceType(null)` made `restructureKeys()->only(null)` return every key. It now returns no items when there is no stored copy. Found while reproducing the `search:update` bug; a new `places` entry shows it.

- **A `distill:` searchable could replace the plain searchable beside it.** Statamic hands out one shared provider instance per searchable type, and `ItemProvider` called `setKeys()` on it, so with `['distill:collection:demos:sections', 'collection:places']` a rebuild indexed the `demos` entry in place of the three `places` entries. The sync queue hides it, because each insert job rebuilds the index's providers; it shows with `Queue::fake()`. `ItemProvider` now clones the provider it uses.

- **Saving an entry only indexed its items when the same index also listed a plain searchable for that collection.** `ItemProvider::contains()` asked the shared core provider with no keys, so it used whatever keys the last index built had left on it. It now checks the source against its own keys and asks a cloned provider configured with them. With the `tests` index cut down to `distill:collection:tests:sections` alone, saving the Disabled Sets entry indexes its three sections.

- **A still's items leaked into every other index on save.** The updater runs every still configured for the collection and offers each item to every index, and `contains()` never asked which still produced it. `Manager::processSource()` now dedupes items by path and records the stills that produced each one in a `stills` supplement, and `contains()` requires one of the index's own. A runtime index on the `videos` still beside `tests` gets only the Kitchen Sink's videos, and `tests` only its sections.

- **One stale Distill result broke the whole search.** `ItemProvider::find()` returned null for an indexed item whose path no longer existed (content changed without a save, such as a deploy), and core's `transformResults()` threw `Call to a member function toSearchResult() on null`. It now drops missing items, as core's `Entries::find()` does. A planted `builder.99` document in the `tests` index gave a 500 on `/tests/search` before and a 200 after. An item whose path now holds a different item still resolves to that one, which is the same staleness core shows for an entry.

- **`info:parent` was wrong for every item after the first expanded container.** `Collector::$parent` was set before descending into a replicator, Bard, Grid, set or row and never restored, so siblings inherited the last container walked. It is now restored on the way back up: in the Kitchen Sink `builder.1` and `builder.8` report `builder`, and root fields report none.

- **`distill:bard` broke on `save_html` Bard fields.** `Distill::extractBard()` flattened each field's raw value, and a `save_html` field's is an HTML string, so `| bard_html` threw `Cannot access offset of type string on string`. HTML strings are now converted to ProseMirror nodes the way core's `Bard::preProcess()` does, so the Bard HTML entry renders through `bard_html` with its heading and marks intact.

- **The source entry kept an `info` supplement after a query.** The collector set the supplement on the object it walked, the depth 0 entry included, and a supplement beats the entry's own data in augmentation, so an entry with a real `info` field lost it to Distill's `Info` for the rest of the request. Entries, terms, assets and users are now cloned before the supplement goes on; `/tests/relationships` and `/tests/php` both report none left on the source.

- **A Bard search field was indexed as rendered HTML.** `Item::getSearchValue()` returned the augmented `Value`, stored as its HTML string, so `?q=strong` on `/tests/search` matched the Arrival section through its `<strong>` tag. It now returns the raw value, as core's entries do, so a Bard field is indexed as its ProseMirror array and one index's `transformers` see the same shape from entries and items. Like core's, that array's node types and link hrefs are searchable; a transformer is the way to clean it.

**Refuted or narrowed**

- **`distill:count` ignoring `limit` and `offset` matches core.** `collection:count from="tests"` gives 4 with `limit="1"` and with `offset="2"`: core's `count()` skips `GetsQueryResults` just as `Items::count()` does. The tag docs' Counting section now says so.
- **Duplicate relations do not share an `info:path`.** Each resolved entry, term and asset is a fresh object (distinct `spl_object_id` for the two Royal Pavilion hits and the three seafront.jpg hits), so each keeps its own path, and `unique` keeps the first occurrence's. The shared-object worry only bites on objects the caller passes in, which is the supplement finding above.
- **The `mark:{type}` concatenation bug in the package's CLAUDE.md is already fixed**: marks come back as `mark:bold`, `mark:italic` and `mark:link`.
- **Bard inline images are missed by "find every image"**, as suspected: they are `node:image` items whose `attrs.src` is an `asset::` reference Distill does not resolve, so `type="asset:*"` never sees the gull in the Arrival section.

**Behaviour worth documenting**

- **`where('enabled', false)` matches every set**, not just disabled ones, because enabled sets have no `enabled` key and the comparison is loose (`null == false`). `whereNotNull('enabled')`, or `enabled:exists="true"` in the tag, isolates the disabled sets (`/tests/disabled-sets`, last two panels).
- **The README's Grid example returns nothing until a category is chosen.** With no `?category`, `:category:is="get:category"` becomes `where('category', '=', null)`; that is Statamic's own condition handling, the same as the collection tag.
- **The docs' "Query a raw array" example uses `distill:tags`**, but a list field is `value:list`, which Distill does not walk, so it returns nothing on a real `tags` field. It works on a raw array variable, and the example now uses `distill:sizes` over one.
- **Two stills on one query do not combine their types.** `still="sections|videos"` returns the videos: the second still's `type()` and `path()` replace the first's. The stills page now says so.
- **`distill:text` includes every text field**, URLs and CTA labels among them.
- **`text`, `bard` and `count` cannot be queried as `distill:{name}`.** The sub-tags win: with variables of those names in context, `distill:count` returns 0 and `distill:text` returns empty (`/tests/raw`). `from="count"` works. Left as it is, because an explicit sub-tag method always beats the wildcard in Statamic's tags; the tag docs' Basic Usage now says those names need `from`.

## Things to know

- **Entries are baked verbatim and must stay byte-stable.** Saving through the CP or tinker rewrites the file in blueprint field order and adds `updated_by` and `updated_at`. That changes nothing Distill sees, but bake the result deliberately or put the file back.
- **`users/author@example.test.yaml` is lab content**: the sample author the `authors` field points at, with no password. Every other user file, the skip user included, is git-ignored and created on demand.
- **Assets** are in `public/assets/brighton/`, container `assets`. Their `.meta` files are generated and not baked.
- **Antlers does not concatenate with `+` inside a partial's parameters**: `:note="name + ' / ' + price"` renders mangled. Interpolate instead: `note="{{ name }} / {{ price }}"`.
- **Pro is enabled** in `.env` by `statamic new`. The addon has no editions.

## Rebuilding

This lab is disposable, and everything in it worth keeping is baked into `.lab/` in the package repo, a flat mirror of these paths copied over a fresh `statamic new` shell. To rebuild it, run the `setup-lab` skill; it creates the shell, strips the boilerplate, copies the overlay over and runs `composer`, `npm install` and `npm run build`. Then re-save the demo entry to populate the `sections` index.

To add something that should survive a rebuild, re-run `setup-lab` with that instruction, so the change is made here, verified and baked in the same pass. Do not edit `.lab/` by hand, and never sync the whole lab into it.

**Changing demo content invalidates the marketplace slides.** Bake the change, then recapture and re-import in the website project, and check the slide's code still matches its page.

## Commands

- `npm run build` for the frontend (no dev server needed for captures)
- `herd php artisan statamic:stache:clear` after editing content files by hand

## Skip (local login)

Local-only login bypass from the machine's skip package (`~/Packages/skip`), configured in `.claude/skip.json`: `GET /!/skip/{handle}` logs in as `{handle}@example.test` and lands on `?redirect=` (a path on this site) or the handle's own `redirect`. Example: `/!/skip/admin`. A listed handle with no user yet is created on its first login.
