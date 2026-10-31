---
id: 7fe0eb7c-ca86-4c40-a1a3-774e7b18aaa3
blueprint: disabled_sets
title: 'Disabled Sets'
summary: 'A disabled Replicator set and a disabled Bard set wrapping enabled cards, counted with and without include_disabled.'
template: tests/disabled
builder:
  -
    id: lezxh9f6
    type: section
    enabled: true
    heading: 'The Lanes'
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Narrow twittens between North Street and the seafront.'
  -
    id: lezxiyji
    type: section
    enabled: true
    heading: 'North Laine'
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Vintage shops and cafés north of the Lanes.'
  -
    id: lezxj30n
    type: section
    enabled: true
    heading: Kemptown
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Independent shops east of the pier.'
  -
    id: lf9kxhbu
    type: section
    enabled: false
    heading: 'Hove (draft)'
content:
  -
    type: paragraph
    content:
      -
        type: text
        text: Bard
  -
    type: set
    attrs:
      id: nested-card-set-1
      enabled: false
      values:
        type: card_set
        cards:
          -
            id: nested-card-1
            type: card
            enabled: true
            title: 'Card One'
          -
            id: nested-card-2
            type: card
            enabled: true
            title: 'Card Two'
---
