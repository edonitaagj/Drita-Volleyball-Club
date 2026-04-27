# KV Drita — Aplikacioni Web (Faza I)

Aplikacion web i ndërtuar me **PHP** dhe **CSS/JS** për klubin volejbollistik **KV Drita** nga Gjilani, Kosovë.  
Ky projekt është pjesë e Fazës I të projektit akademik — pa lidhje me databazë; të dhënat janë të simuluara (dummy data).

---

## 📁 Struktura e Projektit

```
KVDrita/
├── classes/
│   ├── Person.php         # Klasa bazë (OOP)
│   ├── Player.php         # Trashëgon Person
│   └── Staff.php          # Trashëgon Person, me validim RegEx
├── Design/
│   ├── mainstyle.css
│   ├── homepage.css
│   ├── login.css
│   ├── dashboard.css
│   └── ...                # CSS për çdo faqe
├── Functions/
│   ├── homepagejs.js
│   ├── shop.js
│   └── ...                # JS për çdo faqe
├── images/                # Imazhe dhe media
├── includes/
│   ├── auth.php           # requireLogin() / requireAdmin()
│   ├── header.php         # Navigimi + session/cookie setup
│   └── footer.php
└── Pages/
    ├── homepage.php
    ├── login.php
    ├── logout.php
    ├── dashboard.php      # Paneli admin
    ├── fan-dashboard.php  # Paneli fan
    ├── Historia.php
    ├── lojtaret.php
    ├── stafi.php
    ├── tiketa.php
    ├── rezultatet.php
    ├── kampiveror.php
    ├── shop.php
    └── sponsors.php
```

---

## ⚙️ Kërkesat e Sistemit

| Teknologji | Versioni minimal |
|---|---|
| PHP | 8.0+ |
| Web Server | Apache / Nginx ose PHP built-in server |
| Browser | Çdo browser modern |

> **Nuk kërkohet databazë** — kjo është Faza I me të dhëna të simuluara.

---

## 🚀 Udhëzime për Ekzekutim

### Opsioni 1 — PHP Built-in Server (Rekomandohet)

```bash
# 1. Klono ose ekstrakto projektin
git clone <repo-url>
cd KVDrita

# 2. Fillo serverin nga rrënja e projektit
php -S localhost:8000

# 3. Hap browserin dhe shko te:
http://localhost:8000/Pages/homepage.php
```

### Opsioni 2 — XAMPP / WAMP / MAMP

1. Kopjo folderin `KVDrita/` brenda `htdocs/` (XAMPP) ose `www/` (WAMP).
2. Fillo Apache nga paneli i XAMPP/WAMP.
3. Hap browserin:  
   `http://localhost/KVDrita/Pages/homepage.php`

### Opsioni 3 — Laragon

1. Kopjo folderin `KVDrita/` brenda `laragon/www/`.
2. Fillo Laragon.
3. Hap: `http://localhost/KVDrita/Pages/homepage.php`

---

## 🔐 Kredencialet e Hyrjes

| Roli | Username | Fjalëkalimi | Ridrejtohet te |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | `dashboard.php` |
| **Fan** | `fan` | `fan123` | `fan-dashboard.php` |
| **Fan 2** | `fan2` | `fan456` | `fan-dashboard.php` |

> Kredencialet janë të ruajtura direkt në kod (`login.php`) — pa databazë, siç kërkohet në Fazën I.

---

## 🌐 Faqet e Aplikacionit

| Faqja | Rruga | Qasja |
|---|---|---|
| Kryefaqja | `/Pages/homepage.php` | Publike |
| Historia | `/Pages/Historia.php` | Publike |
| Lojtarët | `/Pages/lojtaret.php` | Publike |
| Stafi | `/Pages/stafi.php` | Publike |
| Rezultatet | `/Pages/rezultatet.php` | Publike |
| Kampi Veror | `/Pages/kampiveror.php` | Publike |
| Tiketa | `/Pages/tiketa.php` | Publike |
| Dyqani | `/Pages/shop.php` | Publike |
| Sponzorët | `/Pages/sponsors.php` | Publike |
| Login | `/Pages/login.php` | Publike |
| Dashboard Admin | `/Pages/dashboard.php` | 🔒 Admin |
| Dashboard Fan | `/Pages/fan-dashboard.php` | 🔒 Fan |
| Logout | `/Pages/logout.php` | — |

---

## ✅ Mbulimi i Kërkesave — Faza I

### 1. Struktura e Aplikacionit ✔️
- **9 faqe publike** + 2 panele (admin/fan) = mbi 4 faqe funksionale.
- `include/require` për `header.php`, `footer.php`, dhe `auth.php`.
- Arkitektura: `classes/`, `includes/`, `Pages/`, `Design/`, `Functions/`, `images/`.

### 2. Login/Logout me të dhëna statike ✔️
- Kredencialet janë hardcoded në `login.php` (array `$users`).
- **Dy role**: `admin` (qasje te `dashboard.php`) dhe `fan` (qasje te `fan-dashboard.php`).
- Sesioni ruhet me `$_SESSION['user']` që nga momenti i hyrjes.
- `requireLogin()` dhe `requireAdmin()` në `includes/auth.php` mbrojnë panelet.

### 3. Konceptet bazë të PHP ✔️
- **Variabla**: `$club_name`, `$founded_year`, etj. (shih `homepage.php` rreshtat 9-10).
- **Funksione**: `yjet()`, `rezBadge()` në `dashboard.php`; `requireLogin()`, `requireAdmin()` në `auth.php`.
- **Kushtet**: `if/elseif/else`, `switch/case` (p.sh. POST actions në `dashboard.php`).
- **Ciklet**: `foreach`, `for` (p.sh. iterimi mbi lojtarët, rendered yjet).
- **Arrays**:
  - *Numeric*: lista e lojtarëve `$playersData`.
  - *Associative*: `$stats`, `$ndeshja`, `$fans_list`.
  - *Multidimensional*: `$ndeshja['setet']` (array brenda array).
- **Sortime**: `usort($players, ...)` sipas numrit të fanellës; `usort($statsArr, ...)` sipas pikëve.

### 4. OOP në PHP ✔️
- **Klasa `Person`** (`classes/Person.php`): konstruktor, getter/setter, `getInfo()`.
- **Klasa `Player`** (`classes/Player.php`): trashëgon `Person`, shton `position`, `jerseyNumber`, `slug`, `photo`; override `getInfo()`.
- **Klasa `Staff`** (`classes/Staff.php`): trashëgon `Person`, shton `role`, `email`, `photo`, `slug`.
- **Enkapsulim**: atributet janë `protected` (Person) ose `private` (Player, Staff) me getter/setter publik.
- **Trashëgimia**: `Player extends Person` dhe `Staff extends Person` — `parent::__construct()` i thirrur.

### 5. Validimi me RegEx ✔️
Validime server-side me `preg_match()`:

| Validimi | RegEx | Vendndodhja |
|---|---|---|
| Email (login/abonimit) | `/^[\w.\-]+@[\w.\-]+\.\w{2,}$/` | `login.php`, `homepage.php` |
| Username | `/^[a-zA-Z0-9_]{3,20}$/` | `login.php` |
| Numri telefonit kosovar | `/^\+3834[0-9]{7,8}$/` | `login.php` (regjistrim) |
| Fjalëkalim (min 6 + 1 numër) | `/^(?=.*\d).{6,}$/` | `login.php` (regjistrim) |
| Emri i plotë | `/^[A-Za-zÀ-ž\s]{2,50}$/u` | `login.php` (regjistrim) |
| Email i stafit | `/^[\w.\-]+@[\w.\-]+\.\w{2,}$/` | `Staff::isValidEmail()` |
| Rezultati (formati 3-1) | `/^\d-\d$/` | `dashboard.php` |

### 6. Sessions & Cookies ✔️
**Sessions:**
- `$_SESSION['user']` — ruan të dhënat e përdoruesit gjatë sesionit.
- `$_SESSION['kyqur_ne']` — koha e hyrjes.
- `$_SESSION['abonim']` — email-i i abonimit.
- `$_SESSION['players_added']`, `$_SESSION['results_added']`, `$_SESSION['tiketa_updates']` — CRUD i simuluar pa databazë.

**Cookies:**
- `kv_visited` — shënohet vizita e parë (30 ditë), ruhet nga `header.php`.
- `last_username` — mbush automatikisht fushën e username-it në login (7 ditë).
- `abonim_email` — ruan email-in e abonimit (30 ditë), ruhet nga `homepage.php`.

---

## 🗒️ Shënime shtesë

- Nuk përdoret asnjë databazë — të gjitha të dhënat janë dummy/statike.
- Projekti është responsiv dhe funksionon mirë në desktop dhe mobile.
- Faqja e login-it tregon kredencialet e testimit direkt në interface për lehtësi vlerësimi.

