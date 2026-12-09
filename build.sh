#!/usr/bin/env bash
# JSprocket – builds the extension ZIPs and the packages.
#
#   ./build.sh            → JSprocket (free):  dist/pkg_jsprocket.zip
#   ./build.sh <name> …   → individual extensions in dist/backup/, with version numbers
# Previous packages and versioned copies are kept in dist/backup/. Requires bash, zip and Python 3.
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
SRC="$ROOT/src"
DIST="$ROOT/dist"
FREE=(com_jsprocket mod_jsprocket plg_content_jsprocket)
# Pro downloads use Membership Pro; import a built Pro ZIP with <Jsprocket-Seite>/tools/pro-release.php.
# Free release metadata is public; Pro ZIPs are protected by Membership Pro.
UPDATES_FREE="https://github.com/Ewando-Software-Solution-LLC/jsprocket/releases/latest/download/pkg_jsprocket.xml"

mkdir -p "$DIST"
BUILD_TEMP=""
trap 'if [[ -n "$BUILD_TEMP" && "$BUILD_TEMP" == "$DIST"/.build-* ]]; then rm -rf "$BUILD_TEMP"; fi' EXIT

# Never overwrite a historical archive with different bytes, even after rebuilding the same version.
archive_zip() {
  python3 - "$1" "$2" "$DIST/backup" <<'PY'
import hashlib
import pathlib
import re
import shutil
import sys
import xml.etree.ElementTree as ET
import zipfile
source, name, directory = pathlib.Path(sys.argv[1]), sys.argv[2], pathlib.Path(sys.argv[3])
with zipfile.ZipFile(source) as archive:
    manifests = []
    for path in archive.namelist():
        if '/' in path or not path.endswith('.xml'):
            continue
        root = ET.fromstring(archive.read(path))
        if root.tag == 'extension':
            manifests.append(root)
    if len(manifests) != 1:
        raise SystemExit('Cannot identify the version of ' + source.name)
    version = manifests[0].findtext('version', '')
if not re.fullmatch(r'[0-9][A-Za-z0-9.+_-]*', version):
    raise SystemExit('Invalid package version in ' + source.name)
directory.mkdir(parents=True, exist_ok=True)
target = directory / (name + '-' + version + '.zip')
data = source.read_bytes()
if target.exists() and target.read_bytes() != data:
    target = directory / (name + '-' + version + '-build-' + hashlib.sha256(data).hexdigest()[:16] + '.zip')
if not target.exists():
    shutil.copy2(source, target)
elif target.read_bytes() != data:
    raise SystemExit('Archive collision; refusing to replace ' + str(target))
print(target)
PY
}

build_one() {
  local name="$1"
  local destination="$2"
  if [[ ! -d "$SRC/$name" ]]; then
    echo "  – $name missing, skipped"
    return 1
  fi
  (cd "$SRC/$name" && zip -qr -X "$destination/$name.zip" . -x '*.DS_Store' -x '*~')
}

# build_package <package folder> <extension> …
build_package() {
  local pkg="$1"; shift
  local name
  local version tmp archived
  version="$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$SRC/$pkg/$pkg.xml" | head -1)"
  tmp="$(mktemp -d "$DIST/.build-XXXXXX")"
  BUILD_TEMP="$tmp"
  mkdir -p "$tmp/package/packages"
  cp -r "$SRC/$pkg/." "$tmp/package/"
  for name in "$@"; do
    build_one "$name" "$tmp/package/packages" || { rm -rf "$tmp"; echo "Package $pkg not built."; return 1; }
  done
  (cd "$tmp/package" && zip -qr -X "$tmp/$pkg.zip" .)
  if [[ -f "$DIST/$pkg.zip" ]]; then archive_zip "$DIST/$pkg.zip" "$pkg" >/dev/null; fi
  archived="$(archive_zip "$tmp/$pkg.zip" "$pkg")"
  mv "$tmp/$pkg.zip" "$DIST/$pkg.zip"
  rm -rf "$tmp"
  BUILD_TEMP=""
  echo "  ✔ dist/$pkg.zip (version $version)"
  echo "    Archive: ${archived#"$ROOT/"}"
  local updates="$UPDATES_FREE"
  echo "    Update server: $updates"
}

case "${1:-free}" in
  free) build_package pkg_jsprocket "${FREE[@]}" ;;
  *)    tmp="$(mktemp -d "$DIST/.build-XXXXXX")"
        BUILD_TEMP="$tmp"
        for name in "$@"; do
          build_one "$name" "$tmp" || { rm -rf "$tmp"; exit 1; }
          archive_zip "$tmp/$name.zip" "$name"
        done
        rm -rf "$tmp"
        BUILD_TEMP="" ;;
esac
