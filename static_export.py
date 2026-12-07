import json,re,os,sys,urllib.request,urllib.parse
from concurrent.futures import ThreadPoolExecutor
B="http://localhost:8099"; OUT="gh/docs"; BASE="/himspez-site/"
idx=json.load(open("out/pages_index.json",encoding="utf8"))
seen=set(); q=["/","/spravochnik/","/zapros-kp/","/kontakty/","/robots.txt","/llms.txt"]+["/"+k.replace("+","/")+"/" for k in idx]
os.makedirs(OUT,exist_ok=True)
def get(u):
    try:
        r=urllib.request.urlopen(B+u,timeout=30); return r.status,r.headers.get("content-type",""),r.read()
    except urllib.error.HTTPError as e: return e.code,"",b""
    except Exception as e: return 0,"",b""
def rw(b):
    t=b.decode("utf8","replace")
    t=t.replace("http:\/\/localhost:8099\/",BASE.replace("/","\/")).replace("http://localhost:8099/",BASE).replace("http://localhost:8099",BASE.rstrip("/"))
    return t.encode("utf8")
def save(u,ct,b):
    p=urllib.parse.urlparse(u).path
    if p.endswith("/"): p+="index.html"
    elif "." not in os.path.basename(p): p+="/index.html"
    f=os.path.join(OUT,p.lstrip("/")); os.makedirs(os.path.dirname(f),exist_ok=True)
    if any(x in ct for x in("html","css","javascript","xml","text")): b=rw(b)
    open(f,"wb").write(b)
def work(u):
    s,ct,b=get(u)
    if s!=200: return u,s,[]
    save(u,ct,b); links=[]
    if "html" in ct or "css" in ct:
        t=b.decode("utf8","replace")
        for m in re.findall(r'(?:href|src|url\()=?["\']?(?:http://localhost:8099)?(/[^"\'\s)#?]*)',t):
            if not m.startswith("//"): links.append(m)
    return u,s,links
bad=[]
done=0
while q:
    batch=[u for u in dict.fromkeys(q) if u not in seen]; q=[]
    for u in batch: seen.add(u)
    with ThreadPoolExecutor(8) as ex:
        for u,s,l in ex.map(work,batch):
            done+=1
            if s!=200: bad.append((u,s))
            for x in l:
                if x not in seen and not x.startswith(("/wp-admin","/wp-json","/wp-login","/xmlrpc","/wp-sitemap")) and "admin-post" not in x: q.append(x)
print("fetched",done,"bad",bad[:10],len(bad))
open(OUT+"/.nojekyll","w").close()
