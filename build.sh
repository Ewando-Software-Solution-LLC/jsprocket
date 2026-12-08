#!/usr/bin/env bash
# JSprocket – builds the extension ZIPs and the packages.
#
#   ./build.sh            → JSprocket (free):  dist/pkg_jsprocket-<version>.zip      (component, module, content plugin)
#   ./build.sh <name> …   → only these extensions, e.g. ./build.sh com_jsprocket mod_jsprocket
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
SRC="$ROOT/src"
DIST="$ROOT/dist"
FREE=(com_jsprocket mod_jsprocket plg_content_jsprocket)
# Pro downloads use Membership Pro; import a built Pro ZIP with <Jsprocket-Seite>/tools/pro-release.php.
# Free release metadata is public; Pro ZIPs are protected by Membership Pro.
UPDATES_FREE="https://jsprocket.com/updates/pkg_jsprocket.xml"

mkdir -p "$DIST"

build_one() {
  local name="$1"
  if [[ ! -d "$SRC/$name" ]]; then
    echo "  – $name missing, skipped"
    return 1
  fi
  rm -f "$DIST/$name.zip"
  (cd "$SRC/$name" && zip -qr -X "$DIST/$name.zip" . -x '*.DS_Store' -x '*~')
  echo "  ✔ dist/$name.zip"
}

# build_package <package folder> <extension> …
build_package() {
  local pkg="$1"; shift
  local name
  for name in "$@"; do build_one "$name" || { echo "Package $pkg not built."; return 1; }; done

  local version tmp
  version="$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$SRC/$pkg/$pkg.xml" | head -1)"
  tmp="$(mktemp -d)"
  cp -r "$SRC/$pkg/." "$tmp/"
  mkdir -p "$tmp/packages"
  for name in "$@"; do cp "$DIST/$name.zip" "$tmp/packages/"; done
  rm -f "$DIST/$pkg-$version.zip"
  (cd "$tmp" && zip -qr -X "$DIST/$pkg-$version.zip" .)
  rm -rf "$tmp"
  echo "  ✔ dist/$pkg-$version.zip"
  if [[ "$pkg" == "pkg_jsprocket" ]]; then
    # Upload this stable filename with every public release; keep the versioned archive too.
    cp "$DIST/$pkg-$version.zip" "$DIST/$pkg.zip"
    echo "  ✔ dist/$pkg.zip (stable public download filename)"
  fi
  local updates="$UPDATES_FREE"
  echo "    Update server: $updates"
}

case "${1:-free}" in
  free) build_package pkg_jsprocket "${FREE[@]}" ;;
  *)    for name in "$@"; do build_one "$name"; done ;;
esac
