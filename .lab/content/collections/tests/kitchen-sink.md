---
id: bb367573-1904-4039-b197-b0b071042914
blueprint: kitchen_sink
title: 'Kitchen Sink'
summary: 'Every field shape Distill walks, with the master table of every item it finds, typed and pathed.'
template: tests/types
builder:
  -
    id: ks-section-1
    type: section
    enabled: true
    heading: Arrival
    featured: true
    content:
      -
        type: heading
        attrs:
          level: 2
        content:
          -
            type: text
            text: 'Off the train'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Walk downhill from the station and you reach the '
          -
            type: text
            marks:
              -
                type: bold
            text: seafront
          -
            type: text
            text: ' in ten minutes, passing '
          -
            type: text
            marks:
              -
                type: link
                attrs:
                  href: 'entry::4b4b3c0b-ed6d-4f7b-b1d0-5e3351e6b4d3'
            text: 'the Lanes'
          -
            type: text
            text: ' on the way.'
      -
        type: image
        attrs:
          src: 'asset::assets::brighton/gull.jpg'
          alt: 'A gull on a post'
  -
    id: ks-image-1
    type: image
    enabled: true
    image: brighton/seafront.jpg
    caption: 'The seafront from the pebbles'
  -
    id: ks-gallery-1
    type: gallery
    enabled: true
    images:
      - brighton/beach-huts.jpg
      - brighton/deckchairs.jpg
      - brighton/seafront.jpg
  -
    id: ks-quote-1
    type: quote
    enabled: true
    text: 'Pebbles underfoot, gulls overhead and chips on the walk home.'
    cite: 'A Brighton day out'
  -
    id: ks-video-1
    type: video
    enabled: true
    url: 'https://www.youtube.com/watch?v=pier-at-dusk'
    title: 'The pier at dusk'
  -
    id: ks-video-2
    type: video
    enabled: true
    url: 'https://vimeo.com/beach-huts'
    title: 'Beach huts from the air'
  -
    id: ks-cta-1
    type: cta
    enabled: true
    label: 'Walk the pier'
    link: 039e238e-c811-4b28-88be-c4ca98739c0b
  -
    id: ks-cards-1
    type: cards
    enabled: true
    body:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'More to see.'
      -
        type: set
        attrs:
          id: ks-card-set-1
          values:
            type: card_set
            cards:
              -
                id: ks-card-1
                type: card
                enabled: true
                title: 'Hove Lawns'
                text: 'A long stretch of grass behind the beach huts.'
              -
                id: ks-card-2
                type: card
                enabled: true
                title: Kemptown
                text: 'Independent shops east of the pier.'
              -
                id: ks-card-cta-1
                type: cta
                enabled: true
                label: 'Visit the Pavilion'
                link: 4d93b202-3cd0-4c68-bdae-1fe0f5954386
  -
    id: ks-section-2
    type: section
    enabled: true
    heading: Evening
    featured: false
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'The arches under the promenade stay open late.'
content:
  -
    type: heading
    attrs:
      level: 2
    content:
      -
        type: text
        text: 'Root Bard'
  -
    type: paragraph
    content:
      -
        type: text
        text: 'A root Bard field with '
      -
        type: text
        marks:
          -
            type: italic
        text: italic
      -
        type: text
        text: ' and '
      -
        type: text
        marks:
          -
            type: link
            attrs:
              href: 'https://www.brighton-hove.gov.uk'
        text: 'an external link'
      -
        type: text
        text: .
  -
    type: set
    attrs:
      id: ks-callout-1
      values:
        type: callout
        text: 'Bring a jumper, even in July.'
  -
    type: set
    attrs:
      id: ks-card-set-2
      values:
        type: card_set
        cards:
          -
            id: ks-card-3
            type: card
            enabled: true
            title: 'Root card'
            text: 'A card inside a Bard set at the root.'
  -
    type: bulletList
    content:
      -
        type: listItem
        content:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'A list item'
parts_list:
  -
    id: ks-part-1
    name: 'Micro board'
    category: board
    price: 18.5
  -
    id: ks-part-2
    name: 'Mega board'
    category: board
    price: 42.0
  -
    id: ks-part-3
    name: 'Light sensor'
    category: sensor
    price: 3.2
  -
    id: ks-part-4
    name: 'Tilt sensor'
    category: sensor
    price: 2.75
  -
    id: ks-part-5
    name: 'Jumper wires'
    category: cable
    price: 4.0
  -
    id: ks-part-6
    name: 'USB cable'
    category: cable
    price: 5.5
  -
    id: ks-part-7
    name: 'Sound sensor'
    category: sensor
    price: 6.1
plain_grid:
  -
    id: ks-row-1
    label: Tide
    value: High
  -
    id: ks-row-2
    label: Wind
    value: Breezy
images:
  - brighton/the-lanes.jpg
  - brighton/seafront.jpg
places:
  - 4d93b202-3cd0-4c68-bdae-1fe0f5954386
  - 4b4b3c0b-ed6d-4f7b-b1d0-5e3351e6b4d3
topics:
  - seafront
  - piers
authors:
  - 9eed7365-4a47-4bfd-b2ec-5550de79dad5
notes: |-
  Markdown notes with **bold** text.

  - One
  - Two
excerpt: 'A textarea excerpt about the seafront.'
tags:
  - pebbles
  - piers
  - chips
---
