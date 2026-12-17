import sys, re, os
sys.path.insert(0, os.path.dirname(__file__))
import edits_a, edits_b
E = {**edits_a.E, **edits_b.E}
base = '/private/tmp/claude-501/s/196992536052/scratchpad/small'
for pid, reps in E.items():
    s = open(f'{base}/src/{pid}.html', encoding='utf-8').read()
    for old, new in reps:
        c = s.count(old)
        assert c == 1, (pid, c, old[:70])
        s = s.replace(old, new)
    assert '–' not in s and '—' not in s, pid
    assert '<h1' not in s.lower(), pid
    opens = re.findall(r'<!-- wp:([a-z-]+)', s); closes = re.findall(r'<!-- /wp:([a-z-]+)', s)
    from collections import Counter
    assert Counter(opens) == Counter(closes), (pid, Counter(opens)-Counter(closes), Counter(closes)-Counter(opens))
    open(f'{base}/out/{pid}.html', 'w', encoding='utf-8').write(s)
    print(pid, len(reps), 'edits ok')
