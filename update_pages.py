#!/usr/bin/env python3
"""
update_pages.py
Bulk-updates all ADGNext HTML pages to use the global components.js
header/footer placeholders instead of hardcoded markup.

Skips: index.html (already done), monthly.html, yearly.html (WP 404 pages)
"""

import re
import os

BASE = os.path.dirname(os.path.abspath(__file__))

# Pages to skip entirely
SKIP = {'index.html', 'monthly.html', 'yearly.html'}

# ── Regex patterns for the header block ───────────────────────────────────
# Pattern A: pages that have HTML comment markers around the header
HEADER_COMMENT_RE = re.compile(
    r'<!--\s*Start Header Section\s*-->.*?<!--\s*End Header Section\s*-->',
    re.DOTALL | re.IGNORECASE
)

# Pattern B: bare <header …>…</header> without comment markers
HEADER_BARE_RE = re.compile(
    r'<header\b[^>]*>.*?</header>',
    re.DOTALL | re.IGNORECASE
)

# ── Regex patterns for the footer block ───────────────────────────────────
# Pattern A: pages that have HTML comment markers around the footer
FOOTER_COMMENT_RE = re.compile(
    r'<!--\s*Start Footer Section\s*-->.*?<!--\s*End Footer Section\s*-->',
    re.DOTALL | re.IGNORECASE
)

# Pattern B: bare <footer …>…</footer> without comment markers
# Also sweeps up any trailing <style> block that was part of the old footer
FOOTER_BARE_RE = re.compile(
    r'<footer\b[^>]*>.*?</footer>(\s*<style>.*?</style>)?',
    re.DOTALL | re.IGNORECASE
)

# ── Replacement strings ───────────────────────────────────────────────────
HEADER_PLACEHOLDER = '    <div id="adgnext-header"></div>'
FOOTER_PLACEHOLDER = '    <div id="adgnext-footer"></div>'

# ── Script injection ──────────────────────────────────────────────────────
# components.js must come BEFORE jquery.min.js
JQUERY_RE = re.compile(
    r'(\s*<script\s+src=["\'](?:\.\./)*assets/js/jquery\.min\.js["\']></script>)',
    re.IGNORECASE
)
COMPONENTS_TAG = '\n    <script src="assets/js/components.js"></script>'


def fix_blog_duplicate(content):
    """blog.html contains two concatenated HTML documents. Keep only the second."""
    second = content.find('<!DOCTYPE html>', 10)
    if second != -1:
        content = content[second:]
    return content


def relative_assets(content, depth):
    """
    If the file is in a subdirectory, rewrite asset paths.
    depth=0 → root (no change needed)
    """
    if depth == 0:
        return content
    prefix = '../' * depth
    # Rewrite href/src that start with assets/
    content = re.sub(r'((?:href|src)=["\'])assets/', r'\g<1>' + prefix + 'assets/', content)
    return content


def process_file(filepath):
    filename = os.path.basename(filepath)
    if filename in SKIP:
        print(f'  SKIP  {filename}')
        return

    with open(filepath, 'r', encoding='utf-8', errors='replace') as f:
        content = f.read()

    original = content

    # Fix blog.html duplicate document
    if filename == 'blog.html':
        content = fix_blog_duplicate(content)

    # ── Replace header ────────────────────────────────────────────────
    if HEADER_COMMENT_RE.search(content):
        content = HEADER_COMMENT_RE.sub(HEADER_PLACEHOLDER, content, count=1)
    elif HEADER_BARE_RE.search(content):
        content = HEADER_BARE_RE.sub(HEADER_PLACEHOLDER, content, count=1)
    else:
        print(f'  WARN  {filename}: no header found, skipping header replacement')

    # ── Replace footer ────────────────────────────────────────────────
    if FOOTER_COMMENT_RE.search(content):
        content = FOOTER_COMMENT_RE.sub(FOOTER_PLACEHOLDER, content, count=1)
    elif FOOTER_BARE_RE.search(content):
        content = FOOTER_BARE_RE.sub(FOOTER_PLACEHOLDER, content, count=1)
    else:
        print(f'  WARN  {filename}: no footer found, skipping footer replacement')

    # ── Inject components.js script tag before jquery ─────────────────
    if 'components.js' not in content:
        if JQUERY_RE.search(content):
            content = JQUERY_RE.sub(COMPONENTS_TAG + r'\1', content, count=1)
        else:
            print(f'  WARN  {filename}: jquery tag not found, components.js not injected')

    if content != original:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f'  OK    {filename}')
    else:
        print(f'  NOOP  {filename} (no changes needed)')


def main():
    html_files = sorted([
        f for f in os.listdir(BASE)
        if f.endswith('.html') and os.path.isfile(os.path.join(BASE, f))
    ])

    print(f'Processing {len(html_files)} HTML files in {BASE}\n')
    for fname in html_files:
        process_file(os.path.join(BASE, fname))
    print('\nDone.')


if __name__ == '__main__':
    main()
