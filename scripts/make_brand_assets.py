#!/usr/bin/env python3
"""Membuat PNG brand (favicon, apple-touch, OG image) dari desain logo kitasku. Butuh Pillow."""
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "wp-content" / "themes" / "kitasku" / "assets" / "img"
OUT.mkdir(parents=True, exist_ok=True)
FONTS = Path("C:/Windows/Fonts")


def font(names, size):
    for n in names:
        try:
            return ImageFont.truetype(str(FONTS / n), size)
        except OSError:
            continue
    return ImageFont.load_default()


def gradient(w, h, c1, c2, c3):
    img = Image.new("RGB", (w, h))
    px = img.load()
    for y in range(h):
        for x in range(w):
            t = (x / w * 0.45 + y / h * 0.55)
            if t < .55:
                k = t / .55; a, b = c1, c2
            else:
                k = (t - .55) / .45; a, b = c2, c3
            px[x, y] = tuple(int(a[i] + (b[i] - a[i]) * k) for i in range(3))
    return img


def mark(size):
    s = size * 4
    g = gradient(s, s, (0, 196, 204), (91, 91, 232), (125, 42, 232))
    mask = Image.new("L", (s, s), 0)
    ImageDraw.Draw(mask).ellipse((0, 0, s - 1, s - 1), fill=255)
    base = Image.new("RGBA", (s, s), (0, 0, 0, 0))
    base.paste(g, (0, 0), mask)
    d = ImageDraw.Draw(base)
    u = s / 64
    w = int(7 * u)

    def line(p, q):
        d.line([(p[0] * u, p[1] * u), (q[0] * u, q[1] * u)], fill="white", width=w)
        for pt in (p, q):
            d.ellipse((pt[0] * u - w / 2, pt[1] * u - w / 2, pt[0] * u + w / 2, pt[1] * u + w / 2), fill="white")

    line((23, 16.5), (23, 47.5)); line((25.5, 33), (40.5, 18.5)); line((30, 31.5), (42, 47.5))
    r = 3.6 * u
    d.ellipse((46.5 * u - r, 15.5 * u - r, 46.5 * u + r, 15.5 * u + r), fill=(255, 209, 102))
    return base.resize((size, size), Image.LANCZOS)


for name, size in (("favicon-32.png", 32), ("favicon-192.png", 192), ("favicon-512.png", 512), ("apple-touch-icon.png", 180)):
    mark(size).save(OUT / name)

# OG image 1200x630
W, H = 1200, 630
bg = gradient(W, H, (11, 27, 58), (38, 30, 120), (90, 30, 190))
bg = bg.convert("RGBA")
ov = Image.new("RGBA", (W, H), (0, 0, 0, 0))
od = ImageDraw.Draw(ov)
od.ellipse((780, -160, 1380, 440), fill=(0, 196, 204, 70))
od.ellipse((-160, 380, 380, 900), fill=(255, 209, 102, 38))
bg = Image.alpha_composite(bg, ov)
bg.alpha_composite(mark(120), (80, 80))
d = ImageDraw.Draw(bg)
d.text((225, 100), "kitasku", font=font(["segoeuib.ttf", "arialbd.ttf"], 70), fill="white")
d.text((225 + 255, 112), ".com", font=font(["segoeui.ttf", "arial.ttf"], 56), fill=(255, 209, 102))
hf = font(["georgiab.ttf", "arialbd.ttf"], 66)
d.text((80, 270), "Visa, KITAS & KITAP Indonesia", font=hf, fill="white")
d.text((80, 352), "Diurus resmi, transparan, tanpa ribet.", font=font(["georgia.ttf", "arial.ttf"], 44), fill=(200, 210, 255))
d.rounded_rectangle((80, 470, 560, 540), radius=35, fill=(255, 209, 102))
d.text((120, 485), "Konsultasi gratis", font=font(["segoeuib.ttf", "arialbd.ttf"], 36), fill=(11, 27, 58))
bg.convert("RGB").save(OUT / "og-default.png", optimize=True)
print("OK ->", OUT)
