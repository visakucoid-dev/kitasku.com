#!/usr/bin/env python3
"""
Membangun paket ZIP siap-unggah ke WordPress (path ZIP memakai '/', folder tingkat atas = slug).

  dist/kitasku-core.zip
  dist/kitasku-seo-engine.zip
  dist/kitasku-visa-updates.zip
  dist/kitasku.zip                (tema)
  dist/kitasku-bundle.zip         (keempatnya sekaligus)

Opsional:  --version 1.2.3  → menulis versi ke header plugin/tema sebelum dipaketkan (dipakai CI saat rilis).
"""
import argparse
import re
import sys
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DIST = ROOT / "dist"
PACKAGES = {
    "kitasku-core": ROOT / "wp-content" / "plugins" / "kitasku-core",
    "kitasku-seo-engine": ROOT / "wp-content" / "plugins" / "kitasku-seo-engine",
    "kitasku-visa-updates": ROOT / "wp-content" / "plugins" / "kitasku-visa-updates",
    "kitasku": ROOT / "wp-content" / "themes" / "kitasku",
}
EXCLUDE = {".DS_Store", "Thumbs.db"}


def stamp_version(version: str):
    """Tulis versi ke file utama setiap paket."""
    mains = {
        "kitasku-core": ("kitasku-core.php", [(r"(\* Version:\s*)[\d.]+", r"\g<1>" + version), (r"(define\( 'KITASKU_CORE_VERSION', ')[\d.]+(' \))", r"\g<1>" + version + r"\g<2>")]),
        "kitasku-seo-engine": ("kitasku-seo-engine.php", [(r"(\* Version:\s*)[\d.]+", r"\g<1>" + version), (r"(define\( 'KSEO_VERSION', ')[\d.]+(' \))", r"\g<1>" + version + r"\g<2>")]),
        "kitasku-visa-updates": ("kitasku-visa-updates.php", [(r"(\* Version:\s*)[\d.]+", r"\g<1>" + version), (r"(define\( 'KVU_VERSION', ')[\d.]+(' \))", r"\g<1>" + version + r"\g<2>")]),
        "kitasku": ("style.css", [(r"(Version:\s*)[\d.]+", r"\g<1>" + version)]),
    }
    for slug, (fname, subs) in mains.items():
        p = PACKAGES[slug] / fname
        text = p.read_text(encoding="utf-8")
        for pat, rep in subs:
            text = re.sub(pat, rep, text, count=1)
        p.write_text(text, encoding="utf-8")
    fn = PACKAGES["kitasku"] / "functions.php"
    t = fn.read_text(encoding="utf-8")
    fn.write_text(re.sub(r"(define\( 'KITASKU_THEME_VERSION', ')[\d.]+(' \))", r"\g<1>" + version + r"\g<2>", t, count=1), encoding="utf-8")


def build_one(slug: str, src: Path) -> Path:
    out = DIST / f"{slug}.zip"
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as z:
        for f in sorted(src.rglob("*")):
            if f.is_dir() or f.name in EXCLUDE:
                continue
            arc = f"{slug}/{f.relative_to(src).as_posix()}"
            z.write(f, arc)
    return out


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--version")
    args = ap.parse_args()
    if args.version:
        if not re.fullmatch(r"\d+\.\d+\.\d+", args.version):
            sys.exit("Format versi harus X.Y.Z")
        stamp_version(args.version)
    DIST.mkdir(exist_ok=True)
    outs = [build_one(s, p) for s, p in PACKAGES.items()]
    bundle = DIST / "kitasku-bundle.zip"
    with zipfile.ZipFile(bundle, "w", zipfile.ZIP_DEFLATED) as z:
        for o in outs:
            z.write(o, o.name)
        z.write(ROOT / "docs" / "DEPLOY-RUMAHWEB.md", "BACA-DULU-DEPLOY-RUMAHWEB.md") if (ROOT / "docs" / "DEPLOY-RUMAHWEB.md").exists() else None
    for o in outs + [bundle]:
        print(f"{o.name:28s} {o.stat().st_size/1024:8.0f} KB")


if __name__ == "__main__":
    main()
