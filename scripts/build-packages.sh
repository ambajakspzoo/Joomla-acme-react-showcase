#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
EXT="$ROOT/extensions"
OUT="$ROOT/packages"
TMP="$ROOT/.build"
rm -rf "$OUT" "$TMP"
mkdir -p "$OUT" "$TMP"

build_component() {
  local name="$1"
  local stage="$TMP/$name"
  rm -rf "$stage"
  cp -R "$EXT/$name/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${name}.zip" .)
}

build_module() {
  local name="$1"
  local stage="$TMP/$name"
  rm -rf "$stage"
  cp -R "$EXT/$name/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${name}.zip" .)
}

build_plugin() {
  local src_dir="$1"
  local element="$2"
  local stage="$TMP/$element"
  local src="$EXT/$src_dir"
  rm -rf "$stage"
  mkdir -p "$stage"
  cp -R "$src/services" "$src/src" "$src/language" "$stage/"
  cp "$src/$src_dir.xml" "$stage/$element.xml"
  (cd "$stage" && zip -qr "$OUT/$src_dir.zip" .)
}

for c in com_hero com_services com_testimonials com_pricing com_blog com_locations; do build_component "$c"; done
for m in mod_hero mod_cta mod_features mod_newsletter mod_partners mod_hours; do build_module "$m"; done
build_plugin plg_system_acmeboot acmeboot
build_plugin plg_content_acmecta acmecta
build_plugin plg_system_acmeseo acmeseo
build_plugin plg_content_acmeaside acmeaside
build_plugin plg_system_acmecors acmecors
build_plugin plg_content_acmegallery acmegallery
echo "Built packages in $OUT:"
ls -1 "$OUT"
