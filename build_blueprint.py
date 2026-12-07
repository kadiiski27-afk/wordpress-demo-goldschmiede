#!/usr/bin/env python3
"""Erzeugt blueprint.json aus den Dateien in theme/goldschmiede-demo.
Aufruf: build_blueprint.py [BASE_URL] [OUT]   (BASE_URL = Ordner mit den Dateien, z. B. raw.githubusercontent.com/...)"""
import json, os, sys
base = (sys.argv[1] if len(sys.argv) > 1 else "https://raw.githubusercontent.com/kadiiski27-afk/wordpress-demo-goldschmiede/main").rstrip("/")
out = sys.argv[2] if len(sys.argv) > 2 else "blueprint.json"
root = os.path.dirname(os.path.abspath(__file__))
THEME = "theme/goldschmiede-demo"
dest = "/wordpress/wp-content/themes/goldschmiede-demo"
steps, dirs = [], set()
files = []
for r, _, fs in os.walk(os.path.join(root, THEME)):
    for f in fs:
        files.append(os.path.relpath(os.path.join(r, f), root).replace(os.sep, "/"))
files.sort()
for p in files:
    rel = p[len(THEME) + 1:]
    d = os.path.dirname(rel)
    while d:
        dirs.add(d); d = os.path.dirname(d)
steps.append({"step": "mkdir", "path": dest})
for d in sorted(dirs):
    steps.append({"step": "mkdir", "path": f"{dest}/{d}"})
for p in files:
    rel = p[len(THEME) + 1:]
    steps.append({"step": "writeFile", "path": f"{dest}/{rel}", "data": {"resource": "url", "url": f"{base}/{p}"}})
steps += [
    {"step": "installPlugin", "pluginData": {"resource": "url", "url": "https://downloads.wordpress.org/plugin/cookie-notice.3.1.22.zip"}, "options": {"activate": True}},
    {"step": "installPlugin", "pluginData": {"resource": "url", "url": "https://downloads.wordpress.org/plugin/contact-form-7.6.2.6.zip"}, "options": {"activate": True}},
    {"step": "activateTheme", "themeFolderName": "goldschmiede-demo"},
    {"step": "runPHP", "code": "<?php require '/wordpress/wp-content/themes/goldschmiede-demo/demo/setup.php';"},
]
bp = {
    "$schema": "https://playground.wordpress.net/blueprint-schema.json",
    "meta": {
        "title": "Goldschmiede Beispiel – WordPress-Demo (Beispielprojekt, keine echte Firma)",
        "description": "Eleganter WordPress-Einseiter mit Cookie-Banner, Kontaktformular und Musterseiten. Portfolio-Demo von Ivan Kadiysky.",
        "author": "Ivan Kadiysky",
        "categories": ["demo", "portfolio"],
    },
    "landingPage": "/",
    "preferredVersions": {"php": "8.3", "wp": "latest"},
    "features": {"networking": True},
    "login": True,
    "steps": steps,
}
with open(out, "w", encoding="utf-8") as fh:
    json.dump(bp, fh, indent=2, ensure_ascii=False); fh.write("\n")
print("ok", out, len(steps), "steps,", len(files), "files")
