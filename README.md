# Goldschmiede Beispiel – WordPress-Demo

**Beispielprojekt – keine echte Firma.** Eleganter WordPress-Einseiter als Portfolio-Demo von Ivan Kadiysky.

**Live ansehen (WordPress Playground, läuft im Browser, nichts wird installiert):**
https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fkadiiski27-afk%2Fwordpress-demo-goldschmiede%2Fmain%2Fblueprint.json

WordPress-Verwaltung (Admin) in derselben Demo: Link wie oben, am Ende `&url=/wp-admin/` anhängen.

## Was enthalten ist
- Eigenes Block-Theme `goldschmiede-demo` (responsiv: Handy, Tablet, Desktop)
- Einseiter: Hero, Atelier („Über uns“), Leistungen, Galerie, Ablauf, Kontakt, Footer
- Kontaktformular mit Contact Form 7 (Pflichtfelder, E-Mail-Prüfung, Zustimmung; versendet und speichert nichts)
- Cookie-Hinweis mit Akzeptieren / Ablehnen / Datenschutz-Link (Plugin Cookie Notice)
- Musterseiten Impressum und Datenschutz (nur Platzhalter, keine echten Angaben)
- Sichtbarer Hinweis „Beispielprojekt – keine echte Firma“; keine Preise
- Bilder: KI-generierte Beispielbilder (keine echten Produkte, keine Rechte Dritter)

## Aufbau
- `blueprint.json` – WordPress-Playground-Blueprint (lädt Theme-Dateien von hier, installiert die beiden Plugins von wordpress.org, legt Seiten, Formular und Cookie-Hinweis an)
- `theme/goldschmiede-demo/` – Theme (Vorlagen, CSS, Inhalte in `content/`, Setup in `demo/setup.php`)
- `theme/goldschmiede-demo/assets/images/*.b64` – Bilder als Base64-Text; `setup.php` wandelt sie beim Start in JPG um
- `build_blueprint.py` – erzeugt `blueprint.json` neu (z. B. mit anderer Basis-URL zum lokalen Testen)

## Grenzen von Playground
- Die Demo läuft nur im Browser und wird bei Neuladen zurückgesetzt; Änderungen bleiben nicht erhalten.
- Es werden keine E-Mails versendet. Das Formular zeigt nur eine Demo-Bestätigung.
- Der erste Start braucht einige Sekunden (WordPress und Plugins werden geladen) und Internet.
- Der Cookie-Hinweis erscheint nicht für erkannte Bots/Crawler (Funktion des Plugins).
