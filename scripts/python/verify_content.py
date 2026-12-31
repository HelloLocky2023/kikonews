#!/usr/bin/env python3
"""Kikonews content integrity checker (stdlib only).

Usage: python3 scripts/python/verify_content.py [project_root]

Checks:
  - seed-data.json is valid JSON and all cross-references resolve
  - every article markdown exists, is English prose, has H2s and an Action Checklist
  - every original download file referenced by the seeder exists with a matching size
  - every preview/cover path resolves under public/
  - no accidental credentials are committed
"""
import json
import os
import re
import sys

ROOT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else
                       os.path.join(os.path.dirname(__file__), "..", ".."))
DATA = os.path.join(ROOT, "database", "content", "seed-data.json")
ART = os.path.join(ROOT, "database", "content", "articles")
DL = os.path.join(ROOT, "resources", "downloads")
PUB = os.path.join(ROOT, "public")

errors, warnings, stats = [], [], {}


def check(cond, msg):
    if not cond:
        errors.append(msg)


d = json.load(open(DATA, encoding="utf-8"))
cats = {c["slug"]: c for c in d["categories"]}
tags = {t[1] for t in d["tags"]}
toolcats = {t[1] for t in d["tool_categories"]}
tool_slugs = {t["slug"] for t in d["tools"]}

check(len([c for c in d["categories"] if c["parent"] is None]) == 7,
      "expected 7 top-level pillars")
for c in d["categories"]:
    if c["parent"]:
        check(c["parent"] in cats, f"category {c['slug']} has unknown parent {c['parent']}")

# Valid public resource URLs depend on the pillar of the resource's category.
def pillar_of_cat(slug):
    c = cats.get(slug)
    return (c["parent"] or c["slug"]) if c else "?"


VALID_RESOURCE_URLS = {
    f"https://kikonews.com/{'templates' if pillar_of_cat(r['category']) == 'creator-templates' else 'resources'}/{r['slug']}"
    for r in d["resources"]
}

# articles
article_slugs = {a["slug"] for a in d["articles"]}
check(len(article_slugs) >= 21, "fewer than 21 articles")
pillar_of = {c["slug"]: (c["parent"] or c["slug"]) for c in d["categories"]}
per_pillar = {}
words = 0
for a in d["articles"]:
    check(a["category"] in cats, f"article {a['slug']}: unknown category")
    per_pillar[pillar_of.get(a["category"], "?")] = per_pillar.get(pillar_of.get(a["category"], "?"), 0) + 1
    p = os.path.join(ART, a["slug"] + ".md")
    check(os.path.isfile(p), f"article markdown missing: {a['slug']}")
    if os.path.isfile(p):
        s = open(p, encoding="utf-8").read()
        n = len(s.split())
        words += n
        check(n >= 1000, f"article {a['slug']} too short ({n} words)")
        check(len(re.findall(r"^## ", s, re.M)) >= 5, f"article {a['slug']} lacks H2 structure")
        check("## Action Checklist" in s, f"article {a['slug']} lacks Action Checklist")
        check("## FAQ" in s, f"article {a['slug']} lacks FAQ")
        for link in re.findall(r"https://kikonews\.com/(?:resources|templates)/[a-z0-9-]+", s):
            check(link in VALID_RESOURCE_URLS,
                  f"article {a['slug']} links to a non-existent resource: {link}")
for p, n in per_pillar.items():
    check(n >= 3, f"pillar {p} has only {n} articles (<3)")
stats["articles"] = len(article_slugs)
stats["article_words"] = words
stats["per_pillar"] = per_pillar

# resources
orig, ext = 0, 0
for r in d["resources"]:
    check(r["category"] in cats, f"resource {r['slug']}: unknown category")
    cover = r["cover"]
    check(os.path.isfile(os.path.join(PUB, cover.lstrip("/"))), f"missing cover {cover}")
    if r["resource_type"] == "original_download":
        orig += 1
        check(len(r["files"]) >= 1, f"original {r['slug']} has no files")
        for f in r["files"]:
            p = os.path.join(DL, f["file_path"])
            check(os.path.isfile(p), f"missing download file {f['file_path']}")
            if os.path.isfile(p):
                check(os.path.getsize(p) == f["file_size"],
                      f"size mismatch for {f['file_path']}")
            check(".." not in f["file_path"] and not f["file_path"].startswith("/"),
                  f"unsafe file_path {f['file_path']}")
        for im in r["images"]:
            check(os.path.isfile(os.path.join(PUB, im["image_path"].lstrip("/"))),
                  f"missing preview {im['image_path']}")
    else:
        ext += 1
        check(r["external_url"].startswith("https://"), f"external {r['slug']} has no https url")
check(orig >= 30, f"only {orig} original resources (<30)")
check(orig + ext >= 30, "fewer than 30 total resources")
stats["resources"] = orig + ext
stats["original_downloads"] = orig
stats["external_resources"] = ext

# tools / comparisons
for t in d["tools"]:
    check(t["tool_category"] in toolcats, f"tool {t['slug']}: unknown tool category")
    check(t["category"] in cats, f"tool {t['slug']}: unknown pillar")
    check(t["official_url"].startswith("https://"), f"tool {t['slug']}: missing official url")
    check(t["affiliate_status"] == "none" and not t["affiliate_url"],
          f"tool {t['slug']}: unexpected affiliate link seeded")
for c in d["comparisons"]:
    for s in c["tool_slugs"]:
        check(s in tool_slugs, f"comparison {c['slug']}: unknown tool {s}")
stats["tools"] = len(d["tools"])
stats["comparisons"] = len(d["comparisons"])
stats["categories"] = len(cats)
stats["keywords"] = len(d["keywords"])

# secrets scan on tracked text files (excluding .env which is gitignored)
secret_pat = re.compile(r"(AKIA[0-9A-Z]{16}|sk-[A-Za-z0-9]{32,}|CHANGE_ME_[A-Z_]+|BEGIN (RSA |OPENSSH )?PRIVATE KEY)")
hits = []
for base in ("app", "config", "routes", "database", "resources", "scripts", "public"):
    for root, dirs, files in os.walk(os.path.join(ROOT, base)):
        dirs[:] = [x for x in dirs if x not in ("vendor", "node_modules")]
        for fn in files:
            if not fn.endswith((".php", ".json", ".js", ".css", ".sh", ".conf", ".md", ".py", ".blade.php", ".txt")):
                continue
            p = os.path.join(root, fn)
            try:
                s = open(p, encoding="utf-8").read()
            except (UnicodeDecodeError, OSError):
                continue
            for m in secret_pat.finditer(s):
                hits.append(os.path.relpath(p, ROOT) + ": " + m.group(0)[:40])
for h in hits:
    if "CHANGE_ME_DATABASE_PASSWORD" in h or "CHANGE_ME_AI_API_KEY" in h:
        warnings.append("placeholder in " + h)
    else:
        errors.append("possible secret " + h)

print("=" * 62)
print("KIKONEWS CONTENT VERIFICATION")
print("=" * 62)
for k, v in stats.items():
    print(f"  {k:24s} {v}")
print(f"  {'errors':24s} {len(errors)}")
print(f"  {'warnings':24s} {len(warnings)}")
for e in errors[:40]:
    print("  ERROR:", e)
for w in warnings[:10]:
    print("  WARN :", w)
print("=" * 62)
print("RESULT:", "PASS" if not errors else "FAIL")
sys.exit(1 if errors else 0)
