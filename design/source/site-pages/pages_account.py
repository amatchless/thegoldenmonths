from common import *
from pages_shop import progress


def signin():
    return f'''{header(None)}
<section class="sec" style="padding: 64px 0 96px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 640px">
<h1 class="h1p">Sign in or create an account</h1>
<p class="lede">Track orders, keep your wishlist on every device, and check out faster next time. You can always check out as a guest.</p>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: stretch">

<form class="card" style="flex: 1 1 400px; min-width: 0; display: flex; flex-direction: column; gap: 20px; padding: 32px">
<h2 class="h3">Sign in</h2>
<label class="field">Email or mobile number<input class="input" autocomplete="username" value="ria@example.com"></label>
<label class="field"><span style="display: flex; justify-content: space-between; gap: 12px">Password<a href="#" style="font-weight: 500; font-size: 14px">Forgot password?</a></span><input class="input" type="password" autocomplete="current-password" value="••••••••"></label>
<label class="check" style="padding-top: 0"><input type="checkbox" checked>Keep me signed in on this device</label>
<button type="submit" class="btn">Sign in</button>
</form>

<form style="flex: 1 1 400px; min-width: 0; display: flex; flex-direction: column; gap: 20px; padding: 32px; border: 1px solid #EBCFCF; border-radius: 20px; box-sizing: border-box">
<h2 class="h3">New here?</h2>
<label class="field">Full name<input class="input" autocomplete="name"></label>
<label class="field">Email<input class="input" type="email" autocomplete="email"></label>
<label class="field">Mobile number<input class="input" type="tel" placeholder="+91"><span class="hint">For order updates on WhatsApp</span></label>
<label class="field">Create a password<input class="input" type="password" autocomplete="new-password"><span class="hint">At least 8 characters</span></label>
<label class="check" style="padding-top: 0"><input type="checkbox"><span>Send me the hospital bag checklist and recovery tips on WhatsApp</span></label>
<button type="submit" class="btn2">Create account</button>
</form>
</div>

<ul style="list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px">
<li style="display: flex; gap: 12px; align-items: center; font-size: 15px; color: #6E5050"><span style="color: #7F6020; display: flex">{ic("truck")}</span>Live order tracking from Shiprocket</li>
<li style="display: flex; gap: 12px; align-items: center; font-size: 15px; color: #6E5050"><span style="color: #7F6020; display: flex">{ic("heart")}</span>Your wishlist follows you to any device</li>
<li style="display: flex; gap: 12px; align-items: center; font-size: 15px; color: #6E5050"><span style="color: #7F6020; display: flex">{ic("pin")}</span>Saved addresses for you and the mothers you gift</li>
</ul>
</div>
</section>
{FOOTER}'''


ACCOUNT_NAV = [("Overview", "Account.dc.html"), ("Orders", "Account.dc.html"), ("Track an order", "TrackOrder.dc.html"),
               ("Wishlist", "Wishlist.dc.html"), ("Addresses", "Account.dc.html"), ("Account details", "Account.dc.html")]


def account_nav(active):
    items = "".join(
        f'<a href="{h}" style="display: flex; align-items: center; min-height: 44px; padding: 0 16px; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 15px; white-space: nowrap; {"background: #F6DFDF; color: #4B3030" if t == active else "color: #6E5050"}"{" aria-current=\"page\"" if t == active else ""}>{t}</a>'
        for t, h in ACCOUNT_NAV)
    return f'''<nav aria-label="Account" class="subnav" style="flex: 1 1 220px; max-width: 100%; min-width: 0; display: flex; flex-direction: column; gap: 4px">
<div class="subnav-row">{items}</div>
<a href="SignIn.dc.html" class="signout" style="display: flex; align-items: center; min-height: 44px; padding: 0 16px; font-size: 15px; color: #6E5050">Sign out</a>
</nav>'''


def order_row(no, date, items, total, status, st_color="#4B3030", action="View"):
    return f'''<tr style="border-bottom: 1px solid #EBCFCF">
<td style="padding: 16px 12px 16px 0; font-weight: 500">{no}</td><td style="padding: 16px 12px">{date}</td><td style="padding: 16px 12px; color: #6E5050">{items}</td><td style="padding: 16px 12px">{total}</td>
<td style="padding: 16px 12px"><span class="tag" style="color: {st_color}">{status}</span></td><td style="padding: 16px 0 16px 12px; text-align: right"><a href="TrackOrder.dc.html" style="font-weight: 500">{action}</a></td></tr>'''


def account():
    return f'''{header(None)}
<section class="sec" style="padding: 48px 0 96px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 8px"><h1 class="h1p">Hi, Ria</h1><p class="lede">Your orders, saved items and addresses in one place.</p></div>
<div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
{account_nav("Overview")}
<div style="flex: 999 1 640px; min-width: 0; display: flex; flex-direction: column; gap: 32px">

<div class="card" style="display: flex; flex-direction: column; gap: 24px">
<div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: flex-start">
<div style="display: flex; flex-direction: column; gap: 4px"><span class="small">Latest order · #TGM-[10482] · placed 6 Dec</span><h2 style="margin: 0; font: 500 20px Figtree, sans-serif">On its way to Priya · arrives by [date]</h2></div>
<a href="TrackOrder.dc.html" class="btn2" style="min-height: 44px">Track order</a>
</div>
{progress([("Placed", "6 Dec"), ("Packed", "7 Dec"), ("Shipped", "7 Dec"), ("Out for delivery", ""), ("Delivered", "")], 2)}
<div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap">
<img src="{IMG["basic_open"]}" alt="Basic Maternity Kit" style="width: 56px; height: 56px; border-radius: 12px; object-fit: cover">
<img src="{IMG["heat"]}" alt="Heating Belt" style="width: 56px; height: 56px; border-radius: 12px; object-fit: cover">
<span class="small">Basic Maternity Kit, Heating Belt · ₹3,998</span>
</div>
</div>

<section style="display: flex; flex-direction: column; gap: 16px">
<div style="display: flex; justify-content: space-between; align-items: baseline"><h2 class="h3">Orders</h2></div>
<div style="overflow-x: auto; border: 1px solid #EBCFCF; border-radius: 20px; background: #FFFFFF; padding: 0 24px">
<table style="width: 100%; min-width: 640px; border-collapse: collapse; font-size: 15px">
<thead><tr style="text-align: left; color: #745959; font-size: 13px; border-bottom: 1px solid #EBCFCF"><th style="padding: 16px 12px 12px 0; font-weight: 500">Order</th><th style="padding: 16px 12px 12px; font-weight: 500">Date</th><th style="padding: 16px 12px 12px; font-weight: 500">Items</th><th style="padding: 16px 12px 12px; font-weight: 500">Total</th><th style="padding: 16px 12px 12px; font-weight: 500">Status</th><th style="padding: 16px 0 12px 12px"><span style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0)">Action</span></th></tr></thead>
<tbody>
{order_row("#TGM-[10482]", "6 Dec 2026", "Basic Kit, Heating Belt", "₹3,998", "Shipped", "#4B3030", "Track")}
{order_row("#TGM-[10311]", "18 Nov 2026", "Golden Brew Tea × 2", "₹1,398", "Delivered", "#2F6B3F", "Buy again")}
{order_row("#TGM-[10207]", "2 Nov 2026", "Sitz Bath Salt", "₹410", "Returned", "#4B3030", "View")}
</tbody>
</table>
</div>
<span class="small">[Sample orders shown for layout]</span>
</section>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px">
<div class="card" style="display: flex; flex-direction: column; gap: 12px">
<div style="display: flex; justify-content: space-between; gap: 8px; align-items: center"><h2 style="margin: 0; font: 500 17px Figtree, sans-serif">Your address</h2><span class="tag">Default</span></div>
<p class="body" style="font-size: 15px">Ria Kapoor<br>C-11, Saket<br>New Delhi 110017<br>+91 98100 12345</p>
<a href="#" style="font-weight: 500; font-size: 15px; margin-top: auto">Edit</a>
</div>
<div class="card" style="display: flex; flex-direction: column; gap: 12px">
<div style="display: flex; justify-content: space-between; gap: 8px; align-items: center"><h2 style="margin: 0; font: 500 17px Figtree, sans-serif">Priya (gift)</h2></div>
<p class="body" style="font-size: 15px">Priya Sharma<br>B-24, Malviya Nagar<br>New Delhi 110017<br>+91 99100 67890</p>
<a href="#" style="font-weight: 500; font-size: 15px; margin-top: auto">Edit</a>
</div>
<a href="#" style="border: 1px dashed #9C7E7E; border-radius: 20px; display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 160px; text-decoration: none; font-weight: 500; color: #4B3030">{ic("plus", 20)}Add an address</a>
</div>

<a href="Wishlist.dc.html" style="display: flex; justify-content: space-between; align-items: center; gap: 16px; background: #F6DFDF; border-radius: 20px; padding: 24px; text-decoration: none; color: #4B3030; flex-wrap: wrap">
<span style="display: flex; gap: 16px; align-items: center"><span style="color: #7F6020; display: flex">{ic("heart")}</span><span style="display: flex; flex-direction: column; gap: 4px"><b style="font-weight: 500">3 items in your wishlist</b><span class="small">Premium Kit, Support Belt, Golden Brew Tea</span></span></span>
<span style="font-weight: 500; color: #7F6020">See wishlist →</span>
</a>
</div>
</div>
</div>
</section>
{FOOTER}'''


def track():
    events = [("7 Dec, 6:40 PM", "Shipped from New Delhi hub", "Bluedart · AWB [number]"),
              ("7 Dec, 11:15 AM", "Packed and handed to courier", ""),
              ("6 Dec, 4:02 PM", "Order confirmed", "Paid by UPI")]
    ev = "".join(f'<li style="display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid #EBCFCF"><span style="width: 10px; height: 10px; border-radius: 50%; background: {"#C9A04E" if i == 0 else "#9C7E7E"}; margin-top: 6px; flex: none"></span><span style="display: flex; flex-direction: column; gap: 4px; flex: 1"><b style="font-weight: 500; font-size: 15px">{t}</b><span class="small">{d}{" · " + x if x else ""}</span></span></li>' for i, (d, t, x) in enumerate(events))
    return f'''{header(None)}
<section class="sec" style="padding: 48px 0 96px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 40px">
<div style="display: flex; flex-wrap: wrap; gap: 32px 48px; align-items: flex-end; justify-content: space-between">
<div style="display: flex; flex-direction: column; gap: 12px; max-width: 560px">
{crumbs(("Home", "Main.dc.html"), ("Help", "Help.dc.html"), ("Track my order", None))}
<h1 class="h1p">Track my order</h1>
<p class="lede">Enter your order number and the phone number or email you ordered with. No account needed.</p>
</div>
<form class="card" style="flex: 1 1 480px; min-width: 0; max-width: 640px; display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end">
<label class="field" style="flex: 1 1 160px">Order number<input class="input" value="TGM-10482"></label>
<label class="field" style="flex: 1 1 200px">Phone or email<input class="input" value="+91 98100 12345"></label>
<button type="submit" class="btn">Track</button>
</form>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 32px; align-items: flex-start">
<div class="card" style="flex: 999 1 600px; min-width: 0; display: flex; flex-direction: column; gap: 32px; padding: 32px">
<div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; align-items: flex-start">
<div style="display: flex; flex-direction: column; gap: 8px"><span class="small">Order #TGM-[10482]</span><h2 class="h3">Shipped. Arrives by [date from Shiprocket]</h2></div>
<a href="#" class="btn2" style="min-height: 44px">Open courier tracking</a>
</div>
{progress([("Placed", "6 Dec"), ("Packed", "7 Dec"), ("Shipped", "7 Dec"), ("Out for delivery", ""), ("Delivered", "")], 2)}
<div style="display: flex; flex-direction: column; gap: 8px">
<h3 style="margin: 0; font: 500 17px Figtree, sans-serif">Updates</h3>
<ol style="list-style: none; margin: 0; padding: 0; border-top: 1px solid #EBCFCF">{ev}</ol>
<span class="small">Updates come from Shiprocket and also go to your WhatsApp. [Courier and AWB shown as placeholders]</span>
</div>
</div>

<aside class="side" style="display: flex; flex-direction: column; gap: 16px">
<div class="card" style="display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font: 500 17px Figtree, sans-serif">In this order</h2>
<div style="display: flex; gap: 12px; align-items: center"><img src="{IMG["basic_open"]}" alt="" style="width: 56px; height: 56px; border-radius: 12px; object-fit: cover"><span style="font-size: 15px">Basic Maternity Kit × 1</span></div>
<div style="display: flex; gap: 12px; align-items: center"><img src="{IMG["heat"]}" alt="" style="width: 56px; height: 56px; border-radius: 12px; object-fit: cover"><span style="font-size: 15px">Heating Belt × 1</span></div>
<span class="small">Delivering to Priya Sharma, New Delhi 110017</span>
</div>
<div style="background: #4B3030; color: #FDF6F3; border-radius: 20px; padding: 24px; display: flex; flex-direction: column; gap: 12px">
<b style="font: 500 27px/1.2 Cormorant Garamond,serif; font-weight: 400">Something not right?</b>
<span style="font-size: 15px; color: #F6DFDF">Late, damaged or wrong item: message us and we’ll sort it out.</span>
<a href="Help.dc.html" class="btn" style="align-self: flex-start">{ic("chat", 20)}WhatsApp us</a>
</div>
</aside>
</div>
</div>
</section>
{FOOTER}'''


def wishlist():
    return f'''{header(None)}
<section class="sec" style="padding: 48px 0 96px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap">
<div style="display: flex; flex-direction: column; gap: 12px"><h1 class="h1p">Your wishlist</h1><p class="lede">3 saved items</p></div>
<div style="display: flex; gap: 12px; flex-wrap: wrap"><a href="#" class="btn2">Share with family</a><a href="Cart.dc.html" class="btn">Add all to bag · ₹6,697</a></div>
</div>
<div style="background: #F6DFDF; border-radius: 16px; padding: 16px 20px; display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; font-size: 15px">
<span style="display: flex; gap: 12px; align-items: center"><span style="color: #7F6020; display: flex">{ic("heart")}</span>Saved on this device. Sign in to keep it on your phone and laptop.</span>
<a href="SignIn.dc.html" style="font-weight: 500">Sign in</a>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 32px 20px">
{P(1, cta="Move to bag", on=True)}
{P(2, cta="Move to bag", on=True)}
{P(4, cta="Move to bag", on=True)}
</div>
<section style="display: flex; flex-direction: column; gap: 24px; border-top: 1px solid #EBCFCF; padding-top: 48px; margin-top: 24px">
<h2 class="h3">You might also need</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 32px 20px">{P(3)}{P(5)}{P(0)}{P(6)}</div>
</section>
</div>
</section>
{FOOTER}'''
