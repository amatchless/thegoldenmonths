from common import *


def shop():
    needs = ["All products", "Recovery kits", "Bathroom visits", "Bleeding and pads", "Cramps and back pain", "Belly and core", "Rest and healing"]
    pills = "".join(f'<a href="#" class="pill{" on" if i == 0 else ""}"{" aria-current=\"true\"" if i == 0 else ""}>{n}</a>' for i, n in enumerate(needs))
    grid = lambda ids: '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 32px 20px">' + "".join(P(i) for i in ids) + '</div>'

    def group(title, sub, ids, count):
        return f'''<section style="display: flex; flex-direction: column; gap: 24px">
<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; border-top: 1px solid #EBCFCF; padding-top: 32px">
<div style="display: flex; flex-direction: column; gap: 8px"><h2 class="h3">{title}</h2><p class="body" style="font-size: 15px">{sub}</p></div>
<a href="#" style="font-weight: 500; font-size: 15px">See {count}</a>
</div>
{grid(ids)}
</section>'''

    return f'''{header("Shop by need")}
<section style="padding: 40px 0 32px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 20px">
{crumbs(("Home", "Main.dc.html"), ("Shop by need", None))}
<div style="display: flex; flex-wrap: wrap; gap: 24px 48px; align-items: flex-end; justify-content: space-between">
<div style="display: flex; flex-direction: column; gap: 16px; max-width: 640px">
<h1 class="h1p">Shop by need</h1>
<p class="lede">Pick what’s bothering you and we’ll show what helps. Everything here is also in one of our two kits.</p>
</div>
<a href="Product.dc.html" class="btn2">Compare the two kits</a>
</div>
</div>
</section>

<div style="position: sticky; top: 0; z-index: 2; background: #FDF6F3; border-bottom: 1px solid #EBCFCF">
<div class="wrap" style="display: flex; align-items: center; gap: 16px; padding-top: 12px; padding-bottom: 12px">
<nav aria-label="Filter by need" style="display: flex; gap: 8px; overflow-x: auto; flex: 1; min-width: 0; padding-bottom: 2px">{pills}</nav>
<label class="hide-xs" style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: #6E5050; white-space: nowrap">Sort by
<select class="input" style="width: auto; min-height: 44px; border-radius: 999px; font-size: 14px"><option>Best sellers</option><option>Price, low to high</option><option>Price, high to low</option></select></label>
</div>
</div>

<section class="sec" style="padding: 48px 0 80px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 56px">

<a href="Product.dc.html" style="text-decoration: none; color: #FDF6F3; background: #4B3030; border-radius: 28px; overflow: hidden; display: flex; flex-wrap: wrap">
<img src="{IMG["kit_note"]}" alt="Basic Kit open, with the gift note inside the lid" style="display: block; flex: 1 1 420px; min-width: 0; height: 320px; object-fit: cover">
<div style="flex: 1 1 380px; min-width: 0; padding: 40px; display: flex; flex-direction: column; gap: 16px; justify-content: center; box-sizing: border-box">
<span style="font-size: 15px; font-weight: 500; color: #D9B76A">Not sure where to start?</span>
<span style="font: 500 40px/1.1 Cormorant Garamond,serif">Get a kit. It covers every need on this page.</span>
<span style="font-size: 16px; color: #F6DFDF">Basic Kit from ₹2,999 · Premium Kit ₹4,499 · both gift-boxed</span>
<span class="btn" style="align-self: flex-start">Compare kits</span>
</div>
</a>

{group("Bathroom visits", "For the first tender trips after delivery: gentle cleansing and soothing soaks.", [5, 6], "2 products")}
{group("Cramps and back pain", "Warmth and a slow soak for after-birth cramps and a sore back.", [3, 7], "2 products")}
{group("Belly and core", "Support while your core finds its strength again.", [2], "1 product")}
{group("Rest and healing", "A warm daily ritual for the weeks you’re rebuilding.", [4], "1 product")}

<section style="background: #F6DFDF; border-radius: 28px; padding: 40px; display: flex; flex-wrap: wrap; gap: 24px; align-items: center; justify-content: space-between">
<div style="display: flex; flex-direction: column; gap: 8px; max-width: 560px"><h2 class="h3">Bleeding and pads</h2><p class="body">Maternity pads and disposable panties come in every kit. We don’t sell them on their own yet.</p></div>
<a href="Product.dc.html" class="btn">See what’s in the Basic Kit</a>
</section>

<section style="display: flex; flex-wrap: wrap; gap: 24px; align-items: center; justify-content: space-between; border: 1px solid #EBCFCF; border-radius: 28px; padding: 32px 40px">
<div style="display: flex; flex-direction: column; gap: 8px; max-width: 560px"><h2 class="h3">Still not sure what you need?</h2><p class="body">Message us on WhatsApp. A real person, Monday to Saturday, 10 AM to 7 PM.</p></div>
<a href="Help.dc.html" class="btn2">{ic("chat", 20)}Chat on WhatsApp</a>
</section>

</div>
</section>
{FOOTER}'''


BASIC_ITEMS = [
    ("Maternity pads", "Dependable protection for postpartum bleeding. Change every 2 to 3 hours, or as needed."),
    ("Disposable panties", "Wear, use and throw away. No laundry in the first weeks."),
    ("Peri wash bottle", "Fill with warm water to cleanse the perineal area gently after each bathroom visit."),
    ("Toilet seat sanitiser", "Spray before use, useful when you share a bathroom with family and guests."),
    ("Sanitising wipes", "Quick cleansing for hands and face, wherever you are."),
    ("[Item 6: confirm with client]", "[Short line on what it does]"),
    ("[Item 7: confirm with client]", "[Short line on what it does]"),
]


def product():
    thumbs = [("basic_open", "Basic Kit, open box"), ("kit_note", "Kit with the gift note in the lid"), ("flatlay", "Everything in the kit laid out"), ("giftbox", "The closed gift box with ribbon")]
    th = "".join(
        f'<button aria-label="Show photo {i+1}: {a}" style="padding: 0; border: {"2px solid #7F6020" if i == 0 else "1px solid #EBCFCF"}; border-radius: 12px; overflow: hidden; background: #F6DFDF; height: 96px; cursor: pointer; min-width: 0"><img src="{IMG[k]}" alt="" style="display: block; width: 100%; height: 100%; object-fit: cover"></button>'
        for i, (k, a) in enumerate(thumbs))
    inside = "".join(
        f'<li style="display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid #EBCFCF"><span style="font: 500 27px/1 Cormorant Garamond,serif; color: #7F6020; width: 32px; flex: none">{i+1}</span><span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500; font-size: 16px">{n}</b><span style="font-size: 15px; color: #6E5050; line-height: 1.55">{d}</span></span></li>'
        for i, (n, d) in enumerate(BASIC_ITEMS))
    review = '''<figure style="margin: 0; background: #FFFFFF; border: 1px solid #EBCFCF; border-radius: 20px; padding: 24px; display: flex; flex-direction: column; gap: 12px"><span class="small">[Star rating] · [Date]</span><b style="font: 500 17px Figtree, sans-serif">[Review headline]</b><blockquote style="margin: 0; font-size: 15px; line-height: 1.6; color: #6E5050">[Real buyer review, pulled from WooCommerce reviews]</blockquote><figcaption class="small">[Name] · Verified buyer</figcaption></figure>'''
    return f'''{header("Recovery kits")}
<section style="padding: 32px 0 64px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 24px">
{crumbs(("Home", "Main.dc.html"), ("Recovery kits", "Shop.dc.html"), ("Basic Maternity Kit", None))}
<div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">

<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 12px">
<div style="position: relative; border-radius: 28px; overflow: hidden; background: #F6DFDF; aspect-ratio: 1 / 1"><img src="{IMG["basic_open"]}" alt="Basic Maternity Kit, open gift box with pads, panties and peri bottle" style="display: block; width: 100%; height: 100%; object-fit: cover"><span class="tag" style="position: absolute; top: 16px; left: 16px; background: #FDF6F3">Best seller</span></div>
<div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px">{th}</div>
</div>

<div style="flex: 1 1 440px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<div style="display: flex; flex-direction: column; gap: 12px">
<h1 class="h1p" style="font-size: 48px">Basic Maternity Kit</h1>
<a href="#reviews" class="small" style="color: #745959">[Star rating] · [Review count] reviews</a>
<p class="body" style="font-size: 17px">The 7 essentials for your first weeks home, packed in one gift box. Less to figure out, more time to rest.</p>
</div>
<div style="display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap">
<span style="font: 500 30px Figtree, sans-serif">₹2,999</span><s style="font-size: 17px; color: #745959">₹3,499</s><span class="tag">You save ₹500</span>
</div>
<span class="small" style="margin-top: -12px">[Inclusive of all taxes: confirm]</span>

<fieldset style="border: 0; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px">
<legend style="font-size: 14px; font-weight: 500; padding: 0; margin-bottom: 12px">Choose your kit</legend>
<div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px">
<label class="opt on" style="flex-direction: column; gap: 4px; padding: 15px 19px"><span style="display: flex; justify-content: space-between; gap: 8px; align-items: center"><b style="font-weight: 500">Basic Kit</b><input type="radio" name="kit" checked></span><span class="small">7 essentials · ₹2,999</span></label>
<label class="opt" style="flex-direction: column; gap: 4px; padding: 16px 20px"><span style="display: flex; justify-content: space-between; gap: 8px; align-items: center"><b style="font-weight: 500">Premium Kit</b><input type="radio" name="kit"></span><span class="small">Basic + extras · ₹4,499</span></label>
</div>
</fieldset>

<div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center">
<div class="stepper" role="group" aria-label="Quantity"><button aria-label="Decrease quantity">{ic("minus", 18)}</button><span>1</span><button aria-label="Increase quantity">{ic("plus", 18)}</button></div>
<a href="Cart.dc.html" class="btn" style="flex: 1 1 200px">Add to bag · ₹2,999</a>
</div>
<div style="display: flex; gap: 12px">
<a href="Checkout.dc.html" class="btn2" style="flex: 1">Buy now</a>
<button class="icon-btn" aria-label="Add to wishlist" style="border: 1px solid #9C7E7E; border-radius: 999px; width: 48px; height: 48px; flex: none">{ic("heart", 20)}</button>
</div>

<div class="card" style="display: flex; flex-direction: column; gap: 12px; padding: 20px">
<label class="field" for="pin">Check delivery to your pincode</label>
<div style="display: flex; gap: 8px"><input id="pin" class="input" inputmode="numeric" value="110030" style="flex: 1"><button class="btn2" style="min-height: 48px">Check</button></div>
<span style="display: flex; gap: 8px; align-items: center; font-size: 14px; color: #2F6B3F">{ic("truck", 18)}Delivers to New Delhi 110030 by [date from Shiprocket] · COD available</span>
</div>

{trust_row()}

<div>
{acc("What’s inside", '<ul style="margin: 0; padding-left: 18px; line-height: 1.9"><li>Maternity pads</li><li>Disposable panties</li><li>Peri wash bottle</li><li>Toilet seat sanitiser</li><li>Sanitising wipes</li><li>[Items 6 and 7: confirm with client]</li></ul><p style="margin: 8px 0 0">Box size 28 × 20 × 10 cm.</p>', True)}
{acc("How to use it", "Keep the box by your bed or in your hospital bag. Use the peri bottle with warm water after every bathroom visit, change pads every 2 to 3 hours, and spray the seat sanitiser before you sit. [Client to add any item-specific instructions.]")}
{acc("Delivery, COD and returns", "Free delivery on kits. Cash on delivery available on most pincodes. Return or exchange unopened items within 7 days. [Delivery time: confirm, the old site says 3 to 6 days.]")}
</div>
</div>
</div>
</div>
</section>

<section class="sec" style="padding: 80px 0; background: #F6DFDF">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
<div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
<p class="eyebrow">What’s inside</p>
<h2 class="h2">Seven things you’ll reach for every day</h2>
<p class="body">Picked by a mother who needed each of them and didn’t have them. Each one is there for a reason.</p>
<img src="{IMG["flatlay"]}" alt="Everything in the Basic Kit laid out" style="display: block; width: 100%; height: 360px; object-fit: cover; border-radius: 20px; margin-top: 8px">
</div>
<ol style="flex: 1 1 480px; min-width: 0; list-style: none; margin: 0; padding: 0; border-top: 1px solid #EBCFCF">{inside}</ol>
</div>
</section>

<section class="sec" style="padding: 80px 0">
<div class="wrap" style="display: flex; flex-direction: column; gap: 28px">
<div style="display: flex; flex-direction: column; gap: 12px"><p class="eyebrow">Often bought with</p><h2 class="h2">Add these for weeks two to six</h2></div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px">{P(3)}{P(4)}{P(2)}{P(5)}</div>
</div>
</section>

<section id="reviews" class="sec" style="padding: 80px 0; border-top: 1px solid #EBCFCF">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
<p class="eyebrow">Reviews</p>
<h2 class="h2">What mothers say</h2>
<span style="font: 500 63px/1 Cormorant Garamond,serif">[4.x]</span>
<span class="small">[Star rating] · based on [N] verified reviews</span>
<a href="#" class="btn2" style="align-self: flex-start">Write a review</a>
<p class="small" style="margin: 0">Only buyers can review. Reviews come from WooCommerce and show the verified buyer label.</p>
</div>
<div style="flex: 999 1 560px; min-width: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px">{review}{review}{review}{review}</div>
</div>
</section>

<section class="sec" style="padding: 80px 0; background: #F6DFDF">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px">
<div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 12px"><p class="eyebrow">Questions</p><h2 class="h2">Before you order</h2><p class="body">Can’t see your question? <a href="Help.dc.html">Message us on WhatsApp</a>.</p></div>
<div style="flex: 999 1 560px; min-width: 0">
{acc("When should I order the kit?", "Most mothers order around week 34 to 36 so it’s packed in the hospital bag. You can also send it to the hospital or home after delivery.", True)}
{acc("Is it for a vaginal delivery or a C-section?", "[Client to confirm: which items suit each, and whether anything changes after a C-section.]")}
{acc("What’s the difference between Basic and Premium?", "Premium has everything in Basic plus comfort and healing extras. [Premium list: confirm with client.]")}
{acc("Can I send it as a gift?", "Yes. Every kit comes gift-boxed. Add a gift note at checkout and we leave the invoice out.")}
{acc("Can I return it?", "Unopened items can be returned or exchanged within 7 days of delivery. For hygiene reasons, opened pads, panties and wipes can’t be returned. [Confirm policy wording.]")}
</div>
</div>
</section>

<div class="only-sm" style="position: sticky; bottom: 0; z-index: 3; background: #FDF6F3; border-top: 1px solid #EBCFCF; padding: 12px 16px; gap: 12px; align-items: center; justify-content: space-between">
<span style="display: flex; flex-direction: column"><b style="font-weight: 500">₹2,999</b><span class="small">Basic Kit</span></span>
<a href="Cart.dc.html" class="btn" style="flex: 1">Add to bag</a>
</div>
{FOOTER}'''


def line_item(img, name, meta, p, mrp, qty=1, alt=""):
    return f'''<li style="display: flex; gap: 20px; padding: 24px 0; border-bottom: 1px solid #EBCFCF">
<img src="{img}" alt="{alt}" style="display: block; width: 112px; height: 136px; object-fit: cover; border-radius: 16px; background: #F6DFDF; flex: none">
<div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 8px">
<div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap"><a href="Product.dc.html" style="font: 500 17px/1.3 Figtree, sans-serif; color: #4B3030; text-decoration: none">{name}</a>{price(p*qty, mrp*qty if mrp else None, 16)}</div>
<span class="small">{meta}</span>
<div style="display: flex; gap: 12px; align-items: center; margin-top: auto; flex-wrap: wrap">
<div class="stepper" role="group" aria-label="Quantity for {name}"><button aria-label="Decrease">{ic("minus", 18)}</button><span>{qty}</span><button aria-label="Increase">{ic("plus", 18)}</button></div>
<button class="icon-btn" style="width: auto; padding: 0 12px; font: 500 14px Figtree, sans-serif; color: #6E5050">Remove</button>
<button class="icon-btn hide-xs" style="width: auto; padding: 0 12px; font: 500 14px Figtree, sans-serif; color: #6E5050">Move to wishlist</button>
</div>
</div>
</li>'''


def summary_rows(rows, total_label, total, note=None):
    r = "".join(f'<div style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px"><span style="color: #6E5050">{a}</span><span>{b}</span></div>' for a, b in rows)
    n = f'<span class="small">{note}</span>' if note else ""
    return f'''{r}
<div style="display: flex; justify-content: space-between; gap: 12px; border-top: 1px solid #EBCFCF; padding-top: 16px; align-items: baseline"><b style="font-weight: 500; font-size: 17px">{total_label}</b><b style="font: 500 24px Figtree, sans-serif">{total}</b></div>{n}'''


def cart():
    return f'''{header(None, 2)}
<section class="sec" style="padding: 48px 0 80px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap">
<h1 class="h1p">Your bag</h1>
<a href="Shop.dc.html" style="font-weight: 500">Keep shopping</a>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">

<div class="main" style="display: flex; flex-direction: column; gap: 32px">
<div style="background: #F6DFDF; border-radius: 16px; padding: 16px 20px; display: flex; gap: 12px; align-items: center; font-size: 15px"><span style="color: #7F6020; display: flex">{ic("truck")}</span>Your kit ships free. [Delivery estimate appears after pincode]</div>
<ul style="list-style: none; margin: 0; padding: 0; border-top: 1px solid #EBCFCF">
{line_item(IMG["basic_open"], "Basic Maternity Kit", "7 essentials · gift-boxed", 2999, 3499, 1, "Basic Maternity Kit")}
{line_item(IMG["heat"], "The Golden Months Heating Belt", "Cramps and back pain", 999, 1099, 1, "Pink heating belt")}
</ul>

<div class="card" style="display: flex; flex-direction: column; gap: 4px; background: #FDF6F3">
<label class="check" style="padding-top: 0"><input type="checkbox" checked><span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">This is a gift</b><span class="small">We’ll leave the invoice out and add your note to the box.</span></span></label>
<label class="field" style="margin-top: 12px">Your note<textarea class="input" placeholder="Congratulations! Rest, heal, let us look after you.">Rest well, we’re so proud of you. Love, Ria</textarea><span class="hint">Up to 200 characters</span></label>
</div>

<div style="display: flex; flex-direction: column; gap: 20px">
<h2 class="h3">Add to your order</h2>
<div style="display: flex; gap: 16px; align-items: center; border: 1px solid #EBCFCF; border-radius: 20px; padding: 12px; background: #FFFFFF; flex-wrap: wrap">
<img src="{IMG["tea"]}" alt="The Golden Brew recovery tea tin" style="display: block; width: 80px; height: 80px; border-radius: 12px; object-fit: cover">
<span style="flex: 1 1 200px; display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">The Golden Brew Recovery Tea</b><span class="small">A warm daily ritual for weeks 4 to 6</span>{price(699, 750, 14)}</span>
<a href="#" class="btn2" style="min-height: 44px">Add</a>
</div>
</div>
</div>

<aside class="side" style="flex-basis: 400px; display: flex; flex-direction: column; gap: 16px">
<div class="card" style="display: flex; flex-direction: column; gap: 16px">
<h2 style="margin: 0; font: 500 20px Figtree, sans-serif">Order summary</h2>
<form style="display: flex; gap: 8px; align-items: flex-end"><label class="field" style="flex: 1">Coupon code<input class="input" placeholder="e.g. GOLDEN10"></label><button class="btn2" type="submit">Apply</button></form>
{summary_rows([("Items (2)", "₹3,998"), ("You save on MRP", "₹600"), ("Delivery", "Free"), ("Gift box and note", "Free")], "Total", "₹3,998", "[Inclusive of all taxes: confirm]")}
<a href="Checkout.dc.html" class="btn" style="width: 100%">{ic("lock", 18)}Checkout securely</a>
<span class="small" style="text-align: center">UPI, cards, netbanking, wallets or cash on delivery</span>
</div>
<ul style="list-style: none; margin: 0; padding: 0 8px; display: flex; flex-direction: column; gap: 12px; font-size: 14px; color: #6E5050">
<li style="display: flex; gap: 12px; align-items: center"><span style="color: #7F6020; display: flex">{ic("return", 20)}</span>7-day returns or exchange on unopened items</li>
<li style="display: flex; gap: 12px; align-items: center"><span style="color: #7F6020; display: flex">{ic("chat", 20)}</span>Questions? <a href="Help.dc.html">WhatsApp us</a></li>
</ul>
</aside>
</div>
</div>
</section>
{FOOTER}'''


def step_head(n, title, done=False):
    mark = ic("check", 16, 2.2) if done else str(n)
    bg = "#C9A04E" if not done else "#4B3030"
    col = "#4B3030" if not done else "#FDF6F3"
    return f'<h2 style="margin: 0; display: flex; gap: 12px; align-items: center; font: 500 20px Figtree, sans-serif"><span style="width: 32px; height: 32px; border-radius: 50%; background: {bg}; color: {col}; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; flex: none">{mark}</span>{title}</h2>'


def checkout():
    mini = lambda img, n, q, p: f'<li style="display: flex; gap: 12px; align-items: center"><span style="position: relative; flex: none"><img src="{img}" alt="" style="display: block; width: 64px; height: 64px; border-radius: 12px; object-fit: cover"><span style="position: absolute; top: -6px; right: -6px; min-width: 22px; height: 22px; border-radius: 999px; background: #4B3030; color: #FDF6F3; font-size: 12px; display: flex; align-items: center; justify-content: center">{q}</span></span><span style="flex: 1; font-size: 15px">{n}</span><span style="font-size: 15px">{p}</span></li>'
    return f'''{checkout_header()}
<section class="sec" style="padding: 40px 0 80px">
<div class="wrap" style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">

<form class="main" style="display: flex; flex-direction: column; gap: 32px">
<h1 class="h1p" style="font-size: 44px">Checkout</h1>

<section class="card" style="display: flex; flex-direction: column; gap: 20px">
{step_head(1, "Contact")}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px">
<label class="field">Mobile number<input class="input" type="tel" value="+91 98100 12345"><span class="hint">For delivery updates on WhatsApp</span></label>
<label class="field">Email<input class="input" type="email" value="ria@example.com"><span class="hint">For your receipt</span></label>
</div>
<span class="small">Have an account? <a href="SignIn.dc.html">Sign in</a> for saved addresses. Or check out as a guest.</span>
</section>

<section class="card" style="display: flex; flex-direction: column; gap: 20px">
{step_head(2, "Delivery address")}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px">
<label class="field">Full name<input class="input" value="Priya Sharma"></label>
<label class="field">Her phone number<input class="input" type="tel" value="+91 99100 67890"><span class="hint">The courier calls this number</span></label>
<label class="field">Pincode<input class="input" inputmode="numeric" value="110017"><span class="hint" style="color: #2F6B3F">New Delhi, Delhi · COD available</span></label>
<label class="field">City<input class="input" value="New Delhi"></label>
<label class="field" style="grid-column: 1 / -1">Flat, house, building<input class="input" value="B-24, Second floor"></label>
<label class="field" style="grid-column: 1 / -1">Area, street<input class="input" value="Malviya Nagar"></label>
<label class="field">Landmark (optional)<input class="input" placeholder="Near the metro station"></label>
<label class="field">State<select class="input"><option>Delhi</option></select></label>
</div>
<label class="check"><input type="checkbox" checked>Billing address is the same</label>
</section>

<section class="card" style="display: flex; flex-direction: column; gap: 16px">
{step_head(3, "Gift options")}
<label class="check" style="padding-top: 0"><input type="checkbox" checked><span>Send as a gift: no invoice or prices in the box</span></label>
<label class="field">Gift note<textarea class="input">Rest well, we’re so proud of you. Love, Ria</textarea></label>
</section>

<section class="card" style="display: flex; flex-direction: column; gap: 16px">
{step_head(4, "Payment")}
<label class="opt on"><input type="radio" name="pay" checked><span style="display: flex; flex-direction: column; gap: 4px; flex: 1"><b style="font-weight: 500">Pay online</b><span class="small">UPI, cards, netbanking and wallets, by Razorpay. You’ll confirm in the Razorpay window.</span><span style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px"><span class="tag">UPI</span><span class="tag">Cards</span><span class="tag">Netbanking</span><span class="tag">Wallets</span></span></span></label>
<label class="opt"><input type="radio" name="pay"><span style="display: flex; flex-direction: column; gap: 4px; flex: 1"><b style="font-weight: 500">Cash on delivery</b><span class="small">Pay the courier in cash or UPI. [COD fee, if any: confirm]</span></span></label>
</section>

<button type="submit" class="btn" style="min-height: 56px; font-size: 17px">{ic("lock", 18)}Pay ₹3,998</button>
<span class="small" style="text-align: center; margin-top: -16px">By placing this order you agree to our <a href="Policy.dc.html">terms</a> and <a href="Policy.dc.html">returns policy</a>.</span>
</form>

<aside class="side" style="flex-basis: 400px; display: flex; flex-direction: column; gap: 16px">
<div class="card" style="display: flex; flex-direction: column; gap: 20px; background: #FDF6F3">
<div style="display: flex; justify-content: space-between; align-items: center"><h2 style="margin: 0; font: 500 20px Figtree, sans-serif">Your order</h2><a href="Cart.dc.html" style="font-size: 14px; font-weight: 500">Edit bag</a></div>
<ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 16px">
{mini(IMG["basic_open"], "Basic Maternity Kit", 1, "₹2,999")}
{mini(IMG["heat"], "Heating Belt", 1, "₹999")}
</ul>
<form style="display: flex; gap: 8px; align-items: flex-end"><label class="field" style="flex: 1">Coupon code<input class="input" placeholder="e.g. GOLDEN10"></label><button class="btn2" type="submit">Apply</button></form>
{summary_rows([("Subtotal", "₹3,998"), ("Delivery", "Free"), ("Gift box and note", "Free")], "Total", "₹3,998", "[Inclusive of all taxes: confirm]")}
</div>
<div style="display: flex; flex-direction: column; gap: 12px; padding: 0 8px; font-size: 14px; color: #6E5050">
<span style="display: flex; gap: 12px; align-items: center"><span style="color: #7F6020; display: flex">{ic("lock", 20)}</span>Payments are processed by Razorpay. We never see your card details.</span>
<span style="display: flex; gap: 12px; align-items: center"><span style="color: #7F6020; display: flex">{ic("chat", 20)}</span>Stuck? WhatsApp +91 98702 54391</span>
</div>
</aside>
</div>
</section>
<footer style="border-top: 1px solid #EBCFCF; padding: 24px 0; font-size: 13px; color: #745959"><div class="wrap" style="display: flex; gap: 16px; flex-wrap: wrap; justify-content: space-between"><span>© 2026 The Golden Months™</span><span><a href="Policy.dc.html" style="color: #745959">Shipping</a> · <a href="Policy.dc.html" style="color: #745959">Returns</a> · <a href="Policy.dc.html" style="color: #745959">Privacy</a></span></div></footer>'''


def progress(steps, current, dark=False):
    """Horizontal order-status tracker. steps: list of (label, sub)."""
    out = []
    for i, (lab, sub) in enumerate(steps):
        done = i <= current
        dot_bg = "#C9A04E" if done else "#FDF6F3"
        dot_bd = "#C9A04E" if done else "#9C7E7E"
        bar = "#C9A04E" if i < current else "#EBCFCF"
        line = "" if i == len(steps) - 1 else f'<span style="position: absolute; top: 11px; left: 24px; right: 0; height: 2px; background: {bar}"></span>'
        out.append(f'''<li style="position: relative; display: flex; flex-direction: column; gap: 8px; padding-right: 8px; min-width: 0">{line}<span style="position: relative; width: 24px; height: 24px; border-radius: 50%; background: {dot_bg}; border: 2px solid {dot_bd}; box-sizing: border-box; display: flex; align-items: center; justify-content: center; color: #4B3030">{ic("check", 14, 2.4) if done else ""}</span><b style="font-weight: 500; font-size: 15px">{lab}</b><span class="small">{sub}</span></li>''')
    return f'<ol style="list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat({len(steps)}, minmax(0, 1fr)); gap: 0">{"".join(out)}</ol>'


def confirmed():
    return f'''{header(None, 0)}
<section class="sec" style="padding: 64px 0 80px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px; max-width: 960px">
<div style="display: flex; flex-direction: column; gap: 16px; align-items: flex-start">
<span style="width: 56px; height: 56px; border-radius: 50%; background: #C9A04E; color: #4B3030; display: flex; align-items: center; justify-content: center">{ic("check", 28, 2.2)}</span>
<h1 class="h1p">Thank you, Ria. Your order is in.</h1>
<p class="lede">Order #TGM-[10482] · we’ve sent the details to ria@example.com and WhatsApp. Priya’s gift box will be packed with your note.</p>
</div>

<div class="card" style="display: flex; flex-direction: column; gap: 24px">
<div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: baseline"><h2 style="margin: 0; font: 500 20px Figtree, sans-serif">What happens next</h2><span class="small">Expected by [date from Shiprocket]</span></div>
{progress([("Order placed", "Today"), ("Packed", "Within 1 working day [confirm]"), ("Shipped", "Tracking link on WhatsApp"), ("Delivered", "[Date]")], 0)}
</div>

<div style="display: flex; flex-wrap: wrap; gap: 24px">
<div class="card" style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
<h2 style="margin: 0; font: 500 18px Figtree, sans-serif">Order summary</h2>
<div style="display: flex; justify-content: space-between; font-size: 15px"><span>Basic Maternity Kit × 1</span><span>₹2,999</span></div>
<div style="display: flex; justify-content: space-between; font-size: 15px"><span>Heating Belt × 1</span><span>₹999</span></div>
<div style="display: flex; justify-content: space-between; font-size: 15px; color: #6E5050"><span>Delivery</span><span>Free</span></div>
<div style="display: flex; justify-content: space-between; border-top: 1px solid #EBCFCF; padding-top: 12px"><b style="font-weight: 500">Paid by UPI</b><b style="font-weight: 500">₹3,998</b></div>
</div>
<div class="card" style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font: 500 18px Figtree, sans-serif">Delivering to</h2>
<p class="body" style="font-size: 15px">Priya Sharma<br>B-24, Second floor, Malviya Nagar<br>New Delhi 110017 · +91 99100 67890</p>
<span class="tag" style="align-self: flex-start">{ic("gift", 16)}Gift: no prices in the box</span>
</div>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 24px">
<div style="flex: 1 1 380px; min-width: 0; background: #4B3030; color: #FDF6F3; border-radius: 28px; padding: 32px; display: flex; flex-direction: column; gap: 12px">
<span style="font-size: 15px; font-weight: 500; color: #D9B76A">Save your details</span>
<span style="font: 500 31px/1.15 Cormorant Garamond,serif">Create an account to track this order and reorder in one tap</span>
<form style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; margin-top: 8px"><label class="field" style="flex: 1 1 200px; color: #FDF6F3">Choose a password<input class="input" type="password" style="border: 0"></label><button class="btn" type="submit">Create account</button></form>
</div>
<div style="flex: 1 1 380px; min-width: 0; border: 1px solid #EBCFCF; border-radius: 28px; padding: 32px; display: flex; flex-direction: column; gap: 12px">
<span class="eyebrow">While you wait</span>
<span style="font: 500 31px/1.15 Cormorant Garamond,serif">How to take a sitz bath after delivery</span>
<p class="body" style="font-size: 15px">A 4-minute read on one of the simplest things that helps.</p>
<a href="GuidePost.dc.html" class="btn2" style="align-self: flex-start">Read the guide</a>
</div>
</div>
</div>
</section>
{FOOTER}'''
