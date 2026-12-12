# -*- coding: utf-8 -*-
"""Bracket/quote balance check for PHP, skipping comments and heredocs.

A naive scanner trips on apostrophes inside comments ("Harry's") and on braces
inside interpolated strings, so both are skipped explicitly here.
"""
import pathlib, sys, re

def scan(src):
    d = {'{': 0, '[': 0, '(': 0}
    close = {'}': '{', ']': '[', ')': '('}
    i, n = 0, len(src)
    q = None
    heredoc = None
    while i < n:
        c = src[i]
        if heredoc:
            m = re.match(r'\n\s*' + re.escape(heredoc) + r'\b', src[i:])
            if m:
                i += m.end(); heredoc = None; continue
            i += 1; continue
        if q:
            if c == '\\':
                i += 2; continue
            if c == q:
                q = None
            i += 1; continue
        # comments
        if src.startswith('//', i) or c == '#':
            j = src.find('\n', i); i = n if j < 0 else j; continue
        if src.startswith('/*', i):
            j = src.find('*/', i + 2); i = n if j < 0 else j + 2; continue
        # heredoc / nowdoc
        m = re.match(r'<<<[\'"]?(\w+)[\'"]?\n', src[i:])
        if m:
            heredoc = m.group(1); i += m.end(); continue
        if c in '\'"':
            q = c; i += 1; continue
        if c in d: d[c] += 1
        elif c in close: d[close[c]] -= 1
        i += 1
    return d, q

bad = 0
targets = sys.argv[1:] or [str(p) for p in pathlib.Path('app').rglob('*.php')]
for f in targets:
    p = pathlib.Path(f)
    if not p.is_file(): continue
    d, q = scan(p.read_text(encoding='utf-8'))
    ok = all(v == 0 for v in d.values()) and q is None
    if not ok:
        bad += 1
        print(f'  BAD {f}  {d}  unterminated_quote={q}')
print('PASS: PHP brackets balanced' if not bad else f'FAIL: {bad} file(s)')
sys.exit(1 if bad else 0)
