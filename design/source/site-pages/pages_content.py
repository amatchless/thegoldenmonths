from common import *


def ourstory():
    return f'''{header(None)}
<section class="sec" style="padding: 56px 0 80px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 24px">
<p class="eyebrow">Our story</p>
<h1 class="h1">The mother needs the mothering</h1>
<p class="lede">The Golden Months started with one question Namita kept asking after her first baby: why does everyone prepare for the baby, and nobody prepares for the mother?</p>
</div>
<img src="{IMG["founder"]}" alt="Namita, founder of The Golden Months, with her two children" style="display: block; flex: 1 1 480px; min-width: 0; width: 100%; height: 560px; object-fit: cover; object-position: center 30%; border-radius: 280px 280px 28px 28px">
</div>
</section>

<section class="sec" style="padding: 80px 0; background: #F6DFDF">
<div class="wrap" style="max-width: 760px; display: flex; flex-direction: column; gap: 24px">
<h2 class="h2">What nobody told her</h2>
<p class="body" style="font-size: 18px">Nobody prepared Namita for what came after birth. The first bathroom visit. The cramps when the nerve block wore off. A core that felt completely unsupported. She was sent home with a baby and a list of things to buy for him, and nothing for herself.</p>
<p class="body" style="font-size: 18px">[Client to supply: two or three paragraphs in Namita’s own words, from the story page on the old site. Keep it first person if she prefers.]</p>
<p style="margin: 8px 0 0; font: 500 36px/1.25 Cormorant Garamond,serif; color: #4B3030">“Every product in our kits exists because I needed it and didn’t have it.”</p>
<span style="font-size: 15px; font-weight: 500">Namita, founder · mother of two</span>
</div>
</section>

<section class="sec" style="padding: 80px 0">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 640px"><p class="eyebrow">Why “golden months”</p><h2 class="h2">The weeks after birth are for the mother too</h2><p class="body" style="font-size: 17px">Across India, families have long set aside the weeks after a birth for the mother to rest and be looked after. We named the brand after that time, and built the kits to make it a little easier.</p></div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px">
<div style="display: flex; flex-direction: column; gap: 12px; border-top: 2px solid #C9A04E; padding-top: 20px"><h3 class="h3" style="font-size: 24px">Picked by a mother</h3><p class="body" style="font-size: 15px">Each item is in the box because Namita needed it in those first weeks.</p></div>
<div style="display: flex; flex-direction: column; gap: 12px; border-top: 2px solid #C9A04E; padding-top: 20px"><h3 class="h3" style="font-size: 24px">Plain answers</h3><p class="body" style="font-size: 15px">Postpartum can feel like a list of things nobody says out loud. Our guides say them.</p></div>
<div style="display: flex; flex-direction: column; gap: 12px; border-top: 2px solid #C9A04E; padding-top: 20px"><h3 class="h3" style="font-size: 24px">Made in India</h3><p class="body" style="font-size: 15px">Curated by The Golden Months and made in India. [Confirm for every item.]</p></div>
</div>
</div>
</section>

<section class="sec" style="padding: 0 0 80px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 24px">
<img src="{IMG["kit_note"]}" alt="The note inside every kit: You just did something Godly!" style="display: block; flex: 1 1 520px; min-width: 0; height: 420px; object-fit: cover; border-radius: 28px">
<div style="flex: 1 1 380px; min-width: 0; background: #4B3030; color: #FDF6F3; border-radius: 28px; padding: 40px; display: flex; flex-direction: column; gap: 16px; justify-content: center; box-sizing: border-box">
<span style="font-size: 15px; font-weight: 500; color: #D9B76A">Inside every lid</span>
<span style="font: 500 40px/1.15 Cormorant Garamond,serif">“You just did something Godly!”</span>
<span style="font-size: 16px; color: #F6DFDF; line-height: 1.6">“This box is not for the baby. It is for you. Rest. Heal. Let us mother you now.”</span>
<a href="Product.dc.html" class="btn" style="align-self: flex-start; margin-top: 8px">See the kits</a>
</div>
</div>
</section>
{FOOTER}'''


def help_page():
    tiles = [("truck", "Track my order", "Live status from the courier", "TrackOrder.dc.html"),
             ("box", "Shipping", "Free on kits · [3–6 days: confirm]", "Policy.dc.html"),
             ("return", "Returns and exchanges", "Within 7 days of delivery", "Policy.dc.html"),
             ("chat", "Talk to us", "WhatsApp, Mon–Sat, 10 AM to 7 PM", "#contact")]
    t = "".join(f'<a href="{h}" class="card tile" style="display: flex; flex-direction: column; gap: 12px; text-decoration: none; color: #4B3030; min-height: 160px"><span style="color: #7F6020; display: flex">{ic(i, 28)}</span><b style="font: 500 27px/1.15 Cormorant Garamond,serif">{a}</b><span class="small" style="margin-top: auto">{b}</span></a>' for i, a, b, h in tiles)

    def grp(title, qs):
        return f'<section style="display: flex; flex-direction: column; gap: 8px"><h2 class="h3">{title}</h2><div>{"".join(acc(q, a, i == 0) for i, (q, a) in enumerate(qs))}</div></section>'

    faqs = grp("Orders and delivery", [
        ("How long does delivery take?", "[Confirm: the old site says 3 to 6 days.] You’ll see the date for your pincode on the product page and at checkout."),
        ("Is cash on delivery available?", "Yes, on most pincodes. Check yours on any product page."),
        ("Can I send a kit straight to the hospital?", "Yes. Add the hospital address and the mother’s phone number at checkout so the courier can reach her."),
        ("How do I track my order?", 'We send tracking on WhatsApp once it ships, or use <a href="TrackOrder.dc.html">Track my order</a>.'),
    ]) + grp("Kits and products", [
        ("What’s the difference between Basic and Premium?", "Premium has everything in Basic plus comfort and healing extras. [Premium list: confirm with client.]"),
        ("Are the products safe for sensitive skin?", "[Client to confirm the safety and testing wording for each product.]"),
        ("Can I buy items on their own?", 'Yes, everything except pads and panties. See <a href="Shop.dc.html">Shop by need</a>.'),
    ]) + grp("Returns and payments", [
        ("What’s your return policy?", "Return or exchange unopened items within 7 days of delivery. For hygiene reasons, opened pads, panties and wipes can’t be returned. [Confirm wording.]"),
        ("Which payment methods do you take?", "UPI, cards, netbanking and wallets through Razorpay, plus cash on delivery."),
        ("Do you have coupon codes?", "Add any code at checkout. Codes we share on Instagram and WhatsApp work there too."),
    ])
    return f'''{header(None)}
<section class="sec" style="padding: 48px 0 64px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 640px"><h1 class="h1p">How can we help?</h1><p class="lede">Most answers are below. For anything else, a real person replies on WhatsApp.</p></div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px">{t}</div>
</div>
</section>

<section class="sec" style="padding: 64px 0 80px; border-top: 1px solid #EBCFCF">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
<div style="flex: 999 1 600px; min-width: 0; display: flex; flex-direction: column; gap: 48px">{faqs}</div>

<aside id="contact" class="side" style="flex-basis: 400px; display: flex; flex-direction: column; gap: 16px">
<div style="background: #4B3030; color: #FDF6F3; border-radius: 28px; padding: 32px; display: flex; flex-direction: column; gap: 16px">
<span style="font: 500 31px/1.15 Cormorant Garamond,serif">Talk to us</span>
<a href="#" class="btn" style="align-self: flex-start">{ic("chat", 20)}WhatsApp +91 98702 54391</a>
<ul style="list-style: none; margin: 8px 0 0; padding: 0; display: flex; flex-direction: column; gap: 12px; font-size: 15px; color: #F6DFDF">
<li style="display: flex; gap: 12px"><span style="color: #D9B76A; display: flex">{ic("phone", 20)}</span>Call +91 12931 60239</li>
<li style="display: flex; gap: 12px"><span style="color: #D9B76A; display: flex">{ic("clock", 20)}</span>Mon–Sat, 10 AM to 7 PM</li>
<li style="display: flex; gap: 12px"><span style="color: #D9B76A; display: flex">{ic("pin", 20)}</span>Prop. No. 55, Second Floor, Saidulajaib, New Delhi 110030</li>
</ul>
</div>
<form class="card" style="display: flex; flex-direction: column; gap: 16px">
<h2 style="margin: 0; font: 500 18px Figtree, sans-serif">Or send a message</h2>
<label class="field">Name<input class="input" autocomplete="name"></label>
<label class="field">Phone or email<input class="input"></label>
<label class="field">Order number (if you have one)<input class="input" placeholder="TGM-"></label>
<label class="field">Message<textarea class="input"></textarea></label>
<button type="submit" class="btn2">Send message</button>
<span class="small">We reply within one working day. [Confirm]</span>
</form>
</aside>
</div>
</section>
{FOOTER}'''


GUIDES = [
    ("mother_belt", "Do you need a postpartum belt? How to choose one", "Products", "5 min read", "Mother fastening a postpartum support belt"),
    ("sitz", "How to take a sitz bath after delivery", "Recovery", "4 min read", "Sitz bath salt jar"),
    ("flatlay", "Hospital bag for delivery: the complete list", "Hospital bag", "6 min read", "Recovery kit items laid out"),
    ("basic_open", "Postpartum recovery kit: what’s inside and why", "Products", "5 min read", "Basic Kit open box"),
    ("giftbox", "Maternity kit for delivery: what to gift a new mother", "Gifting", "4 min read", "Pink gift box with ribbon"),
    ("rest", "The first six weeks after birth, week by week", "Recovery", "7 min read", "A mother resting at home"),
]


def gcard(g, h=220):
    img, t, cat, rt, alt = g
    return f'<a href="GuidePost.dc.html" style="text-decoration: none; color: #4B3030; display: flex; flex-direction: column; gap: 12px; min-width: 0"><img src="{IMG[img]}" alt="{alt}" style="display: block; object-fit: cover; width: 100%; height: {h}px; border-radius: 20px"><span class="small">{cat} · {rt}</span><span style="font: 500 27px/1.25 Cormorant Garamond,serif">{t}</span></a>'


def guides():
    cats = ["All guides", "Recovery", "Products", "Hospital bag", "Gifting"]
    pills = "".join(f'<a href="#" class="pill{" on" if i == 0 else ""}">{c}</a>' for i, c in enumerate(cats))
    feat = GUIDES[5]
    return f'''{header("Guides")}
<section style="padding: 48px 0 32px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 24px">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 640px"><h1 class="h1p">Guides</h1><p class="lede">Honest answers about recovery after birth, before you need them.</p></div>
<nav aria-label="Guide topics" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 2px">{pills}</nav>
</div>
</section>

<section style="padding: 0 0 64px">
<div class="wrap">
<a href="GuidePost.dc.html" style="display: flex; flex-wrap: wrap; text-decoration: none; color: #4B3030; background: #F6DFDF; border-radius: 28px; overflow: hidden">
<img src="{IMG[feat[0]]}" alt="{feat[4]}" style="display: block; flex: 1 1 560px; min-width: 0; height: 420px; object-fit: cover">
<span style="flex: 1 1 400px; min-width: 0; padding: 40px; display: flex; flex-direction: column; gap: 16px; justify-content: center; box-sizing: border-box">
<span class="small">Start here · {feat[2]} · {feat[3]}</span>
<span class="h2" style="font-size: 40px">{feat[1]}</span>
<span class="body">What to expect from day one to week six, what’s normal, when to call your doctor, and what helps at each stage.</span>
<span style="font-weight: 500; color: #7F6020">Read the guide →</span>
</span>
</a>
</div>
</section>

<section class="sec" style="padding: 0 0 80px">
<div class="wrap" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 48px 24px">
{"".join(gcard(g) for g in GUIDES[:5])}
</div>
</section>

<section class="sec" style="padding: 0 0 80px">
<div class="wrap">
<div style="background: #4B3030; color: #FDF6F3; border-radius: 28px; padding: 40px; display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-end; justify-content: space-between">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 520px"><span style="font-size: 15px; font-weight: 500; color: #D9B76A">Free download</span><span class="h2" style="color: #FDF6F3; font-size: 36px">The hospital bag checklist, on WhatsApp</span></div>
<form style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; flex: 1 1 360px; max-width: 520px"><label class="field" style="flex: 1 1 200px; color: #FDF6F3">WhatsApp number<input class="input" type="tel" placeholder="+91" style="border: 0; border-radius: 999px"></label><button type="submit" class="btn">Send me the list</button></form>
</div>
</div>
</section>
{FOOTER}'''


def guidepost():
    toc = ["What a sitz bath is", "What you need", "How to do it, step by step", "How often, and for how long", "When to call your doctor"]
    toc_html = "".join(f'<li><a href="#s{i}" style="color: #4B3030; text-decoration: none; display: block; padding: 8px 0; font-size: 15px">{t}</a></li>' for i, t in enumerate(toc))
    steps = [
        ("Clean the tub or sitz basin", "Rinse it with hot water. If you use a basin, it sits on the toilet seat."),
        ("Fill it with warm water", "Warm, not hot. Test with your wrist: it should feel comfortable, like a baby’s bath."),
        ("Add the sitz bath salt", "Stir in [amount: confirm with client] until it dissolves."),
        ("Sit for 10 to 15 minutes", "Let the water cover the perineal area. Breathe, rest, and don’t rush."),
        ("Pat dry gently", "Use a clean, soft towel and pat, don’t rub. Then put on a fresh pad."),
    ]
    st = "".join(f'<li style="display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid #EBCFCF"><span style="font: 500 31px/1 Cormorant Garamond,serif; color: #7F6020; width: 28px; flex: none">{i+1}</span><span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500; font-size: 17px">{a}</b><span style="font-size: 16px; line-height: 1.6; color: #6E5050">{b}</span></span></li>' for i, (a, b) in enumerate(steps))
    para = 'style="margin: 0; font-size: 18px; line-height: 1.7; color: #4B3030"'
    return f'''{header("Guides")}
<article>
<header style="padding: 40px 0 40px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 20px; max-width: 880px">
{crumbs(("Guides", "Guides.dc.html"), ("Recovery", "Guides.dc.html"), ("How to take a sitz bath", None))}
<h1 class="h1p">How to take a sitz bath after delivery</h1>
<p class="lede">A short, warm soak that eases soreness and keeps stitches clean. Here’s how to do it at home, how often, and what to watch for.</p>
<div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; font-size: 14px; color: #6E5050">
<span>By The Golden Months team</span><span aria-hidden="true">·</span><span>Reviewed by [doctor’s name, qualification: needed before publishing]</span><span aria-hidden="true">·</span><span>4 min read</span><span aria-hidden="true">·</span><span>Updated 6 Dec 2026</span>
</div>
</div>
</header>
<div class="wrap" style="max-width: 1120px">
<img src="{IMG["sitz"]}" alt="Epsom salt and rose petal sitz bath jar" style="display: block; width: 100%; height: 480px; object-fit: cover; border-radius: 28px">
</div>

<div class="wrap" style="max-width: 1120px; display: flex; flex-wrap: wrap; gap: 64px; align-items: flex-start; padding-top: 56px; padding-bottom: 80px">
<aside style="flex: 1 1 240px; min-width: 0; display: flex; flex-direction: column; gap: 24px">
<nav aria-label="In this guide" style="display: flex; flex-direction: column; gap: 8px; border-top: 2px solid #C9A04E; padding-top: 16px"><b style="font-weight: 500; font-size: 14px">In this guide</b><ol style="margin: 0; padding-left: 20px">{toc_html}</ol></nav>
<div class="card hide-xs" style="display: flex; flex-direction: column; gap: 12px; padding: 16px">
<img src="{IMG["sitz"]}" alt="" style="display: block; width: 100%; height: 160px; object-fit: cover; border-radius: 12px">
<b style="font-weight: 500; font-size: 15px">Epsom Salt and Rose Petal Sitz Bath</b>
{price(410, 499, 15)}
<a href="Cart.dc.html" class="btn2" style="min-height: 44px">Add to bag</a>
</div>
</aside>

<div style="flex: 999 1 560px; min-width: 0; max-width: 720px; display: flex; flex-direction: column; gap: 24px">
<h2 id="s0" class="h3" style="font-size: 32px">What a sitz bath is</h2>
<p {para}>A sitz bath is a shallow soak in warm water that covers only your hips and bottom. After a vaginal delivery, it soothes the perineum, eases swelling, and helps keep the area clean while stitches heal.</p>
<p {para}>You can use a clean bathtub with a few inches of water, or a sitz basin that fits over the toilet seat.</p>

<h2 id="s1" class="h3" style="font-size: 32px; margin-top: 16px">What you need</h2>
<ul style="margin: 0; padding-left: 22px; font-size: 18px; line-height: 1.9">
<li>A clean tub or sitz basin</li><li>Warm water</li><li>Sitz bath salt (optional, but soothing)</li><li>A soft, clean towel and a fresh pad</li>
</ul>

<aside style="background: #F6DFDF; border-radius: 20px; padding: 24px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap">
<img src="{IMG["sitz"]}" alt="" style="display: block; width: 96px; height: 96px; object-fit: cover; border-radius: 16px">
<span style="flex: 1 1 240px; display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">Our sitz bath salt</b><span style="font-size: 15px; color: #6E5050">Epsom salt with dried rose petals, made in India. ₹410</span></span>
<a href="Cart.dc.html" class="btn">Add to bag</a>
</aside>

<h2 id="s2" class="h3" style="font-size: 32px; margin-top: 16px">How to do it, step by step</h2>
<ol style="list-style: none; margin: 0; padding: 0; border-top: 1px solid #EBCFCF">{st}</ol>

<h2 id="s3" class="h3" style="font-size: 32px; margin-top: 16px">How often, and for how long</h2>
<p {para}>[Medical reviewer to confirm.] Many doctors suggest two or three soaks a day, especially after a bowel movement, for the first one to two weeks.</p>

<h2 id="s4" class="h3" style="font-size: 32px; margin-top: 16px">When to call your doctor</h2>
<div style="border: 1px solid #9C7E7E; border-radius: 20px; padding: 24px; display: flex; flex-direction: column; gap: 12px">
<p {para}>Stop and call your doctor if you notice:</p>
<ul style="margin: 0; padding-left: 22px; font-size: 17px; line-height: 1.9; color: #4B3030"><li>Pain that gets worse instead of better</li><li>Fever, chills, or a bad smell</li><li>Redness, pus, or stitches that look open</li></ul>
<span class="small">This guide is general information, not medical advice. [Final wording from the medical reviewer.]</span>
</div>
</div>
</div>
</article>

<section class="sec" style="padding: 80px 0; background: #F6DFDF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 28px">
<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap"><h2 class="h2">Keep reading</h2><a href="Guides.dc.html" style="font-weight: 500">All guides</a></div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px">{gcard(GUIDES[5])}{gcard(GUIDES[0])}{gcard(GUIDES[2])}</div>
</div>
</section>
{FOOTER}'''


def gift():
    how = [("1", "Pick a kit", "Basic for the essentials, Premium for the full set."),
           ("2", "Write your note", "We print it and tuck it inside the lid."),
           ("3", "We deliver to her door", "Gift-boxed, with no prices or invoice inside.")]
    h = "".join(f'<div style="display: flex; flex-direction: column; gap: 12px; border-top: 2px solid #C9A04E; padding-top: 20px"><span style="font: 500 45px/1 Cormorant Garamond,serif; color: #7F6020">{n}</span><h3 class="h3" style="font-size: 24px">{a}</h3><p class="body" style="font-size: 15px">{b}</p></div>' for n, a, b in how)

    def kit(img, alt, name, sub, p, mrp, dark=False):
        bg = "background: #4B3030; color: #FDF6F3" if dark else "background: #FFFFFF; border: 1px solid #EBCFCF"
        sc = "#F6DFDF" if dark else "#6E5050"
        sc2 = "#D8BDBD" if dark else "#745959"
        return f'''<article style="flex: 1 1 420px; min-width: 0; border-radius: 28px; overflow: hidden; display: flex; flex-direction: column; {bg}">
<img src="{IMG[img]}" alt="{alt}" style="display: block; width: 100%; height: 320px; object-fit: cover">
<div style="padding: 28px; display: flex; flex-direction: column; gap: 12px">
<h3 style="margin: 0; font: 500 34px Cormorant Garamond,serif">{name}</h3>
<p style="margin: 0; font-size: 15px; color: {sc}">{sub}</p>
<div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 8px"><span style="font-size: 18px"><b style="font-weight: 500">₹{p:,}</b> <s style="color: {sc2}; font-size: 14px">₹{mrp:,}</s></span><a href="Product.dc.html" class="btn">Send as a gift</a></div>
</div>
</article>'''
    return f'''{header("Gift a mother")}
<section class="sec" style="padding: 56px 0 80px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 24px">
<p class="eyebrow">Gift a mother</p>
<h1 class="h1">The baby gets plenty of gifts. This one is for her.</h1>
<p class="lede">A recovery kit for the first six weeks, gift-boxed with your note inside. For baby showers, hospital visits, or the week she gets home.</p>
<div style="display: flex; gap: 12px; flex-wrap: wrap"><a href="#kits" class="btn">Choose a gift kit</a><a href="#how" class="btn2">How gifting works</a></div>
</div>
<img src="{IMG["giftbox"]}" alt="The Golden Months gift box tied with a ribbon" style="display: block; flex: 1 1 480px; min-width: 0; width: 100%; height: 520px; object-fit: cover; border-radius: 280px 280px 28px 28px">
</div>
</section>

<section id="how" class="sec" style="padding: 80px 0; background: #F6DFDF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px">
<h2 class="h2">How gifting works</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 32px">{h}</div>
</div>
</section>

<section id="kits" class="sec" style="padding: 80px 0">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 12px; align-items: center; text-align: center"><h2 class="h2">Two kits to choose from</h2><p class="body" style="font-size: 17px; max-width: 560px">Both come in the blush and gold box with “You just did something Godly!” inside the lid.</p></div>
<div style="display: flex; flex-wrap: wrap; gap: 24px">
{kit("kit_note", "Basic Kit open with the gift note in the lid", "Basic Kit", "The 7 essentials for her first weeks home", 2999, 3499)}
{kit("premium", "Premium Kit open gift box", "Premium Kit", "Everything in Basic, plus comfort and healing extras", 4499, 5100, True)}
</div>
</div>
</section>

<section class="sec" style="padding: 0 0 80px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
<div style="flex: 1 1 360px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
<h2 class="h2">Your note, in her box</h2>
<p class="body" style="font-size: 17px">Write it at checkout. Not sure what to say? Something short is perfect.</p>
<ul style="margin: 0; padding-left: 18px; font-size: 16px; line-height: 1.9; color: #6E5050"><li>“Rest. We’ve got the rest.”</li><li>“For the mama. So proud of you.”</li><li>“You did it. Now let someone look after you.”</li></ul>
</div>
<div style="flex: 1 1 520px; min-width: 0">
{acc("Can it go straight to the hospital?", "Yes. Add the hospital address and her phone number at checkout so the courier can reach her.", True)}
{acc("Will she see the price?", "No. Tick “This is a gift” and we leave the invoice and prices out of the box.")}
{acc("Can I pick a delivery date?", "[Client to confirm whether a preferred date can be offered with Shiprocket.]")}
{acc("Can she exchange it?", "Yes, unopened kits can be exchanged within 7 days of delivery.")}
</div>
</div>
</section>
{FOOTER}'''


def hospitalbag():
    def lst(title, items):
        li = "".join(f'<li><label class="check" style="padding-top: 8px; min-height: 40px"><input type="checkbox"><span style="flex: 1">{t}</span>{"<span class=\"tag\" style=\"white-space: nowrap\">In the Basic Kit</span>" if k else ""}</label></li>' for t, k in items)
        return f'<section class="card" style="display: flex; flex-direction: column; gap: 8px"><h2 class="h3" style="font-size: 24px">{title}</h2><ul style="list-style: none; margin: 0; padding: 0">{li}</ul></section>'
    mother = [("Maternity pads, extra-long", True), ("Disposable panties", True), ("Peri wash bottle", True), ("Toilet seat sanitiser", True), ("Wipes", True),
              ("Loose, front-opening nightwear", False), ("Nursing bras", False), ("Slippers and warm socks", False), ("Toothbrush, lip balm, hair ties", False), ("Phone charger with a long cable", False)]
    baby = [("Newborn onesies, 3 to 4", False), ("Swaddle or soft blanket", False), ("Cap, mittens and socks", False), ("Newborn diapers", False), ("Outfit for going home", False)]
    docs = [("Hospital file and ID", False), ("Insurance papers", False), ("Your doctor’s and hospital’s numbers", False)]
    return f'''{header("Hospital bag list")}
<section class="sec" style="padding: 56px 0 64px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 24px">
<p class="eyebrow">Free checklist</p>
<h1 class="h1">The hospital bag list, sorted</h1>
<p class="lede">What to pack for you, for baby, and the papers you’ll be asked for. Tick it off here, or get it on WhatsApp with a reminder before your due date.</p>
<form style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; max-width: 560px">
<label class="field" style="flex: 1 1 180px">WhatsApp number<input class="input" type="tel" placeholder="+91" style="border-radius: 999px"></label>
<label class="field" style="flex: 1 1 160px">Due date (optional)<input class="input" type="date" style="border-radius: 999px"></label>
<button type="submit" class="btn">Send me the list</button>
</form>
<span class="small">We’ll message you twice, then stop. Reply STOP any time.</span>
</div>
<img src="{IMG["rest_bed"]}" alt="An expecting mother resting in bed, with care products on the bedside table" style="display: block; flex: 1 1 420px; min-width: 0; width: 100%; height: 520px; object-fit: cover; border-radius: 280px 280px 28px 28px">
</div>
</section>

<section class="sec" style="padding: 64px 0 80px; background: #F6DFDF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap"><h2 class="h2">The list</h2><a href="#" class="btn2">{ic("list", 20)}Download as PDF</a></div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; align-items: start">
{lst("For you", mother)}
<div style="display: flex; flex-direction: column; gap: 16px">{lst("For baby", baby)}{lst("Papers", docs)}</div>
</div>
<span class="small">[Client to review the list. Items marked “In the Basic Kit” must match the final kit contents.]</span>
</div>
</section>

<section class="sec" style="padding: 80px 0">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 24px; align-items: center; background: #4B3030; color: #FDF6F3; border-radius: 28px; padding: 0; overflow: hidden">
<img src="{IMG["basic_open"]}" alt="Basic Maternity Kit, open gift box" style="display: block; flex: 1 1 420px; min-width: 0; height: 360px; object-fit: cover">
<div style="flex: 1 1 420px; min-width: 0; padding: 40px; display: flex; flex-direction: column; gap: 16px; box-sizing: border-box">
<span style="font-size: 15px; font-weight: 500; color: #D9B76A">Pack half the list in one go</span>
<span style="font: 500 40px/1.15 Cormorant Garamond,serif">The Basic Kit covers everything for you marked above</span>
<span style="font-size: 16px; color: #F6DFDF">₹2,999 · free delivery · cash on delivery</span>
<a href="Product.dc.html" class="btn" style="align-self: flex-start">Add the Basic Kit</a>
</div>
</div>
</section>
{FOOTER}'''


def policy():
    links = [("Shipping and delivery", True), ("Returns and exchanges", False), ("Privacy policy", False), ("Terms of service", False)]
    nav = "".join(f'<a href="Policy.dc.html" style="display: flex; align-items: center; min-height: 44px; padding: 0 16px; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 15px; {"background: #F6DFDF; color: #4B3030" if on else "color: #6E5050"}"{" aria-current=\"page\"" if on else ""}>{t}</a>' for t, on in links)
    p = 'style="margin: 0; font-size: 17px; line-height: 1.7; color: #4B3030"'
    h2 = 'style="margin: 16px 0 0; font: 500 31px/1.2 Cormorant Garamond,serif"'
    return f'''{header(None)}
<section class="sec" style="padding: 48px 0 96px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 12px">{crumbs(("Home", "Main.dc.html"), ("Help", "Help.dc.html"), ("Shipping and delivery", None))}<h1 class="h1p">Shipping and delivery</h1><span class="small">Last updated [date]</span></div>
<div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
<nav aria-label="Policies" class="subnav" style="flex: 1 1 240px; min-width: 0"><div class="subnav-row">{nav}</div></nav>
<div style="flex: 999 1 560px; min-width: 0; max-width: 720px; display: flex; flex-direction: column; gap: 16px">
<div style="background: #F6DFDF; border-radius: 20px; padding: 24px; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px">
<span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">Free</b><span class="small">delivery on kits</span></span>
<span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">[3–6 days]</b><span class="small">across India [confirm]</span></span>
<span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">COD</b><span class="small">on most pincodes</span></span>
</div>
<h2 {h2}>Where we deliver</h2>
<p {p}>We ship across India through Shiprocket and its courier partners. Check your pincode on any product page to see the delivery date and whether cash on delivery is available.</p>
<h2 {h2}>Delivery charges</h2>
<p {p}>Kits ship free. [Client to confirm charges for single items and any free-delivery threshold.]</p>
<h2 {h2}>When your order ships</h2>
<p {p}>[Client to confirm dispatch time, e.g. within 1 working day.] Once it ships, we send the tracking link on WhatsApp and email. You can also use <a href="TrackOrder.dc.html">Track my order</a>.</p>
<h2 {h2}>Delays and damaged parcels</h2>
<p {p}>If your parcel is late or arrives damaged, message us on WhatsApp at +91 98702 54391 with your order number and a photo. [Client to confirm resolution steps.]</p>
<span class="small" style="margin-top: 16px">[Legal text to be supplied or approved by the client. This layout is shared by all four policy pages.]</span>
</div>
</div>
</div>
</section>
{FOOTER}'''
