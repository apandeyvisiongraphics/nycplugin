#!/usr/bin/env python3
"""Apply approved post-publish fixes (SEO queue items) as drafts. Dev-only, stdlib only.

Usage:
    python3 -I scripts/apply_fixes.py inbox/reports/fixes-{date}.json            # build drafts
    python3 -I scripts/apply_fixes.py inbox/reports/fixes-{date}.json --publish  # after approval

Published pages are never edited in place. For every content file listed in the fixes config the
ops are applied to a copy of the LIVE file, written to "{file}.draft.json", and the route gets the
usual draft_* manifest keys, so admins review the change at {route}?vgnyc_preview=1 while the live
page stays as it is. Running it again rebuilds the drafts from the live files (same output).

--publish moves each draft over its live file (the old file is kept in legacy/superseded-{batch}/),
moves draft_title/description into the main keys and drops the draft_* keys.

Config:
{
  "batch": "queue-2026-12-09",
  "files": { "content/pages/x.json": [op, ...] },
  "meta":  { "/nyc/x/": {"title": "..."} },        approved meta edits (become draft_title / draft_description)
  "alts":  { "slot-id": "alt text" },               written to content/images.json (only where the alt is empty)
  "remove_routes": { "/nyc/old/": "/nyc/new/" }     301 target; route leaves the manifest, content goes to legacy/
}
Ops (each must match exactly once, or the run stops and nothing is written):
  {"op": "insert_after", "find": "<exact html>", "html": "<html to insert right after it>"}
  {"op": "link", "find": "<exact html around the words>", "text": "words", "href": "/nyc/..."}
        links the words inside that spot; a writer's <strong> around them is replaced by the link.
        "all": true links every spot that matches "find" (e.g. the same bold phrase in two sections).
  {"op": "append", "section": "<h2>", "item": "<card title>"?, "field": "html|intro_html|after_html", "html": "..."}
        adds html at the end of the field (inside the last </p> when "inline": true).
  {"op": "add_item", "section": "<h2>", "after": "<card title>", "item": {...}}
  {"op": "replace_href", "from": "/nyc/old/", "to": "/nyc/new/"}   every occurrence in the file
"""
import json
import os
import re
import shutil
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.insert(0, os.path.join(ROOT, 'scripts'))
from build_pages import jstr, manifest, update_manifest  # noqa: E402

DRAFT_KEYS = ('draft_template', 'draft_content', 'draft_title', 'draft_description', 'draft_image')


class FixError(Exception):
    pass


def strings(o, path=()):
    """Every string field of a JSON value as (path, value)."""
    if isinstance(o, dict):
        for k, v in o.items():
            yield from strings(v, path + (k,))
    elif isinstance(o, list):
        for i, v in enumerate(o):
            yield from strings(v, path + (i,))
    elif isinstance(o, str):
        yield path, o


def put(o, path, value):
    for k in path[:-1]:
        o = o[k]
    o[path[-1]] = value


def one(hits, what):
    if len(hits) != 1:
        raise FixError('%s: expected 1 match, found %d' % (what, len(hits)))
    return hits[0]


def section(data, h2):
    return one([s for s in data.get('sections', []) if s.get('h2') == h2], 'section "%s"' % h2)


def items_of(sec):
    return sec.get('items') or [it for g in sec.get('groups', []) for it in g.get('items', [])]


def apply_op(data, op):
    kind = op['op']
    if kind == 'insert_after':
        path, s = one([(p, s) for p, s in strings(data) for _ in range(s.count(op['find']))],
                      'insert_after "%s"' % op['find'][:60])
        if op['html'] in s:
            raise FixError('insert_after "%s": already applied in the live file' % op['find'][:60])
        put(data, path, s.replace(op['find'], op['find'] + op['html'], 1))
    elif kind == 'link':
        hits = [(p, s) for p, s in strings(data) for _ in range(s.count(op['find']))]
        if not op.get('all'):
            one(hits, 'link "%s"' % op['text'])
        elif not hits:
            raise FixError('link "%s": no match' % op['text'])
        words = re.escape(op['text'])
        for path, s in dict(hits).items():
            def linked(m):
                new, n = re.subn(r'(?:<strong>)?%s(?:</strong>)?' % words, '<a href="%s">%s</a>' % (op['href'], op['text']), m.group(0), count=1)
                if not n:
                    raise FixError('link "%s": words not inside "%s"' % (op['text'], op['find'][:60]))
                return new
            put(data, path, re.sub(re.escape(op['find']), linked, s))
    elif kind == 'append':
        target = section(data, op['section'])
        if op.get('item'):
            target = one([it for it in items_of(target) if it.get('title') == op['item']], 'card "%s"' % op['item'])
        field = op.get('field', 'html')
        cur = target.get(field, '')
        if op.get('inline'):
            if not cur.endswith('</p>'):
                raise FixError('append inline: %s does not end with </p>' % field)
            target[field] = cur[:-4] + op['html'] + '</p>'
        else:
            target[field] = cur + op['html']
    elif kind == 'add_item':
        sec = section(data, op['section'])
        items = sec['items']
        i = one([i for i, it in enumerate(items) if it.get('title') == op['after']], 'card "%s"' % op['after'])
        items.insert(i + 1, op['item'])
    elif kind == 'replace_href':
        # links inside html, or a link field whose whole value is the URL (service pages: "href": "/nyc/...")
        whole = re.compile(r'^%s(?=#|$)' % re.escape(op['from']))
        hits = [(p, s) for p, s in strings(data) if 'href="%s' % op['from'] in s or whole.match(s)]
        if not hits:
            raise FixError('replace_href %s: no match' % op['from'])
        for path, s in hits:
            s = whole.sub(op['to'], s)
            put(data, path, s.replace('href="%s"' % op['from'], 'href="%s"' % op['to']).replace('href="%s#' % op['from'], 'href="%s#' % op['to']))
    else:
        raise FixError('unknown op "%s"' % kind)


def apply_ops(data, ops):
    for op in ops:
        apply_op(data, op)
    return data


def draft_path(content):
    return re.sub(r'\.json$', '.draft.json', content)


def route_for(pages, content):
    return one([r for r, p in pages.items() if p.get('content') == content], 'manifest route for %s' % content)


def remove_route(route):
    path = os.path.join(ROOT, 'data', 'manifest.php')
    lines = open(path, encoding='utf-8').read().split('\n')
    start = lines.index('  %s: {' % jstr(route))
    end = next(i for i in range(start, len(lines)) if lines[i] in ('  }', '  },'))
    if lines[end] == '  }':  # last entry: the one before it closes the object now
        lines[start - 1] = '  }'
    del lines[start:end + 1]
    with open(path, 'w', encoding='utf-8') as f:
        f.write('\n'.join(lines))


def build(cfg):
    pages = manifest()
    files = dict(cfg.get('files', {}))
    for route in cfg.get('meta', {}):  # a meta-only fix still needs a draft to preview
        files.setdefault(pages[route]['content'], [])
    out = {}
    for content, ops in files.items():
        route = route_for(pages, content)
        with open(os.path.join(ROOT, content), encoding='utf-8') as f:
            data = json.load(f)
        try:
            apply_ops(data, ops)
        except FixError as e:
            sys.exit('%s: %s' % (content, e))
        out[content] = (route, data)
    for content, (route, data) in out.items():
        draft = draft_path(content)
        with open(os.path.join(ROOT, draft), 'w', encoding='utf-8') as f:
            json.dump(data, f, ensure_ascii=False, indent=2)
            f.write('\n')
        page = pages[route]
        meta = cfg.get('meta', {}).get(route, {})
        fields = {'draft_template': page.get('template', 'landing'), 'draft_content': draft,
                  'draft_title': meta.get('title', page.get('title', '')),
                  'draft_description': meta.get('description', page.get('description', ''))}
        update_manifest(route, fields, new=False, remove=DRAFT_KEYS)
        n = len(cfg.get('files', {}).get(content, []))
        print('%-48s %-34s %d ops%s' % (route, draft, n, ' + meta' if meta else ''))
    reg_path = os.path.join(ROOT, 'content', 'images.json')
    registry = json.load(open(reg_path, encoding='utf-8'))
    set_alts = 0
    for sid, alt in cfg.get('alts', {}).items():
        if sid not in registry:
            sys.exit('alts: no image slot %s' % sid)
        if registry[sid].get('alt') not in ('', alt):
            sys.exit('alts: %s already has alt "%s"' % (sid, registry[sid]['alt']))
        set_alts += registry[sid].get('alt') != alt
        registry[sid]['alt'] = alt
    with open(reg_path, 'w', encoding='utf-8') as f:
        json.dump(registry, f, ensure_ascii=False, indent=2)
        f.write('\n')
    print('alt text: %d slots set (%d in config)' % (set_alts, len(cfg.get('alts', {}))))
    legacy = os.path.join(ROOT, 'legacy', 'superseded-' + cfg['batch'])
    for route, target in cfg.get('remove_routes', {}).items():
        page = manifest().get(route)
        if page is None:
            print('%-48s already removed (301 to %s)' % (route, target))
            continue
        src = os.path.join(ROOT, page['content'])
        dst = os.path.join(legacy, page['content'])
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.move(src, dst)
        remove_route(route)
        print('%-48s removed, content moved to %s (301 to %s)' % (route, os.path.relpath(dst, ROOT), target))


def publish(cfg):
    pages = manifest()
    legacy = os.path.join(ROOT, 'legacy', 'superseded-' + cfg['batch'])
    for route, page in pages.items():
        draft = page.get('draft_content', '')
        if not draft.endswith('.draft.json'):
            continue
        content = page['content']
        if draft != draft_path(content):
            sys.exit('%s: draft %s does not belong to %s' % (route, draft, content))
        dst = os.path.join(legacy, content)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(os.path.join(ROOT, content), dst)
        shutil.move(os.path.join(ROOT, draft), os.path.join(ROOT, content))
        fields = {'title': page['draft_title'], 'description': page['draft_description']}
        update_manifest(route, fields, new=False, remove=DRAFT_KEYS)
        print('published %s' % route)


def main():
    args = sys.argv[1:]
    paths = [a for a in args if a.endswith('.json')]
    if len(paths) != 1:
        sys.exit(__doc__)
    cfg = json.load(open(paths[0], encoding='utf-8'))
    publish(cfg) if '--publish' in args else build(cfg)


if __name__ == '__main__':
    main()
