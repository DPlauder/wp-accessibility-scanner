# WP Accessibility Scanner

Ein WordPress-Plugin zur automatischen Überprüfung deiner Website auf Barrierefreiheitsprobleme gemäß WCAG 2.2.

## Features

- **Automatischer Scan** der Startseite auf typische Barrierefreiheitsprobleme
- **REST-API**-Integration für Scans und Ergebnisse
- **Admin-Oberfläche** mit Scan-Button und Ergebnisanzeige
- **Frontend-Scanner** (JavaScript) für:
  - Fehlende `alt`-Attribute bei Bildern
  - Niedrige Farbkontraste
  - (Platzhalter für weitere Prüfungen: ARIA, Überschriftenstruktur, Tastaturfallen)

## Installation

1. Repository herunterladen oder klonen
2. In das WordPress-Plugin-Verzeichnis (`wp-content/plugins/`) kopieren
3. Im WordPress-Backend aktivieren

## Nutzung

1. Im WordPress-Admin-Menü auf **Accessibility Scanner** gehen
2. Auf **Scan starten** klicken
3. Die Ergebnisse werden direkt angezeigt

## Technische Details

- **Backend (PHP):**
  - Registriert REST-API-Route `/wpa-scanner/v1/scan` (POST)
  - Holt HTML der Startseite und gibt Platzhalter-Ergebnisse zurück
  - (Erweiterbar für serverseitige Analysen)
- **Frontend (JS):**
  - `admin-app.js`: Steuert Scan-Button und Ergebnisanzeige im Admin
  - `scanner.js`: Prüft im DOM auf fehlende `alt`-Attribute und niedrigen Kontrast

### Beispiel: Fehlende Alt-Texte finden

```js
export function scanForMissingAlt() {
  const images = [...document.querySelectorAll("img")];
  return images
    .filter(
      (img) => !img.hasAttribute("alt") || img.getAttribute("alt").trim() === ""
    )
    .map((img) => ({
      src: img.src,
      selector: img.outerHTML.substring(0, 80),
    }));
}
```

### Beispiel: Farbkontrast prüfen

```js
export function scanContrast() {
  const nodes = [...document.querySelectorAll("*")];
  const low = [];
  // ...
  return low;
}
```

## Erweiterungsideen

- Weitere WCAG-Prüfungen (z.B. ARIA, Überschriftenstruktur, Tastaturfallen)
- Ergebnisse speichern und vergleichen
- Automatische Scans per Cronjob

## Entwicklung

- Hauptdatei: `wp-accessibility-scanner.php`
- REST-API-Logik: `includes/class-scanner-rest.php`
- Admin-UI: `assets/js/admin-app.js`, Styles: `assets/css/admin.css`
- Frontend-Scanner: `assets/js/scanner.js`

## Lizenz

MIT
