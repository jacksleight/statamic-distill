---
id: ef54f372-6686-4f30-9003-02b71e8ec776
blueprint: bard_html
title: 'Bard HTML'
summary: 'Bard fields with save_html on, stored as HTML strings rather than ProseMirror, so there are no nodes or marks to walk.'
template: tests/bard-html
content: '<h2>Saved as HTML</h2><p>The <strong>Palace Pier</strong> stays open late in summer.</p>'
builder:
  -
    id: bh-section-1
    type: section
    enabled: true
    heading: 'HTML section'
    content: '<p>A section whose Bard is <em>also</em> saved as HTML.</p>'
---
