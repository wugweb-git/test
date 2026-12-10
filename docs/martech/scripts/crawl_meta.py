import sys, re, json, csv, urllib.request, urllib.error
from html.parser import HTMLParser
from concurrent.futures import ThreadPoolExecutor
UA={"User-Agent":"Mozilla/5.0 (compatible; WugwebAudit/1.0)"}
class P(HTMLParser):
    def __init__(s):
        super().__init__(); s.title="";s.in_t=False;s.m={};s.canon="";s.h1=[];s.in_h1=False;s.ld=[];s.in_ld=False;s.links=[]
    def handle_starttag(s,t,a):
        a=dict(a)
        if t=="title": s.in_t=True
        elif t=="meta":
            k=a.get("name") or a.get("property")
            if k: s.m[k.lower()]=a.get("content","")
        elif t=="link" and a.get("rel")=="canonical": s.canon=a.get("href","")
        elif t=="h1": s.in_h1=True; s.h1.append("")
        elif t=="script" and a.get("type")=="application/ld+json": s.in_ld=True; s.ld.append("")
    def handle_endtag(s,t):
        if t=="title": s.in_t=False
        elif t=="h1": s.in_h1=False
        elif t=="script": s.in_ld=False
    def handle_data(s,d):
        if s.in_t: s.title+=d
        if s.in_h1 and s.h1: s.h1[-1]+=d
        if s.in_ld and s.ld: s.ld[-1]+=d
def fetch(u):
    try:
        r=urllib.request.urlopen(urllib.request.Request(u,headers=UA),timeout=25)
        body=r.read().decode("utf8","ignore"); code=r.status; final=r.geturl()
    except urllib.error.HTTPError as e:
        return dict(url=u,status=e.code,final=u)
    except Exception as e:
        return dict(url=u,status="ERR "+str(e)[:60],final=u)
    p=P(); p.feed(body)
    types=[]
    for j in p.ld:
        types+=re.findall(r'"@type"\s*:\s*"([^"]+)"',j)
    return dict(url=u,status=code,final=final,title=p.title.strip(),desc=p.m.get("description",""),
        canonical=p.canon,robots=p.m.get("robots",""),og_title=p.m.get("og:title",""),og_desc=p.m.get("og:description",""),
        og_image=p.m.get("og:image",""),og_type=p.m.get("og:type",""),h1=" | ".join(x.strip() for x in p.h1),jsonld=",".join(sorted(set(types))))
sm=open(sys.argv[1]).read()
urls=re.findall(r"<loc>([^<]+)</loc>",sm)
if sys.argv[3:] and sys.argv[3]=="index":
    allu=[]
    for s in urls:
        allu+=re.findall(r"<loc>([^<]+)</loc>",urllib.request.urlopen(urllib.request.Request(s,headers=UA),timeout=25).read().decode())
    urls=allu
with ThreadPoolExecutor(8) as ex: rows=list(ex.map(fetch,urls))
keys=["url","status","final","title","desc","canonical","robots","og_title","og_desc","og_image","og_type","h1","jsonld"]
with open(sys.argv[2],"w",newline="") as f:
    w=csv.DictWriter(f,fieldnames=keys); w.writeheader()
    for r in rows: w.writerow({k:r.get(k,"") for k in keys})
print(len(rows),"urls")
