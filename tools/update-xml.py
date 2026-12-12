#!/usr/bin/env python3
"""Generate the Joomla update-server XML for the JSprocket Free package.

Usage:
    update-xml.py <package.zip> <output.xml> [--repo OWNER/NAME]

Reads <version> from the package manifest inside the ZIP, computes the
SHA-512 of the ZIP and writes an update XML whose <downloadurl> points to the
matching versioned GitHub release asset. The file is generated in CI right
after the package is built, so the hash always matches the published ZIP.

The package manifest points its update server at the stable link
    https://github.com/<repo>/releases/latest/download/pkg_jsprocket.xml
which always resolves to the XML of the newest release.
"""
import argparse
import hashlib
import pathlib
import xml.etree.ElementTree as ET
import zipfile

DEFAULT_REPO = "Ewando-Software-Solution-LLC/jsprocket"
NAME = "JSprocket"
ELEMENT = "pkg_jsprocket"
PACKAGE_MANIFEST = "pkg_jsprocket.xml"

TEMPLATE = """<?xml version="1.0" encoding="utf-8"?>
<updates>
  <update>
    <name>{name}</name>
    <description>{name} {version}</description>
    <element>{element}</element>
    <type>package</type>
    <client>site</client>
    <version>{version}</version>
    <infourl title="{name} changelog">https://jsprocket.com/index.php/changelog</infourl>
    <downloads>
      <downloadurl type="full" format="zip">https://github.com/{repo}/releases/download/v{version}/pkg_jsprocket-{version}.zip</downloadurl>
    </downloads>
    <sha512>{sha512}</sha512>
    <changelogurl>https://github.com/{repo}/releases/latest/download/changelog-pkg_jsprocket.xml</changelogurl>
    <tags>
      <tag>stable</tag>
    </tags>
    <maintainer>Ewando LLC</maintainer>
    <maintainerurl>https://jsprocket.com</maintainerurl>
    <targetplatform name="joomla" version="(5|6)\\..*"/>
    <php_minimum>8.2</php_minimum>
  </update>
</updates>
"""


def package_version(zip_path):
    """Return <version> from the package manifest inside the ZIP."""
    with zipfile.ZipFile(zip_path) as archive:
        manifest = ET.fromstring(archive.read(PACKAGE_MANIFEST))
    version = manifest.findtext("version", "").strip()
    if not version:
        raise SystemExit("No <version> found in " + PACKAGE_MANIFEST)
    return version


def sha512(path):
    digest = hashlib.sha512()
    with open(path, "rb") as handle:
        for chunk in iter(lambda: handle.read(1024 * 1024), b""):
            digest.update(chunk)
    return digest.hexdigest()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("zip", help="the built package ZIP, e.g. dist/pkg_jsprocket.zip")
    parser.add_argument("output", help="the update XML to write")
    parser.add_argument("--repo", default=DEFAULT_REPO, help="GitHub repository as OWNER/NAME")
    args = parser.parse_args()

    zip_path = pathlib.Path(args.zip)
    version = package_version(zip_path)
    digest = sha512(zip_path)

    xml = TEMPLATE.format(name=NAME, element=ELEMENT, version=version, repo=args.repo, sha512=digest)

    # Parse once so a broken template never reaches a release.
    ET.fromstring(xml)

    output = pathlib.Path(args.output)
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text(xml, encoding="utf-8")
    print(f"  {output} (version {version}, sha512 {digest[:16]}…)")


if __name__ == "__main__":
    main()
