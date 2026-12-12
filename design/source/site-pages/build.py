import sys, os, json
sys.path.insert(0, os.path.dirname(__file__))
from common import page
from pages_shop import shop, product, cart, checkout, confirmed
from pages_account import signin, account, track, wishlist
from pages_content import ourstory, help_page, guides, guidepost, gift, hospitalbag, policy

PAGES = [
 ("Shop", "Shop by need", shop, "shop"),
 ("Product", "Product page: Basic Maternity Kit", product, "shop"),
 ("GiftAMother", "Gift a mother", gift, "shop"),
 ("Cart", "Bag", cart, "checkout"),
 ("Checkout", "Checkout", checkout, "checkout"),
 ("OrderConfirmed", "Order confirmed", confirmed, "checkout"),
 ("SignIn", "Sign in or create an account", signin, "account"),
 ("Account", "My account", account, "account"),
 ("TrackOrder", "Track my order", track, "account"),
 ("Wishlist", "Wishlist", wishlist, "account"),
 ("OurStory", "Our story", ourstory, "content"),
 ("HospitalBag", "Hospital bag list", hospitalbag, "content"),
 ("Guides", "Guides", guides, "content"),
 ("GuidePost", "Guide: how to take a sitz bath", guidepost, "content"),
 ("Help", "Help: FAQs and contact", help_page, "content"),
 ("Policy", "Policy page: shipping and delivery", policy, "content"),
]
heights = json.load(open("heights.json")) if os.path.exists("heights.json") else {}
os.makedirs("out/project", exist_ok=True)
for name, title, fn, pg in PAGES:
    body = fn()
    for suffix, w in (("", 1440), ("-phone", 390)):
        key = name + suffix
        h = heights.get(key, 4000)
        open(f"out/project/{key}.dc.html", "w").write(page(f"{title}{' (phone)' if suffix else ''}", body, w, h))
json.dump([(n, t, p) for n, t, _, p in PAGES], open("pages.json", "w"))
print("ok")
