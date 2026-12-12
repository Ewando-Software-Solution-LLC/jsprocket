#!/usr/bin/env python3
"""Turn a Markdown changelog into a Joomla changelog XML.

Usage:
    changelog-xml.py <CHANGELOG.md> <output.xml> <element>

The Markdown uses one "## <version> — <date>" heading per release and
"### Added / Changed / Fixed / Security / Removed / Notes" sub-headings with
"- " list items. Joomla shows the entry whose version matches the update in
System → Update → Extensions ("Changelog" button).
"""
import re
import sys
from xml.sax.saxutils import escape

SECTIONS = {
    "security": "security",
    "fixed": "fix",
    "fix": "fix",
    "added": "addition",
    "changed": "change",
    "removed": "remove",
    "language": "language",
}


def inline(text):
    """Markdown emphasis/code/links → plain text."""
    text = re.sub(r"\[([^\]]+)\]\([^)]+\)", r"\1", text)
    text = re.sub(r"[*_`]+", "", text)
    return text.strip()


def parse(markdown):
    releases, release, section = [], None, None
    for line in markdown.splitlines():
        heading = re.match(r"^##\s+v?(\d+\.\d+\.\d+)", line)
        if heading:
            release = {"version": heading.group(1), "sections": []}
            releases.append(release)
            section = None
            continue
        sub = re.match(r"^###\s+(.+)", line)
        if sub and release is not None:
            section = (SECTIONS.get(sub.group(1).strip().lower(), "note"), [])
            release["sections"].append(section)
            continue
        item = re.match(r"^\s*[-*]\s+(.+)", line)
        if item and section is not None:
            section[1].append(inline(item.group(1)))
        elif line.strip() and section is not None and section[1] and line.startswith("  "):
            section[1][-1] += " " + inline(line)
    return releases


def main():
    if len(sys.argv) != 4:
        raise SystemExit(__doc__)
    source, output, element = sys.argv[1:]
    releases = parse(open(source, encoding="utf-8").read())
    if not releases:
        raise SystemExit("No releases found in " + source)
    out = ['<?xml version="1.0" encoding="utf-8"?>', "<changelogs>"]
    for release in releases:
        out += ["  <changelog>", f"    <element>{element}</element>", "    <type>package</type>",
                f"    <version>{release['version']}</version>"]
        for tag, items in release["sections"]:
            if items:
                out.append(f"    <{tag}>")
                out += [f"      <item>{escape(item)}</item>" for item in items]
                out.append(f"    </{tag}>")
        out.append("  </changelog>")
    out.append("</changelogs>")
    open(output, "w", encoding="utf-8").write("\n".join(out) + "\n")


if __name__ == "__main__":
    main()
