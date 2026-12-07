# Goldschmiede Beispiel – WordPress-Demo

**Beispielprojekt – keine echte Firma.** Eleganter WordPress-Einseiter als Portfolio-Demo von Ivan Kadiysky.

**Live ansehen (WordPress Playground, läuft im Browser, nichts wird installiert):**
https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fkadiiski27-afk%2Fwordpress-demo-goldschmiede%2Fmain%2Fblueprint.json

WordPress-Verwaltung (Admin) in derselben Demo: Link wie oben, am Ende `&url=/wp-admin/` anhängen.

## Was enthalten ist
- Eigenes Block-Theme `goldschmiede-demo` (responsiv: Handy, Tablet, Desktop)
- Einseiter: Hero, Atelier („Über uns“), Leistungen, Galerie, Ablauf, Kontakt, Footer
- Kontaktformular mit Contact Form 7 (Pflichtfelder, E-Mail-Prüfung, Zustimmung; versendet und speichert nichts)
- Cookie-Hinweis mit Akzeptieren / Ablehnen / Datenschutz-Link und „Cookie-Einstellungen“ im Footer (eigene schlanke Umsetzung im Theme; Wahl nur lokal im Browser gespeichert, keine Tracking-Skripte)
- Musterseiten Impressum und Datenschutz (nur Platzhalter, keine echten Angaben)
- Sichtbarer Hinweis „Beispielprojekt – keine echte Firma“; keine Preise
- Bilder: KI-generierte Beispielbilder (keine echten Produkte, keine Rechte Dritter)

## Aufbau
- `blueprint.json` – WordPress-Playground-Blueprint (lädt Theme-Dateien von hier, installiert Contact Form 7 (feste Version), legt Seiten und Formular an)
- `theme/goldschmiede-demo/` – Theme (Vorlagen, CSS, Inhalte in `content/`, Setup in `demo/setup.php`)
- `theme/goldschmiede-demo/assets/images/*.b64` – Bilder als Base64-Text; `setup.php` wandelt sie beim Start in JPG um
- `build_blueprint.py` – erzeugt `blueprint.json` neu (z. B. mit anderer Basis-URL zum lokalen Testen)

## Grenzen von Playground
- Die Demo läuft nur im Browser und wird bei Neuladen zurückgesetzt; Änderungen bleiben nicht erhalten.
- Es werden keine E-Mails versendet. Das Formular zeigt nur eine Demo-Bestätigung.
- Der erste Start braucht einige Sekunden (WordPress und Plugins werden geladen) und Internet.
- Warum kein Cookie-Plugin: Gängige Plugins (z. B. Cookie Notice) zeigen sich nicht, wenn die Seite in einem iframe läuft, wie in Playground. Deshalb ist der Hinweis im Theme selbst gebaut.
