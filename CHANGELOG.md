# Changelog

## 1.3.1 (Unreleased)

- [fix] Tag min_depth and max_depth parameters had no effect
- [fix] Saving a new entry failing when a Distill searchable is configured
- [fix] Search index rebuilds indexing no items on Statamic 6
- [fix] Distill searchables overwriting the keys of other searchables
- [fix] Items only being indexed on save alongside a plain searchable
- [fix] Items from one index's still being indexed in every other
- [fix] Search results failing when an indexed item no longer exists
- [fix] Bard fields being indexed as rendered HTML
- [fix] Info parent not being restored after leaving a container
- [fix] Bard tag failing on Bard fields saved as HTML
- [fix] Info supplement being left on the source entry

## 1.3.0 (2026-08-24)

- [new] Improved query performance
- [fix] Include disabled sets option not applying
- [fix] Bard mark types missing their type name

## 1.2.0 (2026-04-30)

- [new] Option to include disabled replicator and bard sets in results

## 1.1.1 (2025-11-28)

- [fix] Internal value method

## 1.1.0 (2025-11-27)

- [new] Field handle/value index is included in info data 
- [fix] Bard node paths missing `content` keys

## 1.0.0 (2025-11-27)

- [new] Support all object classes and other unknown values 
- [new] Support modifiers in Antlers
- Statamic 5+ is now required

## 0.8.5 (2025-11-06)

- [fix] Unknown double type when passing floats again

## 0.8.4 (2025-11-06)

- [fix] Unknown double type when passing floats

## 0.8.3 (2025-09-05)

- Statamic 6 support

## 0.8.2 (2024-12-10)

- [fix] Incorrect bard set value paths
- [fix] Error when using where conditions
- [fix] Uncollected parent references

## 0.8.1 (2024-11-28)

- [fix] Bard set key paths

## 0.8.0 (2024-07-12)

- [new] Ability to fetch only unique items

## 0.7.2 (2024-06-30)

- [fix] Bard fields with string values by @edalzell

## 0.7.1 (2024-06-17)

- [fix] Extract bard/text augmentation regression with Statamic 4

## 0.7.0 (2024-05-28)

- [fix] Add some resiliency by @edalzell
- [new] Blade/PHP only distill_text modifier

## 0.6.4 (2024-05-10)

- [fix] Augmentation error with Statamic 5

## 0.6.3 (2024-05-07)

- Statamic 5 support

## 0.6.2 (2024-04-08)

- [fix] Support for `Values` objects

## 0.6.1 (2023-11-08)

- [fix] Error when no Distill searchables are configured

## 0.6.0 (2023-10-30)

- Distill is now completely free and MIT licenced!

## 0.5.0 (2023-08-18)

- [new] {{ distill:text }} tag that extracts plain text
- [fix] Fix search key mapping error

## 0.4.3 (2023-08-14)

- [fix] Error when distilling sets that have no fields

## 0.4.2 (2023-06-08)

- [fix] Error using `distill:bard` with an empty Bard field

## 0.4.1 (2023-06-05)

- [fix] Using `distill:bard` with a Bard field as the source

## 0.4.0 (2023-05-31)

- [new] Blade/PHP only distill_bard modifier
- [break] Removed `is_distilled` variable, use `result_type` instead

## 0.3.1 (2023-05-29)

- [fix] Missing edition data

## 0.3.0 (2023-04-24)

- [break] Expanded `entry`, `term` and `asset` type values

## 0.2.0 (2023-04-18)

- [new] Add `Distill:bard()` method
- [break] Renamed `Distill:from()` method to `Distill:query()`

## 0.1.1 (2023-04-05)

- [fix] Undefined array key error when no Stills exist
- [fix] Unknown StatusQueryBuilder object error

## 0.1.0 (2023-03-29)

- Initial release 🚀
