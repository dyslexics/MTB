# MTB - Mein Trainingsbuch (My Training Book)

## Übersicht / Overview

**MTB (Mein Trainingsbuch)** ist eine PHP-basierte Webanwendung zur Erstellung personalisierter PDF-Trainingsbücher für Legasthenie- und Dyskalkulie-Therapie. Die Software ermöglicht es Therapeuten, aus einer Datenbank von Arbeitsblättern individualisierte Trainingsbücher für ihre Klienten zusammenzustellen.

**MTB (Mein Trainingsbuch)** is a PHP-based web application for creating personalized PDF training books for dyslexia and dyscalculia therapy. The software allows therapists to compile individualized training books for their clients from a database of worksheets.

## 🎯 Hauptfunktionen / Key Features

### Pädagogische Kategorien / Educational Categories
- **OD**: Optische Differenzierung (Visual Differentiation)
- **OG**: Optisches Gedächtnis (Visual Memory)
- **OS**: Optische Serialität (Visual Seriality)
- **AD**: Akustische Differenzierung (Auditory Differentiation)
- **AG**: Akustisches Gedächtnis (Auditory Memory)
- **AS**: Akustische Serialität (Auditory Seriality)
- **RO**: Raumorientierung (Spatial Orientation)
- **KS**: Körperschema (Body Schema)
- **SL**: Symptomtraining Legasthenie (Dyslexia Symptom Training)
- **SD**: Symptomtraining Dyskalkulie (Dyscalculia Symptom Training)
- **A**: Aufmerksamkeit (Attention)

### Funktionalitäten / Functionalities
1. **Arbeitsblatt-Browser**: Durchsuchen und Auswählen von Übungsmaterialien
2. **Warenkorb-System**: Sammlung ausgewählter Arbeitsblätter
3. **PDF-Generierung**: Automatische Erstellung personalisierter Trainingsbücher
4. **Benutzerauthentifizierung**: Trainer-Login mit DLC-Nummern
5. **Email-Versand**: Automatischer Versand der fertigen PDFs

## 🗂️ Projektstruktur / Project Structure

```
MTB/
├── 📁 Core Files
│   ├── index.php               # Haupteinstiegspunkt / Main entry point
│   ├── config.php              # Datenbankverbindung / Database configuration
│   ├── dbconnect.php           # DB-Verbindung / Database connection
│   └── .htaccess              # Apache-Konfiguration / Apache configuration
│
├── 📁 User Interface
│   ├── schritt_1.php          # Schritt 1: Buch erstellen / Step 1: Create book
│   ├── schritt_2.php          # Schritt 2: Arbeitsblätter auswählen / Step 2: Select worksheets
│   ├── schritt_3.php          # Schritt 3: Buchdetails / Step 3: Book details
│   ├── schritt_4.php          # Schritt 4: Vorschau / Step 4: Preview
│   ├── schritt_5.php          # Schritt 5: Fertigstellung / Step 5: Finalization
│   └── schritt_6.php          # Schritt 6: Download / Step 6: Download
│
├── 📁 Worksheet Management
│   ├── ab.php                 # Arbeitsblatt-Anzeige / Worksheet display
│   ├── ab-loesch.php          # Arbeitsblatt-Übersicht / Worksheet overview
│   ├── page1.php              # Arbeitsblatt-Browser / Worksheet browser
│   ├── wk_frame.php           # Warenkorb-Frame / Shopping cart frame
│   └── katbegriffe.php        # Kategorie-Definitionen / Category definitions
│
├── 📁 PDF Generation
│   ├── generate.php           # PDF-Generator / PDF generator
│   ├── combine_pdfs.php       # PDF-Kombination / PDF combination
│   ├── mtb_download.php       # Download-Handler / Download handler
│   └── fpdf/                  # FPDF-Bibliothek / FPDF library
│       ├── fpdf.php
│       ├── fpdi.php
│       ├── fpdf_tpl.php
│       └── fpdf_protection.php
│
├── 📁 Authentication
│   ├── ext_login.php          # Externe Anmeldung / External login
│   └── trainer.php            # Trainer-Verwaltung / Trainer management
│
└── 📁 Utilities
    ├── abschluss.php          # Abschluss-Handler / Completion handler
    ├── anzseiten.php          # Seiten-Zähler / Page counter
    ├── rate.php               # Bewertungssystem / Rating system
    └── tutorialvideo.php      # Tutorial-Videos / Tutorial videos
```

## 🛠️ Technische Anforderungen / Technical Requirements

### Aktueller Zustand / Current State
- **PHP Version**: 5.4 (veraltet / outdated)
- **MySQL**: Alte mysql_* Funktionen (deprecated)
- **Abhängigkeiten**: 
  - FPDF/FPDI für PDF-Generierung
  - ImageMagick für Bildkonvertierung
  - Google Analytics (veraltet)

### Erforderliche Upgrades / Required Upgrades
- **PHP 8.3 Kompatibilität**
- **MySQLi/PDO Migration**
- **Sicherheitsupdates**
- **Code-Modernisierung**

## 📊 Datenbankstruktur / Database Structure

### Hauptdatenbanken / Main Databases
- **le008vne_dlc**: Hauptdatenbank / Main database
- **ludii**: Materialien-Datenbank / Materials database

### Wichtige Tabellen / Important Tables
```sql
-- Trainer-Daten / Trainer data
main (Nummer, Vorname, Name, Straße, PLZ, Ort, ...)

-- Trainingsbücher / Training books
mtb (id, tid, kind, ...)

-- Warenkorb / Shopping cart
mtb_wk (id, wkid, item, order)

-- Arbeitsblätter / Worksheets
mtb_ab (filename, type, ...)

-- Materialien / Materials
materialien (Dateiname, ...)

-- Kinder / Children
afs_kinder (id, Namen, Trainer, ...)
```

## 🚀 Installation & Setup

### 1. Systemvoraussetzungen / System Requirements
```bash
# PHP 8.3 mit Extensions
php8.3-fpm
php8.3-mysql
php8.3-gd
php8.3-zip
php8.3-mbstring

# Apache/Nginx
# MySQL 8.0+
# ImageMagick (für PDF-zu-Bild-Konvertierung)
```

### 2. Datenbanksetup / Database Setup
```sql
-- Erstelle Datenbanken / Create databases
CREATE DATABASE le008vne_dlc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE ludii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Importiere Tabellenstrukturen (werden bereitgestellt)
-- Import table structures (to be provided)
```

### 3. Konfiguration / Configuration
```php
// config.php anpassen / Adjust config.php
$verbindung = mysqli_connect("localhost", "username", "password", "le008vne_dlc");
```

### 4. Verzeichnisstruktur / Directory Structure
```bash
# Erstelle erforderliche Verzeichnisse / Create required directories
mkdir -p temp/
mkdir -p pdf/
mkdir -p jpg/
mkdir -p AB/pdf/
mkdir -p hpim/
mkdir -p img/

# Setze Berechtigungen / Set permissions
chmod 755 temp/ pdf/ jpg/
```

## 🔧 PHP 8.3 Migration Issues

### Kritische Probleme / Critical Issues

#### 1. Veraltete MySQL-Funktionen / Deprecated MySQL Functions
```php
// ❌ Alt / Old (PHP 5.4)
mysql_connect()
mysql_db_query()
mysql_fetch_array()
mysql_num_rows()

// ✅ Neu / New (PHP 8.3)
mysqli_connect()
mysqli_query()
mysqli_fetch_array()
mysqli_num_rows()
```

#### 2. Short Open Tags
```php
// ❌ Alt / Old
<? echo $variable; ?>

// ✅ Neu / New
<?php echo $variable; ?>
```

#### 3. Register Globals
```php
// ❌ In .htaccess entfernen / Remove from .htaccess
php_flag register_globals On

// ✅ Variablen explizit aus $_GET/$_POST holen
// Explicitly get variables from $_GET/$_POST
```

#### 4. Magic Quotes
```php
// ❌ In .htaccess entfernen / Remove from .htaccess
php_flag magic_quotes_gpc On

// ✅ Manuelle Sanitization implementieren
// Implement manual sanitization
```

## 🌐 Übersetzungsplan / Translation Plan

### Phase 1: Interface-Texte / Interface Texts
- [ ] Schritt 1-6 Formulare / Step 1-6 forms
- [ ] Navigation und Menüs / Navigation and menus
- [ ] Fehlermeldungen / Error messages
- [ ] Kategoriebezeichnungen / Category names

### Phase 2: Inhalte / Content
- [ ] Arbeitsblatt-Beschreibungen / Worksheet descriptions
- [ ] PDF-Templates / PDF templates
- [ ] Email-Templates / Email templates

### Phase 3: Dokumentation / Documentation
- [ ] Benutzerhandbuch / User manual
- [ ] Admin-Dokumentation / Admin documentation
- [ ] API-Dokumentation / API documentation

## 🏗️ Nächste Schritte / Next Steps

### Sofortige Maßnahmen / Immediate Actions
1. **PHP 8.3 Kompatibilität herstellen**
   - MySQL-Funktionen zu MySQLi migrieren
   - Short tags entfernen
   - Error reporting aktualisieren

2. **Sicherheit verbessern**
   - SQL Injection Schutz
   - XSS-Schutz implementieren
   - Input-Validierung

3. **Datenbank modernisieren**
   - Charset auf UTF-8 umstellen
   - Prepared Statements verwenden
   - Indizes optimieren

### Mittel- bis langfristig / Medium to Long-term
1. **Code-Refactoring**
   - OOP-Struktur implementieren
   - MVC-Pattern einführen
   - Autoloader hinzufügen

2. **Frontend modernisieren**
   - Bootstrap/CSS Framework
   - JavaScript/AJAX verbessern
   - Responsive Design

3. **API-Entwicklung**
   - REST-API implementieren
   - JSON-basierte Kommunikation
   - Mobile App Vorbereitung

## 📝 Entwicklungsnotizen / Development Notes

### Bekannte Probleme / Known Issues
- Hardcoded Pfade für Windows-System
- Fehlende Fehlerbehandlung
- Keine Eingabevalidierung
- Veraltete PDF-Bibliotheken

### Architektur-Überlegungen / Architecture Considerations
- Monolithische Struktur sollte modularisiert werden
- Session-Management benötigt Überarbeitung
- Cache-System für PDF-Generierung
- Logging-System implementieren

## 👥 Beiträge / Contributing

### Code-Standards / Code Standards
- PSR-12 Coding Standard befolgen
- Deutsch/Englisch Kommentare
- Funktions- und Klassendokumentation
- Unit Tests für neue Features

### Git Workflow
```bash
# Feature-Branch erstellen / Create feature branch
git checkout -b feature/php8-migration

# Commits mit aussagekräftigen Nachrichten
# Commits with meaningful messages
git commit -m "Migrate mysql_* functions to MySQLi"
```

## 📜 Lizenz / License

[Lizenzinformationen müssen noch geklärt werden / License information needs to be clarified]

## 📞 Support / Kontakt

[Kontaktinformationen müssen noch hinzugefügt werden / Contact information needs to be added]

---

**Status**: 🚧 In Migration zu PHP 8.3 / In migration to PHP 8.3  
**Version**: 0.92b  
**Letzte Aktualisierung / Last Update**: September 2025
# MTB
