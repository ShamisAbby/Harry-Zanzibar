# -*- coding: utf-8 -*-
"""Pre-deploy Blade validator.

Catches the two failure modes that have taken this site down before:
  1. a directive glued to a word (`Kinder@if(...)`) -- Blade only compiles a
     directive at a \\B position, so the @if stays literal text while its
     @endif compiles, producing "unexpected token endif";
  2. mismatched or unclosed block directives.
Run before every deploy:  python3 tools/blade-check.py
"""
import re, pathlib, sys

# NOTE: several Blade directives are closed by @endif rather than a matching
# @end<name> -- @hasSection, @sectionMissing and @unlessrole among them. CLOSE
# therefore maps each closing tag to the SET of openers it may legally close.
OPEN  = {'if':'endif','hasSection':'endif','sectionMissing':'endif',
         'unless':'endunless','foreach':'endforeach','forelse':'endforelse',
         'for':'endfor','while':'endwhile','switch':'endswitch','isset':'endisset',
         'auth':'endauth','guest':'endguest','php':'endphp','section':'endsection',
         'push':'endpush','prepend':'endprepend','once':'endonce','verbatim':'endverbatim',
         'can':'endcan','cannot':'endcannot','error':'enderror','env':'endenv',
         'production':'endproduction'}
CLOSE = {}
for _o, _c in OPEN.items():
    CLOSE.setdefault(_c, set()).add(_o)
GLUED = re.compile(r'(?<=\w)@(if|endif|else|elseif|foreach|endforeach|for|endfor|unless|'
                   r'endunless|php|endphp|isset|endisset|section|endsection|push|endpush|'
                   r'json|csrf|forelse|endforelse)\b')

def args_at(src,i):
    while i<len(src) and src[i] in ' \t\n': i+=1
    if i>=len(src) or src[i]!='(': return None
    d=0;q=None;j=i
    while j<len(src):
        c=src[j]
        if q:
            if c=='\\': j+=2; continue
            if c==q: q=None
        else:
            if c in '\'"': q=c
            elif c=='(': d+=1
            elif c==')':
                d-=1
                if d==0: return src[i+1:j]
        j+=1
    return None

def top_comma(s):
    d=0;q=None;i=0
    while i<len(s):
        c=s[i]
        if q:
            if c=='\\': i+=2; continue
            if c==q: q=None
        else:
            if c in '\'"': q=c
            elif c in '([{': d+=1
            elif c in ')]}': d-=1
            elif c==',' and d==0: return True
        i+=1
    return False

PHP_BLOCK = re.compile(r'@php\b(?!\s*\()(.*?)@endphp', re.S)
BLADE_COMMENT = re.compile(r'\{\{--.*?--\}\}', re.S)

def check(path):
    raw=pathlib.Path(path).read_text(encoding='utf-8')
    probs0=[]
    # Laravel extracts @php blocks BEFORE stripping Blade comments, so a
    # {{-- --}} inside one survives into the compiled PHP and fatals the page.
    for m in PHP_BLOCK.finditer(raw):
        for c in BLADE_COMMENT.finditer(m.group(1)):
            probs0.append(('BLADE COMMENT INSIDE @php (PHP parse error - use /* */)',
                           raw[:m.start(1)+c.start()].count(chr(10))+1))
    probs=probs0+[('GLUED DIRECTIVE @%s (Blade will not compile it)'%m.group(1),
            raw[:m.start()].count('\n')+1) for m in GLUED.finditer(raw)]
    src=re.sub(r'\{\{--.*?--\}\}', lambda m:'\n'*m.group(0).count('\n'), raw, flags=re.S)
    stack=[]
    for m in re.finditer(r'@(\w+)', src):
        d=m.group(1); line=src[:m.start()].count('\n')+1
        if d in OPEN:
            a=args_at(src,m.end())
            if d=='php' and a is not None: continue
            if d=='section' and a is not None and top_comma(a): continue
            if d in ('if','elseif','unless','foreach','forelse','for','while','switch',
                     'isset','can','cannot','error','hasSection','sectionMissing',
                     'env') and a is None: continue
            stack.append((d,line))
        elif d in CLOSE:
            if not stack: probs.append(('@%s with nothing open'%d,line)); continue
            got,ol=stack.pop()
            if got not in CLOSE[d]:
                probs.append(('@%s closes @%s opened line %d'%(d,got,ol),line)); stack.append((got,ol))
    probs += [('@%s never closed'%d,l) for d,l in stack]
    return probs

bad=0
root=pathlib.Path(sys.argv[1] if len(sys.argv)>1 else 'resources/views')
for f in sorted(root.rglob('*.blade.php')):
    if '.bak' in f.name: continue
    for why,line in check(str(f)):
        print('%s:%d  %s' % (f,line,why)); bad+=1
print('FAIL: %d problem(s)'%bad if bad else 'PASS: all Blade templates compile')
sys.exit(1 if bad else 0)
