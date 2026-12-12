"""Shared parts for The Golden Months site-page artboards."""

IMG = {
    "hero": "/_blob/c42247a10b864f77c4ba2d4b96b3b59a",       # sitz, bath salt, tea, heating belt
    "basic_open": "/_blob/a7aae21691d89203a4866e070f91a439",  # basic kit open box
    "kit_note": "/_blob/5b858cd4b8f7d6569ad002f291efefd8",    # kit open with the gift note
    "premium": "/_blob/bf425f36e5b0cc1507aa4ef0e419f152",
    "flatlay": "/_blob/babf69068ccc37b2b52666bb940bdb9e",
    "giftbox": "/_blob/bb3953a9eaef7ccfeba5013950cffaf0",
    "belt": "/_blob/8d4d70cd93a93d2ed356f82b4e894830",       # support belt
    "mother_belt": "/_blob/8e7e436a0d4e55c5e4c701ec674e7dc4",
    "tea": "/_blob/bf451f71d961964494089baf6f17d808",
    "heat": "/_blob/077d2076c28c201730fef697f89d76d2",       # heating belt (pink, light)
    "heat_dark": "/_blob/9052a1e1a8bce2fd88a8c99b6f16006d",
    "sitz": "/_blob/4c40c45eedc749d3242fd33f479365f3",
    "rest": "/_blob/e4860a32dd6d8f94413be0af1818cb79",
    "rest_bed": "/_blob/d0c1344f89d6675651591404843def52",
    "founder": "/_blob/d7ebc4040a0c9008f686f74b835d48c9",
}

FONTS = ('<link rel="preconnect" href="https://fonts.googleapis.com">\n'
         '<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&amp;family=Figtree:wght@400;500;600;700&amp;display=swap" rel="stylesheet">')

CSS = """
body{margin:0;background:#FDF6F3}
a{color:#7F6020}a:hover{color:#5E4718}
.wrap{max-width:1280px;margin:0 auto;padding:0 32px;box-sizing:border-box}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 24px;border-radius:999px;background:#C9A04E;color:#4B3030;font:500 15px Figtree,sans-serif;text-decoration:none;border:0;cursor:pointer;box-sizing:border-box}
.btn:hover{background:#D4AE5E;color:#4B3030}
.btn2{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 24px;border-radius:999px;border:1px solid #4B3030;color:#4B3030;font:500 15px Figtree,sans-serif;text-decoration:none;background:transparent;cursor:pointer;box-sizing:border-box}
.btn2:hover{background:#F6DFDF;color:#4B3030}
.btn,.btn2{transition:background-color .15s ease-out,color .15s ease-out}
.btn:active,.btn2:active{transform:scale(.98)}
.btn:focus-visible,.btn2:focus-visible,a:focus-visible,button:focus-visible,summary:focus-visible{outline:2px solid #7F6020;outline-offset:2px}
.eyebrow{font:500 15px Figtree,sans-serif;color:#7F6020;margin:0}
.h1{margin:0;font:500 81px/1.0 Cormorant Garamond,serif;letter-spacing:-.02em;color:#4B3030}
.h1p{margin:0;font:500 63px/1.05 Cormorant Garamond,serif;letter-spacing:-.02em;color:#4B3030}
.h2{font:500 49px/1.08 Cormorant Garamond,serif;color:#4B3030;margin:0;letter-spacing:-.01em}
.h3{font:500 31px/1.15 Cormorant Garamond,serif;color:#4B3030;margin:0}
.lede{margin:0;font-size:19px;line-height:1.55;color:#6E5050}
.body{margin:0;font-size:16px;line-height:1.65;color:#6E5050}
.small{font-size:13px;color:#745959}
.crumbs{display:flex;gap:8px;flex-wrap:wrap;font-size:13px;color:#745959;margin:0;padding:0;list-style:none}
.crumbs a{color:#745959}
.icon-btn{width:44px;height:44px;border:0;background:transparent;color:#4B3030;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;transition:background-color .15s ease-out;cursor:pointer}
.icon-btn:hover{background:#F6DFDF}
.menu-btn{display:none}
.navlink{color:#4B3030;text-decoration:none;padding:8px 0;border-bottom:2px solid transparent}
.navlink.on{border-bottom-color:#C9A04E}
.card{background:#FFFFFF;border:1px solid #EBCFCF;border-radius:20px;padding:24px;box-sizing:border-box}
.pill{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;border:1px solid #9C7E7E;background:transparent;color:#4B3030;font:500 14px Figtree,sans-serif;text-decoration:none;white-space:nowrap;box-sizing:border-box}
.pill.on{background:#4B3030;border-color:#4B3030;color:#FDF6F3}
.field{display:flex;flex-direction:column;gap:8px;font-size:14px;font-weight:500;color:#4B3030;min-width:0}
.input{min-height:48px;border:1px solid #9C7E7E;border-radius:12px;background:#FFFFFF;padding:0 16px;font:400 16px Figtree,sans-serif;color:#4B3030;box-sizing:border-box;width:100%}
textarea.input{padding:12px 16px;min-height:96px;resize:vertical}
.hint{font-size:13px;font-weight:400;color:#745959}
.check{display:flex;gap:12px;align-items:flex-start;font-size:15px;color:#4B3030;min-height:44px;padding-top:12px;box-sizing:border-box}
.check input{width:20px;height:20px;accent-color:#7F6020;margin:0;flex:none}
.opt{display:flex;gap:16px;align-items:flex-start;padding:20px;border:1px solid #9C7E7E;border-radius:16px;background:#FFFFFF;cursor:pointer}
.opt.on{border:2px solid #7F6020;padding:19px}
.opt input{width:20px;height:20px;accent-color:#7F6020;margin:2px 0 0;flex:none}
details.acc{border-bottom:1px solid #EBCFCF}
details.acc summary{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:16px;min-height:56px;padding:12px 0;font:500 17px Figtree,sans-serif;color:#4B3030;cursor:pointer;box-sizing:border-box}
details.acc summary::-webkit-details-marker{display:none}
details.acc summary::after{content:"+";font:400 24px Figtree,sans-serif;color:#7F6020}
details.acc[open] summary::after{content:"\\2212"}
details.acc .acc-body{padding:0 0 20px;font-size:15px;line-height:1.65;color:#6E5050}
.ph{background:#F6DFDF;color:#745959;display:flex;align-items:center;justify-content:center;text-align:center;font-size:13px;padding:12px;box-sizing:border-box}
.stepper{display:inline-flex;align-items:center;border:1px solid #9C7E7E;border-radius:999px;height:44px;background:#FFFFFF}
.stepper button{width:44px;height:42px;border:0;background:transparent;color:#4B3030;border-radius:999px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
.stepper span{min-width:28px;text-align:center;font-weight:500}
.tag{display:inline-flex;align-items:center;gap:6px;font-size:13px;background:#F6DFDF;color:#4B3030;border-radius:8px;padding:4px 10px}
.only-sm{display:none!important}
.subnav-row{display:flex;flex-direction:column;gap:4px}
.side{flex:0 1 360px;min-width:0}
.main{flex:999 1 560px;min-width:0}
@media (max-width:900px){.mainnav{display:none!important}.menu-btn{display:inline-flex}.logo-name{font-size:20px!important}.hide-sm{display:none!important}}
@media (max-width:700px){.h2{font-size:32px}.h1{font-size:44px;line-height:1.05}.h1p{font-size:38px;line-height:1.08}.h3{font-size:24px}.lede{font-size:17px}.wrap{padding:0 16px}.only-sm{display:flex!important}.hide-xs{display:none!important}.sec{padding-top:48px!important;padding-bottom:48px!important}.subnav{flex-basis:100%!important}.subnav-row{flex-direction:row;overflow-x:auto;padding-bottom:4px}.subnav .signout{display:none!important}.tile{min-height:0!important}.card{padding:20px}}
"""

def svg(path, size=22, sw=1.7, fill="none"):
    return (f'<svg width="{size}" height="{size}" viewBox="0 0 24 24" fill="{fill}" stroke="currentColor" '
            f'stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{path}</svg>')

I = {
    "search": '<circle cx="11" cy="11" r="7"></circle><path d="M20 20l-4-4"></path>',
    "user": '<circle cx="12" cy="8" r="4"></circle><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"></path>',
    "heart": '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"></path>',
    "bag": '<path d="M5 8h14l-1 12H6L5 8z"></path><path d="M9 8a3 3 0 0 1 6 0"></path>',
    "menu": '<path d="M4 7h16M4 12h16M4 17h16"></path>',
    "lock": '<rect x="5" y="11" width="14" height="10" rx="2"></rect><path d="M8 11V8a4 4 0 0 1 8 0v3"></path>',
    "check": '<path d="M5 12.5l4.5 4.5L19 7.5"></path>',
    "truck": '<path d="M3 6h11v10H3z"></path><path d="M14 10h4l3 3v3h-7"></path><circle cx="7" cy="18" r="2"></circle><circle cx="17" cy="18" r="2"></circle>',
    "return": '<path d="M9 14l-5-5 5-5"></path><path d="M4 9h10a6 6 0 0 1 0 12h-3"></path>',
    "gift": '<rect x="3" y="8" width="18" height="5" rx="1"></rect><path d="M5 13v8h14v-8M12 8v13"></path><path d="M12 8c-2-4-6-4-6-1.5S10 8 12 8zM12 8c2-4 6-4 6-1.5S14 8 12 8z"></path>',
    "cash": '<rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle>',
    "chat": '<path d="M4 19l1.5-4A8 8 0 1 1 9 18.5L4 19z"></path>',
    "phone": '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path>',
    "pin": '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"></path><circle cx="12" cy="9" r="2.5"></circle>',
    "minus": '<path d="M6 12h12"></path>',
    "plus": '<path d="M12 6v12M6 12h12"></path>',
    "x": '<path d="M6 6l12 12M18 6L6 18"></path>',
    "box": '<path d="M3 7l9-4 9 4-9 4-9-4z"></path><path d="M3 7v10l9 4 9-4V7M12 11v10"></path>',
    "chev": '<path d="M9 6l6 6-6 6"></path>',
    "clock": '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
    "mail": '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path>',
    "tag": '<path d="M3 12V4h8l10 10-8 8L3 12z"></path><circle cx="7.5" cy="8.5" r="1.5"></circle>',
    "filter": '<path d="M4 6h16M7 12h10M10 18h4"></path>',
    "list": '<path d="M9 6h11M9 12h11M9 18h11"></path><path d="M4 6h.01M4 12h.01M4 18h.01"></path>',
}

def ic(name, size=22, sw=1.7):
    return svg(I[name], size, sw)


ANNOUNCE = '<div style="background: #4B3030; color: #FDF6F3; font-size: 13px; text-align: center; padding: 10px 16px">Free delivery on kits · Cash on delivery · 7-day easy returns</div>'

NAV = [("Shop by need", "Shop.dc.html"), ("Recovery kits", "Product.dc.html"), ("Gift a mother", "GiftAMother.dc.html"),
       ("Hospital bag list", "HospitalBag.dc.html"), ("Guides", "Guides.dc.html")]


def header(active=None, bag=0):
    links = "\n".join(
        f'<a href="{h}" class="navlink{" on" if t == active else ""}"{" aria-current=\"page\"" if t == active else ""}>{t}</a>'
        for t, h in NAV)
    bag_label = f"Bag, {bag} item{'s' if bag != 1 else ''}"
    badge = (f'<span style="position: absolute; top: 4px; right: 2px; min-width: 18px; height: 18px; border-radius: 999px; '
             f'background: #C9A04E; color: #4B3030; font-size: 11px; font-weight: 500; display: flex; align-items: center; '
             f'justify-content: center" aria-hidden="true">{bag}</span>') if bag else ""
    return f'''{ANNOUNCE}
<header style="border-bottom: 1px solid #EBCFCF; background: #FDF6F3">
<div class="wrap" style="display: flex; align-items: center; gap: 24px; min-height: 76px">
<a href="Main.dc.html" style="text-decoration: none; color: #4B3030; display: flex; flex-direction: column; line-height: 1">
<span class="logo-name" style="font: 600 27px Cormorant Garamond,serif; letter-spacing: -.01em">The Golden Months</span>
<span style="font-size: 13px; color: #7F6020; margin-top: 4px">Postpartum care, sorted</span>
</a>
<nav aria-label="Main" class="mainnav" style="display: flex; gap: 28px; flex: 1; justify-content: center; flex-wrap: wrap; font-weight: 500; font-size: 15px">
{links}
</nav>
<div style="display: flex; gap: 4px; margin-left: auto">
<button aria-label="Search" class="icon-btn">{ic("search")}</button>
<a href="Account.dc.html" aria-label="Account" class="icon-btn hide-sm">{ic("user")}</a>
<a href="Wishlist.dc.html" aria-label="Wishlist" class="icon-btn hide-sm">{ic("heart")}</a>
<a href="Cart.dc.html" aria-label="{bag_label}" class="icon-btn" style="position: relative">{ic("bag")}{badge}</a>
<button aria-label="Menu" class="icon-btn menu-btn">{ic("menu")}</button>
</div>
</div>
</header>'''


def checkout_header():
    return f'''<header style="border-bottom: 1px solid #EBCFCF; background: #FDF6F3">
<div class="wrap" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 72px">
<a href="Main.dc.html" style="text-decoration: none; color: #4B3030; font: 600 25px Cormorant Garamond,serif; letter-spacing: -.01em">The Golden Months</a>
<span style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #6E5050">{ic("lock", 18)}Secure checkout</span>
</div>
</header>'''


FOOTER = '''<footer style="background: #4B3030; color: #F6DFDF; padding: 56px 0 32px; font-size: 14px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px">
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 28px">
<div style="display: flex; flex-direction: column; gap: 12px"><span style="font: 600 27px Cormorant Garamond,serif; color: #FDF6F3">The Golden Months</span><span>Postpartum recovery kits made for mothers, by a mother.</span></div>
<div style="display: flex; flex-direction: column; gap: 8px"><b style="color: #FDF6F3; font-weight: 500">Shop</b><a href="Product.dc.html" style="color: #F6DFDF">Recovery kits</a><a href="Shop.dc.html" style="color: #F6DFDF">Shop by need</a><a href="GiftAMother.dc.html" style="color: #F6DFDF">Gifts</a></div>
<div style="display: flex; flex-direction: column; gap: 8px"><b style="color: #FDF6F3; font-weight: 500">Help</b><a href="TrackOrder.dc.html" style="color: #F6DFDF">Track my order</a><a href="Policy.dc.html" style="color: #F6DFDF">Shipping and returns</a><a href="Help.dc.html" style="color: #F6DFDF">FAQs</a><a href="OurStory.dc.html" style="color: #F6DFDF">Our story</a></div>
<div style="display: flex; flex-direction: column; gap: 8px"><b style="color: #FDF6F3; font-weight: 500">Talk to us</b><span>WhatsApp +91 98702 54391</span><span>Mon–Sat, 10 AM to 7 PM</span><span>New Delhi 110030</span></div>
</div>
<div style="border-top: 1px solid #6A4A4A; padding-top: 20px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px"><span>© 2026 The Golden Months™</span><span><a href="Policy.dc.html" style="color: #F6DFDF">Privacy</a> · <a href="Policy.dc.html" style="color: #F6DFDF">Terms</a> · Secure payments by Razorpay · Shipping by Shiprocket</span></div>
</div>
</footer>'''


def page(title, body, w, h):
    return f'''<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{title}</title>
<script src="./support.js"></script>
</head>
<body>
<x-dc>
<helmet>
{FONTS}
<style>{CSS}</style>
</helmet>
<div style="font-family: Figtree, sans-serif; color: #4B3030; background: #FDF6F3; min-width: 0; font-variant-numeric: tabular-nums">
{body}
</div>
</x-dc>
<script type="text/x-dc" data-dc-script data-props='{{"$preview":{{"width":{w},"height":{h}}}}}'>
class Component extends DCLogic {{
renderVals() {{ return {{}}; }}
}}
</script>
</body>
</html>
'''


def price(p, mrp=None, size=15):
    s = f'<b style="font-weight: 500">₹{p:,}</b>'
    if mrp and mrp != p:
        s += f' <s style="color: #745959; font-size: {max(size-2,13)}px">₹{mrp:,}</s>'
    return f'<span style="font-size: {size}px">{s}</span>'


def heart_btn(label="Add to wishlist", on=False):
    fill = "#7F6020" if on else "none"
    return (f'<button aria-label="{label}" aria-pressed="{"true" if on else "false"}" style="position: absolute; top: 12px; right: 12px; width: 44px; height: 44px; '
            f'border-radius: 50%; border: 0; background: #FDF6F3; color: {"#7F6020" if on else "#4B3030"}; display: flex; align-items: center; justify-content: center; cursor: pointer">'
            f'{svg(I["heart"], 18, 1.8, fill)}</button>')


def img_or_ph(img, alt, style):
    if img:
        return f'<img src="{img}" alt="{alt}" style="display: block; width: 100%; height: 100%; object-fit: cover; {style}">'
    return f'<div class="ph" style="width: 100%; height: 100%; {style}">[Product photo: {alt}]</div>'


def pcard(img, need, name, p, mrp, alt, img_h=300, cta="Add to bag", on=False, href="Product.dc.html"):
    return f'''<article style="display: flex; flex-direction: column; gap: 8px; min-width: 0">
<div style="height: {img_h}px; position: relative; border-radius: 20px; overflow: hidden; background: #F6DFDF">{img_or_ph(img, alt, "")}{heart_btn("Remove from wishlist" if on else "Add to wishlist", on)}</div>
<span style="font-size: 13px; color: #745959; margin-top: 4px">{need}</span>
<h3 style="margin: 0; font: 500 17px/1.3 Figtree, sans-serif"><a href="{href}" style="color: #4B3030; text-decoration: none">{name}</a></h3>
<span class="small">[Rating and review count]</span>
{price(p, mrp)}
<a href="Cart.dc.html" class="btn2" style="min-height: 44px; margin-top: auto">{cta}</a>
</article>'''


PRODUCTS = [
    # img, need, name, price, mrp, alt
    ("basic_open", "Recovery kits", "Basic Maternity Kit", 2999, 3499, "Basic Maternity Kit, open gift box"),
    ("premium", "Recovery kits", "Premium Maternity Kit", 4499, 5100, "Premium Maternity Kit, open gift box"),
    ("belt", "Belly and core", "2-in-1 Abdominal and Pelvis Support Belt", 1499, 1599, "2-in-1 support belt"),
    ("heat", "Cramps and back pain", "The Golden Months Heating Belt", 999, 1099, "Pink heating belt"),
    ("tea", "Rest and healing", "The Golden Brew Postpartum Recovery Tea", 699, 750, "The Golden Brew recovery tea tin"),
    ("sitz", "Bathroom visits", "Epsom Salt and Rose Petal Sitz Bath", 410, 499, "Sitz bath salt jar with rose petals"),
    (None, "Bathroom visits", "Hand and Facial Wipes, pack of 10", 349, 349, "hand and facial wipes"),
    (None, "Cramps and back pain", "Epsom Salt Bath Salt with Rose Petals", 310, 349, "Epsom bath salt"),
]


def P(i, **kw):
    img, need, name, p, mrp, alt = PRODUCTS[i]
    return pcard(IMG.get(img) if img else None, need, name, p, mrp, alt, **kw)


def crumbs(*items):
    parts = []
    for i, (t, h) in enumerate(items):
        if h:
            parts.append(f'<li><a href="{h}">{t}</a></li>')
        else:
            parts.append(f'<li aria-current="page" style="color: #4B3030">{t}</li>')
        if i < len(items) - 1:
            parts.append('<li aria-hidden="true">/</li>')
    return f'<nav aria-label="Breadcrumb"><ol class="crumbs">{"".join(parts)}</ol></nav>'


def acc(q, a, open_=False):
    return f'<details class="acc"{" open" if open_ else ""}><summary>{q}</summary><div class="acc-body">{a}</div></details>'


def trust_row(dark=False):
    c = "#F6DFDF" if dark else "#6E5050"
    items = [("cash", "Cash on delivery"), ("return", "7-day returns or exchange"), ("gift", "Gift-boxed with a note"), ("lock", "Secure payment by Razorpay")]
    return '<ul style="list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px">' + "".join(
        f'<li style="display: flex; gap: 12px; align-items: center; font-size: 14px; color: {c}"><span style="color: #7F6020; display: flex">{ic(n, 22)}</span>{t}</li>' for n, t in items) + '</ul>'
