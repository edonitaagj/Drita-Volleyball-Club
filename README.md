cat > /home/claude/README.md << 'EOF'
# ⚡ KV Drita — Aplikacioni Web

> Aplikacion web për klubin volejbollistik **KV Drita** nga Gjilani, Kosovë.  
> Ndërtuar me **PHP**, **CSS** dhe **JavaScript** si projekt akademik me dy faza.

---

## 📌 Rreth Projektit

KV Drita është një nga klubet më të njohura të volejbollit në Kosovë, i themeluar në vitin **1951**.  
Ky aplikacion web ofron një platformë të plotë për fansat, administratorët dhe vizitorët, duke përfshirë informacione mbi ekipin, blerje online, tiketa, kampin veror dhe shumë më tepër.

**Faza I** — Statike (pa databazë, të dhëna të simuluara)  
**Faza II** — Dinamike (MySQL, sesione, PHPMailer, sistemi i niveleve XP)

---

## 👥 Ekipi Zhvillues

| Emri | Roli |
|------|------|
| Edonita Ajdinaj | Zhvilluese kryesore / Full-stack |
| Erëza Ajdinaj | Zhvilluese / Backend & Email |
| *(anëtarë të tjerë të grupit)* | Frontend / CSS / JS |

---

## 🗂️ Struktura e Projektit

```
Drita-Volleyball-Club/
│
├── Pages/                        # Të gjitha faqet kryesore
│   ├── homepage.php              # Kryefaqja
│   ├── Historia.php              # Historia e klubit
│   ├── lojtaret.php              # Lista e lojtarëve
│   ├── stafi.php                 # Stafi i klubit
│   ├── kampiveror.php            # Formulari i kampit veror
│   ├── tiketa.php                # Blerja e tiketave
│   ├── rezultatet.php            # Rezultatet e ndeshjeve
│   ├── shop.php                  # Dyqani online
│   ├── sponsors.php              # Sponsorët
│   ├── login.php                 # Kyçja / Regjistrimi
│   ├── logout.php                # Dalja nga sesioni
│   ├── dashboard.php             # Paneli i administratorit
│   ├── fan-dashboard.php         # Paneli i fanave (sistemi XP)
│   ├── players/                  # Faqet individuale të lojtarëve (HTML)
│   │   ├── Dilon.html
│   │   ├── Erind.html
│   │   └── ...
│   └── AntaretStafi/             # Faqet individuale të stafit (HTML)
│       ├── Besnik.html
│       ├── Valon.html
│       └── ...
│
├── classes/                      # Klasat OOP PHP
│   ├── Person.php                # Klasa bazë (trashëgimi)
│   ├── Player.php                # extends Person — lojtarët
│   └── Staff.php                 # extends Person — stafi
│
├── Includes/                     # Komponentët e ripërdorshëm
│   ├── header.php                # Navigacioni global
│   ├── footer.php                # Footer-i global
│   └── auth.php                  # Funksionet e autentikimit
│
├── Design/                       # Stilet CSS
│   ├── mainstyle.css             # Stili global (ngjyra, fontet, header/footer)
│   ├── homepage.css
│   ├── dashboard.css
│   ├── fan-dashboard.css
│   ├── login.css
│   ├── lojtaret.css
│   ├── kampiveror.css
│   ├── tiketa.css
│   ├── shop.css
│   ├── rezultatet.css
│   ├── sponsors.css
│   ├── Historia.css
│   ├── Stafi.css
│   └── stili-lojtareve.css
│
├── Functions/                    # Skriptet JavaScript
│   ├── homepagejs.js             # Animacionet e kryefaqes + hamburger menu
│   ├── shop.js                   # Shporta, filtrat, sasia
│   ├── tiketa.js                 # Zgjedhja e paketës, validimi
│   ├── kampiveror.js             # Validimi i formularit
│   ├── lojtaret.js               # Filtrat e lojtarëve
│   ├── stafi.js                  # Kërkimi i stafit
│   ├── rezultatet.js             # Filtrat e rezultateve
│   ├── historia.js               # Animacionet e historisë
│   └── sponsors.js               # Slider-i i sponsorëve
│
├── Images/                       # 88 imazhe (lojtarë, produkte, sponsorë, logo)
│
├── send-email.php                # Dërgimi i emailit (PHPMailer)
└── README.md
```

---

## 🔧 Teknologjitë e Përdorura

| Teknologjia | Qëllimi |
|-------------|---------|
| **PHP 8+** | Backend, sesione, OOP, validim |
| **MySQL** | Databaza (Faza II) |
| **HTML5 / CSS3** | Struktura dhe stilimi |
| **JavaScript (Vanilla)** | Interaktiviteti, filtrat, animacionet |
| **PHPMailer** | Dërgimi i emailave |
| **Font Awesome 6** | Ikonat |
| **Google Fonts** | Tipografia (Montserrat, Oswald, Inter) |
| **jQuery** | Rezultatet (AJAX-ready) |
| **Git / GitHub** | Kontrolli i versioneve |

---

## 📄 Faqet dhe Funksionalitetet

### 🏠 Kryefaqja (`homepage.php`)
- Statistikat e klubit (ndeshje, kampionate, kupa)
- Ndeshja e fundit me rezultat dhe sete
- Video promo i klubit
- Navigacion responsive me hamburger menu

### 📖 Historia (`Historia.php`)
- Historia e klubit që nga themelimi (1951)
- Timeline interaktive me animacione parallax

### 👟 Lojtarët (`lojtaret.php`)
- 11 lojtarë, të gjeneruar me klasën `Player` (extends `Person`)
- Pozicionet: Opposite, Outside Hitter, Setter, Middle Blocker, Libero
- Filtrim sipas pozicionit, kërkim me tekst
- Faqe individuale HTML për çdo lojtarë

### 👔 Stafi (`stafi.php`)
- 9 anëtarë stafi, të gjeneruar me klasën `Staff` (extends `Person`)
- Rolet: President, Drejtor, Trajner, Fizioterapeut, Doktor, etj.
- Validim email me `preg_match` (metoda `isValidEmail()`)
- Faqe individuale HTML për çdo anëtar

### ⛺ Kampi Veror (`kampiveror.php`)
- Formular regjistrimi për fëmijë 15–18 vjeç
- Validim server-side: emri, email, mosha, gjinia, kontakti urgjent
- Sanitizim i të dhënave me `htmlspecialchars` dhe `filter_var`
- Mesazh suksesi pas dërgimit të suksesshëm

### 🎫 Tiketa (`tiketa.php`)
- 3 paketa: Tiketë e Vetme (€10), Abonim Sezonal (€80), Paketa Familjare (€25)
- Formular blerje me validim (emri, email, telefon, sasia)
- Numërator dinamik i tiketave me JavaScript
- Sistem bonus: blej 3 abonoime → zbritje 10%

### 📊 Rezultatet (`rezultatet.php`)
- Tabela e renditjes për sezonin 2024/2025
- Kërkim dinamik i ekipeve me JavaScript
- Filtrim sipas rezultatit (fitore/humbje)
- 14 ndeshje të sezonit me detaje të plotë

### 🛍️ Dyqani (`shop.php`)
- 15 produkte zyrtare (fanella, pantallona, aksesorë)
- Shportë dinamike me sesione PHP
- Filtrim sipas kategorisë dhe çmimit
- Sortim automatik sipas çmimit me `usort()`
- Shtim/heqje produktesh nga shporta

### 🏆 Sponsorët (`sponsors.php`)
- Sponsorët zyrtarë (IPKO, BKT, Devolli, Intersport, etj.)
- Slider animues i logos-ve

### 🔐 Autentikimi (`login.php`)
- Login me username/password
- Ridrejtim sipas rolit: `admin → dashboard`, `fan → fan-dashboard`
- Validim me regex: vetëm shkronja, numra, `_` (3–20 karaktere)
- Regjistrimi i fanave (faza statike me array)
- Roli `admin` → qasje e plotë, roli `fan` → Fan Dashboard

### ⚙️ Dashboard Admin (`dashboard.php`)
- I mbrojtur me `requireAdmin()` — vetëm admin ka qasje
- Statistikat e lojtarëve (pikë, ase, bllokime)
- Lista e ndeshjeve me rezultate dhe badge-t ngjyrore
- Informacion i stafit

### ⭐ Fan Dashboard (`fan-dashboard.php`)
**Sistemi i niveleve XP:**
| Niveli | XP | Zbritje |
|--------|-----|---------|
| 🌟 Fan i Ri | 0 | 0% |
| ⭐ Fan Aktiv | 200 | 5% |
| 💫 Fan Besnik | 500 | 10% |
| 👑 Super Fan | 1000 | 15% |
| 🏆 Fan Legjendar | 2000 | 20% |
| 💎 Fan VIP | 4000 | 25% |

- **Dyqani** — produktet me zbritje sipas nivelit
- **Shporta** — blerje me pagesë bankare (modal)
- **Tiketa** — rezervim me +20 XP për çdo tiketë
- **Porositë** — historiku i blerjeve nga DB
- **Kontakti** — formular dërgimi emaili (PHPMailer)
- Progress bar XP dinamike
- Bonus 20% zbritje pas 5 blerjeve

### ✉️ Dërgimi i Email-it (`send-email.php`)
- PHPMailer me SMTP (Gmail)
- Kredencialet nga tabela `settings` në DB (jo hardcoded)
- Emaili dërguesit/SMTP është statik (i vetëm), marrësi është statik
- `Reply-To` vendoset dinamikisht — emaili i userit nga forma/sesioni
- Rate limiting: 1 mesazh / 60 sekonda
- Validim server-side i plotë
- Email HTML i formatuar bukur (template me ngjyrë)
- Ruajtje opsionale në tabelën `contact_messages`

---

## 🏗️ Arkitektura OOP

```
Person (klasa bazë)
├── + name, age, nationality
├── + getName(), getAge(), getNationality()
├── + setName(), setAge(), setNationality()
└── + getInfo(): string

    ├── Player extends Person
    │   ├── - position, jerseyNumber, slug, photo
    │   ├── + getPosition(), getJerseyNumber(), getSlug(), getPhoto()
    │   ├── + setPosition()
    │   └── + getInfo(): "#10 Dilon Latifaj — Opposite (Kosovar)"
    │
    └── Staff extends Person
        ├── - role, email, photo, slug
        ├── + getRole(), getEmail(), getPhoto(), getSlug()
        ├── + setRole(), setEmail()
        ├── + isValidEmail(): bool  ← validim me preg_match
        └── + getInfo(): "Besnik Krasniqi — President"
```

---

## 🗄️ Struktura e Databazës (Faza II)

```sql
-- Tabela kryesore
users              -- fansat dhe administratorët
produktet          -- produktet e dyqanit
ndeshjet           -- ndeshjet (me rezultat dhe pa)
tiketa             -- tiketa të rezervuara/blera
blerjet            -- porositë e produkteve
settings           -- konfigurimet (SMTP, çmimet, etj.)
nivelet            -- nivelet XP me zbritje dhe ngjyra
contact_messages   -- mesazhet nga forma e kontaktit (opsionale)
```

---

## 🚀 Instalimi dhe Konfigurimi

### Kërkesat
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Composer
- Web server (Apache/Nginx) ose XAMPP/WAMP

### Hapat

**1. Klono projektin**
```bash
git clone https://github.com/[username]/Drita-Volleyball-Club.git
cd Drita-Volleyball-Club
```

**2. Instalo PHPMailer**
```bash
composer require phpmailer/phpmailer
```

**3. Krijo databazën**
```sql
CREATE DATABASE kv_drita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Importo skriptet SQL nga dosja `migrations/` (nëse ekziston).

**4. Konfiguro lidhjen me DB**  
Krijo `includes/config.php`:
```php
<?php
$conn = mysqli_connect('localhost', 'root', '', 'kv_drita');
if (!$conn) die('Lidhja me DB dështoi: ' . mysqli_connect_error());
```

**5. Konfiguro SMTP në databazë**
```sql
INSERT INTO settings (setting_key, setting_value) VALUES
('smtp_host',     'smtp.gmail.com'),
('smtp_user',     'emaili_dergues@gmail.com'),
('smtp_pass',     'app_password_16_karaktere'),
('smtp_port',     '587'),
('contact_email', 'emaili_marres@gmail.com'),
('site_name',     'KV Drita Fan Zone');
```

> **Si gjenon Gmail App Password:**  
> myaccount.google.com → Siguria → Verifikimi 2-hapësh → App passwords → Gjenero

**6. Hap projektin**  
Vendos projektin te `htdocs/` (XAMPP) ose `www/` (WAMP) dhe hap:
```
http://localhost/Drita-Volleyball-Club/Pages/homepage.php
```

---

## 🔑 Kredencialet e Testimit

| Roli | Username | Fjalëkalimi |
|------|----------|-------------|
| Admin | `admin` | `admin123` |
| Fan 1 | `fan` | `fan123` |
| Fan 2 | `fan2` | `fan456` |

---

## 🔒 Siguria

- Fjalëkalimet e SMTP **kurrë** të mos shkruhen hardcoded — gjithmonë nga DB
- `htmlspecialchars()` në çdo output të dhënash nga useri
- `strip_tags()` dhe `trim()` para çdo procesimi
- `filter_var()` për validimin e email-ave
- Prepared statements (`mysqli_prepare`) për të gjitha queries
- `requireAdmin()` mbron dashboard-in e adminit
- Rate limiting për dërgimin e emailave (1/60 sekonda)

---

## 📋 Git Workflow

Projekti ka përdorur **branch-based development** me mbi 15 branches:

```
main
├── feat/application-structure-and-organisation
├── homepage
├── Historia-e-Klubit
├── Implementimi-i-klases-Person
├── Implementimi-i-faqes-fan-dashboard
├── Implementimi-i-detajeve-te-kampit-dhe-formularit-te-regjistrimit
├── feature/implementimi-i-faqes-kampi-veror
├── feature/implement-footer
└── responsivness-bug
```

Çdo feature është zhvilluar në branch të veçantë dhe bashkuar me Pull Request.

---

## 📸 Pamjet e Ekranit

| Faqja | Përshkrimi |
|-------|-----------|
| Kryefaqja | Hero section me video, statistika, ndeshja e fundit |
| Fan Dashboard | Sistemi XP, dyqani me zbritje, tiketa, porositë |
| Admin Dashboard | Statistikat e lojtarëve, rezultatet, stafi |
| Dyqani | 15 produkte me filtrim dhe shportë |
| Login | Formular i dyfishtë Login/Regjistrim |

---

## 📞 Kontakti

- 📍 Palestra sportive — Gjilan, Kosovë
- 📞 +383 49 150 014
- ✉️ klubidrita@gmail.com
- 🌐 [Facebook](https://www.facebook.com/kvdrita.m) | [Instagram](https://www.instagram.com/kvdrita.m/)

---

*© 2024–2025 KV Drita. Të gjitha të drejtat e rezervuara.*
EOF
Output

exit code 0
