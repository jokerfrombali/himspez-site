import json,re,os,hashlib,html,sys,requests,concurrent.futures as cf
from urllib.parse import urlparse,unquote
sys.stdout.reconfigure(encoding="utf-8")
D=json.load(open("data.json",encoding="utf8"));S=D["S"];A=D["A"];H2=D["h2"]
O=json.load(open("old.json",encoding="utf8"))
IMG_DIR="himspez-theme/assets/catalog";os.makedirs(IMG_DIR,exist_ok=True)
def path_of(u): return [x for x in urlparse(u).path.split("/") if x]
# ---------- изображения ----------
cat_items={}
for o in O.values():
    if o["kind"]=="category":
        for it in o["items"]: cat_items[it["url"]]=it
def pick_img(url):
    o=O.get(url)
    if o and o.get("img") and "placeholder" not in o["img"]: return o["img"]
    it=cat_items.get(url)
    return it["img"] if it and it["img"] and "placeholder" not in it["img"] else ""
imgs={}
for v in S.values():
    if v["type"]=="карточка товара" and v["url"] in O:
        u=pick_img(v["url"])
        if u: imgs[v["url"]]=u
need=sorted(set(imgs.values()))
fn={}
def fname(u):
    ext=os.path.splitext(unquote(urlparse(u).path))[1].lower() or ".jpg"
    return hashlib.md5(u.encode()).hexdigest()[:12]+ext
def dl(u):
    f=fname(u);p=os.path.join(IMG_DIR,f)
    if os.path.exists(p) and os.path.getsize(p)>500: return u,f
    for i in range(3):
        try:
            r=requests.get(u,timeout=40,headers={"User-Agent":"Mozilla/5.0"})
            if r.status_code==200 and len(r.content)>500:
                open(p,"wb").write(r.content);return u,f
        except Exception: pass
    return u,None
with cf.ThreadPoolExecutor(6) as ex:
    for u,f in ex.map(dl,need):
        if f: fn[u]=f
print("images",len(fn),"of",len(need))
# ---------- дерево страниц ----------
GROUP={}
G1="ЛКМ и герметики";G2="Растворители и спирты";G3="Кислоты, щёлочи, реактивы";G4="Моющие средства и автохимия"
for s in ["kraski","laki","emali","gruntovki","smyvki","shpatlevki","germetiki"]:GROUP[s]=G1
for s in ["rastvoriteli","spirty"]:GROUP[s]=G2
for s in ["kisloty","shhelochi","kalij-dvuxromovokislyj-chda-gost-4220-75","trilon-b","kompleksoobrazovateli","gso","texnicheskaya-ximiya"]:GROUP[s]=G3
for s in ["poroshkoobraznye-texnicheskie-moyushhie-sredstva","zhidkie-texnicheskie-moyushhie-sredstva","pavy","fosfatiruyushhie-sostavy-i-moyushhie-kompozicii","sredstva-dlya-stirki","bytovaya-ximiya","moyushhie-sredstva-dlya-pishhevoj-promyshlennosti","preparaty-dlya-pishhevoj-promyshlennosti","avtoximiya-i-avtokosmetika","ingibitor-korrozii-sobstvennogo-proizvodstva"]:GROUP[s]=G4
ORDER=["emali","gruntovki","laki","kraski","smyvki","shpatlevki","germetiki","kisloty","shhelochi","texnicheskaya-ximiya","kompleksoobrazovateli","trilon-b","kalij-dvuxromovokislyj-chda-gost-4220-75","gso","rastvoriteli","spirty"]
nid=[100]
def new_id():
    nid[0]+=1;return nid[0]
pages={}
def add(path,**kw):
    d=dict(path=path,id=new_id(),title="",content="",meta={},tpl="",status="publish",order=0);d.update(kw);pages[path]=d;return d
def human(slug): return slug.replace("-"," ").capitalize()
SERV={"company","partners","kupim-bochki","termins"}
for v in S.values():
    if v["exist"]!="существующая" or "route=" in v["url"] or v["url"] not in O: continue
    p=tuple(path_of(v["url"]))
    if not p: continue
    o=O[v["url"]]
    if v["type"]=="категория":
        add(p,title=v["h1"] or o["h1"],tpl="page-templates/template-category.php",meta={"_hs_title":v["title"],"_hs_desc":v["desc"] if v["desc"]!=v["h1"] else "","_hs_group":GROUP.get(p[0],G3) if len(p)==1 else ""},content=o.get("body",""),order=ORDER.index(p[0]) if p[0] in ORDER else 50)
    elif v["type"]=="карточка товара":
        it=cat_items.get(v["url"],{});note=it.get("sticker","")
        pn=note if re.search(r"цена|стоимост|₽|руб|евро",note,re.I) else ""
        m={"_hs_title":v["title"],"_hs_code":o.get("code",""),"_hs_stock":o.get("stock",""),"_hs_price_note":pn}
        d=v["desc"]; m["_hs_desc"]=d if d and d!=v["h1"] else ""
        u=imgs.get(v["url"])
        if u and u in fn: m["_hs_img"]=fn[u]
        sp=o.get("spec","")
        if len(re.sub(r"<[^>]+>|\s","",sp))>40: m["_hs_spec"]=sp
        add(p,title=v["h1"] or o["h1"],tpl="page-templates/template-product.php",meta=m,content=o.get("body",""))
    elif p[0] in SERV:
        add(p,title=v["h1"] or o["h1"],content=o.get("body",""),meta={"_hs_title":v["title"] if v["title"] not in("—","") else "","_hs_desc":""})
for p in sorted(list(pages),key=len):
    for i in range(1,len(p)):
        q=p[:i]
        if q not in pages: add(q,title=human(q[-1]),tpl="page-templates/template-category.php",meta={"_hs_group":""})
if ("germetiki","tiokolovye-germetiki") in pages: pages[("germetiki","tiokolovye-germetiki")]["title"]="Тиоколовые герметики"
add(("kontakty",),title="Контакты",tpl="page-templates/template-contacts.php",meta={"_hs_title":"Контакты ХимСпец — адрес, телефоны, как заказать","_hs_desc":"Телефоны, e-mail и адрес производства ХимСпец в Щёлковском районе Московской области. Запрос коммерческого предложения."},content="<p>Производство и склад находятся в Индустриальном парке в Щёлковском районе Московской области. Заказы принимают специалисты компании лично: звоните или оставьте заявку — подготовим коммерческое предложение.</p>")
add(("zapros-kp",),title="Запрос коммерческого предложения",tpl="page-templates/template-rfq.php",meta={"_hs_title":"Запросить коммерческое предложение | ХимСпец","_hs_desc":"Оставьте заявку: назовите продукт, марку или ГОСТ и объём — подготовим цену и пришлём паспорт качества."},content="<p>Укажите нужный продукт, марку или ГОСТ, объём и город доставки. Менеджер свяжется в рабочее время, рассчитает цену и вышлет паспорт качества.</p><p>Если не нашли нужную позицию в каталоге, опишите задачу: подберём состав или предложим аналог.</p>")
add(("politika-konfidencialnosti",),title="Политика конфиденциальности",meta={"_hs_title":"Политика конфиденциальности | ХимСпец","_hs_desc":"Как ХимСпец обрабатывает персональные данные, отправленные через формы сайта."},content="<p>Настоящая политика описывает, как компания «ХимСпец» (далее — Оператор) обрабатывает персональные данные посетителей сайта.</p><h2>Какие данные мы получаем</h2><p>Имя, телефон, адрес электронной почты и текст сообщения, которые вы указываете в форме запроса, а также обезличенные данные посещений (cookie и счётчики статистики).</p><h2>Для чего используем</h2><p>Чтобы связаться с вами по заявке, подготовить коммерческое предложение и выполнить договорённости по поставке. Данные не передаются третьим лицам, кроме случаев, предусмотренных законом.</p><h2>Срок хранения и отзыв согласия</h2><p>Данные хранятся до достижения цели обработки. Вы можете отозвать согласие или потребовать удалить данные, написав на info@himspez.ru.</p><h2>Контакты Оператора</h2><p>ХимСпец, 141196, Московская область, Щёлковский район, д. Богослово, стр. 100, 8а (Индустриальный парк). E-mail: info@himspez.ru.</p>")
cnt={}
for p,d in pages.items():
    if d["tpl"].endswith("product.php") and d["meta"].get("_hs_img") and len(p)>=2:
        c=p[0]
        if c in ("emali","gruntovki","kisloty","shhelochi","rastvoriteli","germetiki","laki","texnicheskaya-ximiya") and cnt.get(c,0)<1 and len(re.sub(r"<[^>]+>","",d["content"]))>120:
            cnt[c]=cnt.get(c,0)+1;d["meta"]["_hs_featured"]="1"
# ---------- справочник ----------
hubs={k:v for k,v in S.items() if v["type"].startswith("хаб")}
hub_slug={k:path_of(v["url"])[-1] for k,v in hubs.items()}
hub_term={k:re.sub(r"^spravochnik-","",s)[:60] for k,s in hub_slug.items()}
blocks={}
for r in H2: blocks.setdefault(r[1],[]).append(r)
def esc(t): return html.escape(str(t or ""),quote=False)
def sid_url(sid):
    v=S.get(sid); return v["url"] if v else ""
posts=[]
for k,v in hubs.items():
    posts.append(dict(id=new_id(),title=v["h1"],slug=hub_slug[k],status="draft",content="<p>Справочник по теме: выбор материала, свойства, применение, соответствие ГОСТ. Ниже — материалы раздела.</p>",excerpt="",terms=[],
      meta={"_hs_is_hub":"1","_hs_hub_term":hub_term[k],"_hs_title":v["title"],"_hs_desc":v["desc"]}))
for a in A:
    pid=a["page_id"];slug=a["slug"];hub=a["parent (хаб)"]
    body=[]
    for b in blocks.get(pid,[]):
        lvl=b[4];title=b[5];task=b[6];tez=b[7];facts=b[9]
        note="ТЗ: "+str(task or "")+(" | Тезисы: "+str(tez) if tez else "")+(" | Факты: "+str(facts) if facts and facts!="—" else "")
        note=note.replace("--","-")
        if lvl=="Вступление": body.append("<!-- Вступление. "+esc(note)+" -->\n<p></p>")
        elif lvl=="H2": body.append("<h2>"+esc(title)+"</h2>\n<!-- "+esc(note)+" -->\n<p></p>")
        elif lvl=="H3": body.append("<h3>"+esc(title)+"</h3>\n<!-- "+esc(note)+" -->\n<p></p>")
    links=str(a.get("Ссылки (входящие/исходящие)") or "")
    m=re.search(r"входящие:\s*([^;]+)",links);tg=""
    if m:
        for t in re.findall(r"S\d{4}",m.group(1)):
            tg=sid_url(t)
            if tg: break
    def row(l,k):
        val=a.get(k)
        return "<tr><th>"+l+"</th><td>"+esc(val if val not in(None,"") else "—")+"</td></tr>"
    tz="<table class='widefat'><tbody>"+"".join(row(l,k) for l,k in [("Основной запрос","Основной запрос"),("Поддерживающие запросы","Поддерживающие запросы"),("Границы темы","Границы темы"),("Аудитория","Аудитория"),("Краткое содержание и вступление","Краткое содержание и вступление"),("Структура","Структура"),("Объём, знаков (ориентир)","Ориентир, знаков"),("Вопросы и понятия","Вопросы и понятия"),("Собственная польза","Собственная польза"),("Материалы и медиа","Материалы и медиа"),("Факты для проверки","Факты для проверки"),("Автор/эксперт","Автор/редактор/эксперт"),("CTA","CTA"),("Ссылки","Ссылки (входящие/исходящие)"),("Критерии приёмки","Критерии приёмки")])+"</tbody></table>"
    posts.append(dict(id=new_id(),title=a["H1"] or a["Title"],slug=slug,status="draft",content="\n\n".join(body),excerpt=a.get("Description") or "",terms=[hub_term.get(hub,"")] if hub in hub_term else [],
      meta={"_hs_title":a["Title"],"_hs_desc":a.get("Description") or "","_hs_target":tg,"_hs_tz":tz}))
# ---------- WXR ----------
def cd(s):
    s="" if s is None else str(s)
    return "<![CDATA["+s.replace("]]>","]]]]><![CDATA[>")+"]]>"
BASE="https://himspez.ru"
out=['<?xml version="1.0" encoding="UTF-8" ?>\n<rss version="2.0" xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:wp="http://wordpress.org/export/1.2/">\n<channel>\n<title>ХимСпец</title><link>%s</link><description></description><pubDate>Tue, 01 Dec 2026 09:00:00 +0000</pubDate><language>ru-RU</language><wp:wxr_version>1.2</wp:wxr_version><wp:base_site_url>%s</wp:base_site_url><wp:base_blog_url>%s</wp:base_blog_url>\n'%(BASE,BASE,BASE)]
tid=1
for k,s in hub_term.items():
    out.append("<wp:term><wp:term_id>%d</wp:term_id><wp:term_taxonomy>hub_topic</wp:term_taxonomy><wp:term_slug>%s</wp:term_slug><wp:term_parent></wp:term_parent><wp:term_name>%s</wp:term_name></wp:term>\n"%(tid,s,cd(hubs[k]["h1"])));tid+=1
def item(d,ptype,parent=0,tpl="",terms=()):
    s=["<item>\n<title>%s</title><link>%s</link><pubDate>Tue, 01 Dec 2026 09:00:00 +0000</pubDate><dc:creator>%s</dc:creator><guid isPermaLink=\"false\">%s</guid><description></description>"%(cd(d["title"]),BASE+"/"+d.get("slugpath",""),cd("admin"),BASE+"/?p=%d"%d["id"]),
       "<content:encoded>%s</content:encoded><excerpt:encoded>%s</excerpt:encoded>"%(cd(d.get("content","")),cd(d.get("excerpt",""))),
       "<wp:post_id>%d</wp:post_id><wp:post_date>2026-12-01 09:00:00</wp:post_date><wp:post_date_gmt>2026-12-01 09:00:00</wp:post_date_gmt><wp:post_modified>2026-12-01 09:00:00</wp:post_modified><wp:post_modified_gmt>2026-12-01 09:00:00</wp:post_modified_gmt><wp:comment_status>closed</wp:comment_status><wp:ping_status>closed</wp:ping_status>"%d["id"],
       "<wp:post_name>%s</wp:post_name><wp:status>%s</wp:status><wp:post_parent>%d</wp:post_parent><wp:menu_order>%d</wp:menu_order><wp:post_type>%s</wp:post_type><wp:post_password></wp:post_password><wp:is_sticky>0</wp:is_sticky>"%(d["slug"],d["status"],parent,d.get("order",0),ptype)]
    for t in terms:
        if t: s.append('<category domain="hub_topic" nicename="%s">%s</category>'%(t,cd(t)))
    meta=dict(d.get("meta",{}))
    if tpl: meta["_wp_page_template"]=tpl
    for k,v in meta.items():
        if v in (None,""): continue
        s.append("<wp:postmeta><wp:meta_key>%s</wp:meta_key><wp:meta_value>%s</wp:meta_value></wp:postmeta>"%(k,cd(v)))
    s.append("</item>\n")
    return "".join(s)
for p in sorted(pages,key=lambda x:(len(x),x)):
    d=pages[p];d["slug"]=p[-1];par=pages[p[:-1]]["id"] if len(p)>1 else 0
    d["slugpath"]="/".join(p)+"/"
    out.append(item(d,"page",par,d["tpl"]))
for d in posts:
    d["slugpath"]="spravochnik/"+d["slug"]+"/"
    out.append(item(d,"spravochnik",0,"",d["terms"]))
out.append("</channel>\n</rss>\n")
os.makedirs("out",exist_ok=True)
open("out/himspez-import.xml","w",encoding="utf-8").write("".join(out))
print("pages",len(pages),"posts",len(posts),"featured",sum(1 for d in pages.values() if d["meta"].get("_hs_featured")))
json.dump({"+".join(k):dict(t=v["title"],tpl=v["tpl"]) for k,v in pages.items()},open("out/pages_index.json","w",encoding="utf8"),ensure_ascii=False)
