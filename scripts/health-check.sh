#!/usr/bin/env bash
# Smoke test for a running Kikonews instance.
BASE_URL="${BASE_URL:-https://kikonews.com}"
# Optional local probing before DNS/TLS is ready: RESOLVE=kikonews.com:80:127.0.0.1
CURL_OPTS=()
[ -n "${RESOLVE:-}" ] && CURL_OPTS+=(--resolve "$RESOLVE")
FAIL=0
check(){ # path expected_code expected_substring(optional)
  local p="$1" want="$2" needle="${3:-}"
  local out code
  out="$(curl -sS -L -m 15 "${CURL_OPTS[@]}" -w '\n%{http_code}' "$BASE_URL$p" 2>/dev/null || true)"
  code="$(printf '%s' "$out" | tail -1)"
  if [ "$code" != "$want" ]; then echo "FAIL $p -> $code (want $want)"; FAIL=1; return; fi
  if [ -n "$needle" ] && ! printf '%s' "$out" | grep -qi -- "$needle"; then
    echo "FAIL $p -> $code but missing '$needle'"; FAIL=1; return
  fi
  echo "OK   $p ($code)"
}
check "/" 200 "Kikonews"
check "/templates" 200 "Templates"
check "/guides" 200 "Guides"
check "/resources" 200 "Resources"
check "/ai-tools" 200 "AI"
check "/tools" 200 "Tools"
check "/compare" 200
check "/sitemap.xml" 200 "urlset"
check "/robots.txt" 200 "Sitemap:"
check "/rss.xml" 200 "rss"
check "/about-us" 200
check "/privacy" 200
check "/contact" 200
check "/versions" 200
check "/admin/login" 200
check "/this-page-does-not-exist" 404
check "/go/not-a-real-slug" 404
[ "$FAIL" -eq 0 ] && echo "[kikonews:health] all checks passed" || { echo "[kikonews:health] FAILED"; exit 1; }
