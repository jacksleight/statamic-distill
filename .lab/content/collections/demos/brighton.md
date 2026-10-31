---
id: eea709d1-127a-4f83-bf73-20102c801d6a
blueprint: brighton
title: 'A day in Brighton'
builder:
  -
    id: hero
    type: hero
    enabled: true
    image: brighton/seafront.jpg
  -
    id: the-lanes
    type: section
    enabled: true
    heading: 'The Lanes'
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'A tangle of narrow twittens between North Street and the seafront, the '
          -
            type: text
            marks:
              -
                type: bold
            text: Lanes
          -
            type: text
            text: ' are lined with jewellers, record shops and cafés.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Get lost on purpose, then follow the gulls '
          -
            type: text
            marks:
              -
                type: link
                attrs:
                  href: 'entry::4b4b3c0b-ed6d-4f7b-b1d0-5e3351e6b4d3'
            text: 'back to the sea'
          -
            type: text
            text: .
      -
        type: paragraph
        content:
          -
            type: text
            text: 'The streets date back to the old fishing village of Brighthelmstone, and their layout has barely changed since. Some alleys are only just wide enough for two people to pass, and the shopfronts lean in over them, so it feels more like a market than a high street.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Most of the jewellers cluster around Meeting House Lane, where windows full of antique rings and pocket watches sit beside newer workshops making pieces to order. A few doors down, the record shops trade in vinyl, cassettes and the odd box of old postcards.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'When it''s time for a break there are cafés on almost every corner, from tiny counters serving espresso through the window to tearooms with cake stands and mismatched china. Brighton Square, a small courtyard in the middle of it all, has benches and a fountain and is a good place to work out where you are.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Just north, across North Street, the North Laine is a different neighbourhood altogether: wider streets, painted houses, vintage clothes, comic shops and some of the best vegetarian cafés in the country. Give it an afternoon of its own if you can.'
  -
    id: palace-pier
    type: section
    enabled: true
    heading: 'The Palace Pier'
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Opened in 1899, the pier runs '
          -
            type: text
            marks:
              -
                type: bold
            text: '525 metres'
          -
            type: text
            text: ' out to sea, with a funfair at the far end and doughnuts all the way along.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Entry is free, and on a sunny weekend it can feel like half of Sussex has had the same idea. Arrive early in the morning and the boards are quiet, with only anglers and joggers for company and the arcades still waking up.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Halfway along, the arcades give way to deckchairs, fish and chip kiosks and stalls selling sticks of rock with Brighton written all the way through. The doughnuts are fried to order and come in paper bags, still hot, with a generous coating of sugar.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'The funfair at the end has a helter skelter, a ghost train and a handful of rides that spin out over the water, which looks a long way down from the top. Smaller children tend to prefer the carousel and the dodgems.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Look west from the end and you can make out what is left of the West Pier, which burned in 2003 and now stands alone in the water, a favourite with photographers at dusk and with starlings on winter evenings.'
  -
    id: gallery
    type: gallery
    enabled: true
    images:
      - brighton/beach-huts.jpg
      - brighton/deckchairs.jpg
      - brighton/gull.jpg
  -
    id: royal-pavilion
    type: section
    enabled: true
    heading: 'The Royal Pavilion'
    content:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Built as a seaside retreat for George IV, the '
          -
            type: text
            marks:
              -
                type: link
                attrs:
                  href: 'entry::4d93b202-3cd0-4c68-bdae-1fe0f5954386'
            text: Pavilion
          -
            type: text
            text: ' pairs Indian domes outside with '
          -
            type: text
            marks:
              -
                type: bold
            text: 'Chinese-inspired rooms'
          -
            type: text
            text: ' within.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'George IV first came to Brighton as Prince of Wales in 1783, on the advice of his doctors, and kept coming back. Over the next forty years a modest farmhouse grew into the palace that stands today, finished by the architect John Nash in the 1820s.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Inside, the Banqueting Room has a huge chandelier hanging from the claws of a silver dragon, and the Great Kitchen still holds the copper pans and palm tree columns that impressed visitors at the time. The Music Room, painted red and gold under a ceiling of gilded scales, is the most extravagant of all.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'The gardens around it are free to wander and have been replanted to their Regency design, with winding paths, flowering shrubs and plenty of benches. Queen Victoria sold the whole estate to the town in 1850, which is why it is still open to everyone.'
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Allow at least an hour for the rooms, and book ahead in the summer holidays. The museum and art gallery next door are part of the same estate, with collections of twentieth century furniture, fashion and local history.'
  -
    id: quote
    type: quote
    enabled: true
    text: 'Pebbles underfoot, gulls overhead and chips on the walk home.'
    cite: 'A Brighton day out'
  -
    id: pier-at-dusk
    type: video
    enabled: true
    url: 'https://www.youtube.com/watch?v=pier-at-dusk'
    title: 'The pier at dusk'
  -
    id: beach-huts
    type: video
    enabled: true
    url: 'https://vimeo.com/beach-huts'
    title: 'Beach huts from the air'
  -
    id: starlings
    type: video
    enabled: true
    url: 'https://www.youtube.com/watch?v=starlings'
    title: 'Starlings at sunset'
  -
    id: more
    type: cards
    enabled: true
    body:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Still got time? Walk west along the promenade to Hove, or east to Kemptown.'
      -
        type: set
        attrs:
          id: more-cards
          values:
            type: card_set
            cards:
              -
                id: hove-lawns
                type: card
                enabled: true
                title: 'Hove Lawns'
                text: 'A long stretch of grass behind the beach huts.'
              -
                id: kemptown
                type: card
                enabled: true
                title: Kemptown
                text: 'Independent shops and cafés east of the pier.'
              -
                id: visit-pavilion
                type: cta
                enabled: true
                label: 'Visit the Pavilion'
                link: 4d93b202-3cd0-4c68-bdae-1fe0f5954386
kiosk_menu:
  -
    id: fish-and-chips
    name: 'Fish and chips'
    category: savoury
    price: 9.45
  -
    id: chips
    name: Chips
    category: savoury
    price: 3.85
  -
    id: cockles
    name: Cockles
    category: savoury
    price: 4.25
  -
    id: hot-dog
    name: 'Hot dog'
    category: savoury
    price: 5.15
  -
    id: calamari
    name: Calamari
    category: savoury
    price: 6.45
  -
    id: doughnuts
    name: Doughnuts
    category: sweet
    price: 4.35
  -
    id: soft-serve
    name: 'Soft serve'
    category: sweet
    price: 3.15
  -
    id: rock
    name: 'Stick of rock'
    category: sweet
    price: 2.25
  -
    id: candyfloss
    name: Candyfloss
    category: sweet
    price: 2.95
  -
    id: churros
    name: Churros
    category: sweet
    price: 4.75
  -
    id: tea
    name: Tea
    category: drinks
    price: 2.15
  -
    id: coffee
    name: Coffee
    category: drinks
    price: 3.25
  -
    id: lemonade
    name: Lemonade
    category: drinks
    price: 2.85
  -
    id: hot-chocolate
    name: 'Hot chocolate'
    category: drinks
    price: 3.45
---
