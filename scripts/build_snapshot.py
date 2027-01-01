#!/usr/bin/env python3
"""
Membangun snapshot data resmi visa dari https://www.imigrasi.go.id/wna/daftar-visa-indonesia

Output : wp-content/plugins/kitasku-core/data/official-snapshot.json

Sopan terhadap server resmi: User-Agent jelas, jeda antar-request, robots.txt mengizinkan (Allow: /).
Plugin WordPress `kitasku-visa-updates` melakukan hal yang sama (dengan jeda) secara otomatis di server hosting,
skrip ini hanya untuk membuat data awal (seed) agar situs langsung lengkap saat pertama diaktifkan.

Pemakaian:  python scripts/build_snapshot.py [--delay 1.0]
"""
import argparse
import html
import json
import re
import ssl
import sys
import time
import urllib.request
from datetime import datetime, timezone
from pathlib import Path

BASE = "https://www.imigrasi.go.id"
LIST_URL = BASE + "/wna/daftar-visa-indonesia"
UA = "Mozilla/5.0 (compatible; KitaskuBot/1.0; +https://kitasku.com)"
ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "wp-content" / "plugins" / "kitasku-core" / "data" / "official-snapshot.json"

# Judul section resmi -> kunci field yang disimpan
FIELD_MAP = {
    "dengan visa ini, anda dapat": "boleh",
    "dengan izin ini, anda dapat": "boleh",
    "jenis visa": "jenis",
    "masa tinggal": "masa_tinggal",
    "biaya (pnbp)": "biaya",
    "penjamin (sponsor)": "penjamin",
    "pengajuan visa": "pengajuan",
    "persyaratan khusus": "syarat_khusus",
    "ketentuan lain": "ketentuan",
    "proses pengajuan dan pemberian visa": "proses",
    "dasar hukum": "dasar_hukum",
}


# www.imigrasi.go.id tidak mengirim sertifikat perantaranya (DigiCert). Kita tambahkan sertifikat
# publik itu sebagai bahan rantai; verifikasi TLS tetap penuh (TIDAK dimatikan).
CERT = ROOT / "wp-content" / "plugins" / "kitasku-visa-updates" / "certs" / "digicert-g5-tls-rsa4096-sha384-2021-ca1.pem"


def _ssl_context() -> ssl.SSLContext:
    ctx = ssl.create_default_context()
    if CERT.exists():
        ctx.load_verify_locations(cafile=str(CERT))
    return ctx


def fetch(url: str) -> str:
    req = urllib.request.Request(url, headers={"User-Agent": UA, "Accept-Language": "id"})
    with urllib.request.urlopen(req, timeout=30, context=_ssl_context()) as r:
        return r.read().decode("utf-8", "replace")


def clean_block(raw: str) -> str:
    raw = re.sub(r"(?i)</(p|li|div|h\d)>", "\n", raw)
    raw = re.sub(r"(?i)<br\s*/?>", "\n", raw)
    raw = re.sub(r"<[^>]+>", "", raw)
    raw = html.unescape(raw).replace("\xa0", " ")
    lines = [re.sub(r"\s+", " ", ln).strip() for ln in raw.split("\n")]
    return "\n".join(ln for ln in lines if ln)


def parse_list(page: str):
    """Return ordered list of (category_title, [(code, name)])"""
    out = []
    for m in re.finditer(
        r'<section id="[^"]+" class="mb-5">\s*<h2>(.*?)</h2>\s*<div class="content-block">(.*?)</div>\s*</section>',
        page,
        re.S,
    ):
        title = html.unescape(m.group(1)).strip()
        items = re.findall(
            r'href="/wna/daftar-visa-indonesia/([A-Z0-9]+)">\s*<span>([A-Z0-9]+)</span>\s*<span>(.*?)</span>',
            m.group(2),
            re.S,
        )
        if items:
            out.append((title, [(c, html.unescape(n).strip()) for c, _, n in items]))
    return out


def parse_detail(page: str) -> dict:
    data = {}
    for m in re.finditer(
        r'<section id="[^"]+" class="mb-5">\s*<h2>(.*?)</h2>\s*<div class="content-block">(.*?)</div>\s*</section>',
        page,
        re.S,
    ):
        title = html.unescape(re.sub(r"<[^>]+>", "", m.group(1))).strip().lower()
        key = FIELD_MAP.get(title)
        if key:
            data[key] = clean_block(m.group(2))
    return data


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--delay", type=float, default=1.0)
    args = ap.parse_args()

    listing = parse_list(fetch(LIST_URL))
    if not listing:
        sys.exit("Gagal mem-parsing daftar visa resmi (struktur HTML berubah?)")

    snapshot = {
        "generated_at": datetime.now(timezone.utc).isoformat(timespec="seconds"),
        "source": LIST_URL,
        "categories": [],
        "visas": {},
    }
    total = sum(len(i) for _, i in listing)
    n = 0
    for cat_title, items in listing:
        snapshot["categories"].append({"title": cat_title, "codes": [c for c, _ in items]})
        for code, name in items:
            n += 1
            url = f"{BASE}/wna/daftar-visa-indonesia/{code}"
            try:
                detail = parse_detail(fetch(url))
            except Exception as exc:  # noqa: BLE001
                print(f"[{n}/{total}] {code}: GAGAL {exc}")
                detail = {}
            snapshot["visas"][code] = {
                "code": code,
                "name": name,
                "category": cat_title,
                "url": url,
                **detail,
            }
            print(f"[{n}/{total}] {code} {name} -> {len(detail)} bagian")
            time.sleep(args.delay)

    OUT.parent.mkdir(parents=True, exist_ok=True)
    OUT.write_text(json.dumps(snapshot, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"\nTersimpan: {OUT}  ({len(snapshot['visas'])} kode)")


if __name__ == "__main__":
    main()
