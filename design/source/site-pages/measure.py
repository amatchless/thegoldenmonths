import re, subprocess, json, os, sys, glob
proxy = os.environ.get("HTTPS_PROXY") or os.environ.get("https_proxy") or ""
res = {}
from common import IMG
D="/mnt/project-files/golden-months/images/"
LOC={"hero":"hero-products.jpg","basic_open":"kit-open.jpg","kit_note":"basic-kit.jpg","premium":"premium-kit.jpg","flatlay":"kit-flatlay.jpg","giftbox":"gift-box.jpg","belt":"support-belt.jpg","mother_belt":"mother-belt.jpg","tea":"golden-brew-tea.jpg","heat":"heating-belt.jpg","heat_dark":"heating-belt.jpg","sitz":"sitz-bath-salt.jpg","rest":"mother-rest.jpg","rest_bed":"founder-mother.jpg","founder":"founder-namita.jpg"}
def sub_imgs(s):
    for k,v in IMG.items(): s=s.replace(v,"file://"+D+LOC[k])
    return s
for f in sorted(glob.glob("out/project/*.dc.html")):
    key = os.path.basename(f)[:-8]
    w = 390 if key.endswith("-phone") else 1440
    s = open(f).read()
    s = s.replace('<script src="./support.js"></script>', '')
    s = re.sub(r'<script type="text/x-dc".*?</script>', '', s, flags=re.S)
    s = s.replace('<x-dc>', '<div id="root">').replace('</x-dc>', '</div>').replace('<helmet>', '').replace('</helmet>', '')
    s = s.replace('</body>', '<script>window.addEventListener("load",()=>{document.fonts.ready.then(()=>{document.body.setAttribute("data-h", document.getElementById("root").getBoundingClientRect().height)})})</script></body>')
    s = sub_imgs(s)
    p = os.path.abspath(f"render/{key}.html"); open(p, "w").write(s)
    args = ["google-chrome", "--headless=new", "--no-sandbox", "--disable-gpu", f"--window-size={w},900", "--virtual-time-budget=8000", "--dump-dom", "file://" + p]
    if proxy: args.insert(3, f"--proxy-server={proxy}")
    out = subprocess.run(args, capture_output=True, text=True, timeout=90).stdout
    m = re.search(r'data-h="([\d.]+)"', out)
    res[key] = int(float(m.group(1))) + 1 if m else None
    print(key, res[key], flush=True)
json.dump(res, open("heights.json", "w"), indent=1)
