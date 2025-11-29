# 🔥 PHP & Laravel Learning Platform

Una piattaforma interattiva per l'apprendimento di PHP e Laravel, con esercizi progressivi e quiz a risposta multipla. Progettata per studenti che vogliono padroneggiare le funzioni PHP, l'OOP e i fondamenti di Laravel.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

## 📸 Screenshot

### Homepage
![Homepage](img/homepage.png)
*Homepage con navigazione tra i tre percorsi formativi*

### Bootcamp 1 - Funzioni PHP
![Bootcamp PHP](img/bootcamp1.png)
*25+ esercizi progressivi su 6 livelli di difficoltà con output interattivo*

### Bootcamp 2 - Laravel & OOP
![Bootcamp Laravel](img/bootcamp2.png)
*Teoria ed esercizi pratici su OOP, Eloquent, Blade e routing*

### Sistema Quiz
![Quiz Interattivi](img/quiz.png)
*35 domande con feedback immediato e spiegazioni dettagliate*

## ✨ Features

### 🎯 Bootcamp 1 - Funzioni PHP
- **25+ esercizi progressivi** organizzati su 6 livelli di difficoltà
- Focus su: funzioni base, type hinting, parametri opzionali, array e algoritmi
- Output visivo immediato per ogni esercizio
- Codice sorgente visualizzato con syntax highlighting
- Boss Challenge finale per consolidare tutte le competenze

### 🚀 Bootcamp 2 - Laravel & OOP
- **5 sezioni complete** su PHP OOP e Laravel
- Teoria ed esercizi pratici su:
  - Classi, oggetti, ereditarietà
  - Routing e controllers Laravel
  - Eloquent ORM e database
  - Blade templates
  - Progetto pratico (mini blog)

### 📝 Sistema Quiz
- **35 domande a risposta multipla** su PHP e Laravel
- **8 sezioni tematiche**: fondamenti PHP, OOP, routing, Eloquent, Blade, Artisan, validazione, concetti avanzati
- Feedback immediato con spiegazioni dettagliate
- Sistema di colorazione: verde per risposte corrette, rosso per errori
- Animazioni fluide e UX intuitiva

## 🎨 Design

- **Design professionale** ispirato a GitHub Primer / MDN Web Docs
- **Sistema di colori neutro** con palette consistente (blues, grays)
- **Fully responsive** - mobile, tablet, desktop
- **Unified max-width container** (1200px) per layout coerente
- **Output box potenziati** con bordi evidenti e icone checkmark
- **Interfaccia completamente in italiano** per maggiore accessibilità
- **Smooth animations** e transizioni
- **Accessible** e user-friendly

## 🛠️ Tech Stack

### Backend
- **PHP 8.0+** - Linguaggio principale
- **XAMPP/Apache** - Server locale

### Frontend
- **HTML5** - Markup semantico con container layout
- **CSS3** - CSS Variables, Flexbox, Grid, Media Queries
- **JavaScript (Vanilla)** - Interattività quiz

### Design System
- **CSS Variables** - Design tokens per colori e tipografia
- **System Fonts** - Font nativi del sistema (-apple-system, Segoe UI, Roboto)
- **Professional Color Palette** - Blue primary (#0969da), neutral grays
- **Consistent Spacing** - Border-radius 6px, padding/margin uniformi
- **Separation of Concerns** - CSS separato in file esterni
- **Component-based structure** - Elementi riutilizzabili (.esercizio, .domanda, .output)
- **Progressive Enhancement** - Funziona anche senza JS

## 📁 Struttura del Progetto

```
esercizi-php/
│
├── bootcamp.php          # Bootcamp 1 - Funzioni PHP
├── bootcamp2.php         # Bootcamp 2 - Laravel & OOP
├── quiz.php              # Sistema quiz interattivo
├── index.html.php        # Homepage (opzionale)
│
└── css/
    ├── bootcamp.css      # Stili Bootcamp 1
    ├── bootcamp2.css     # Stili Bootcamp 2
    └── quiz.css          # Stili Quiz
```

## 🚀 Installazione

### Prerequisiti
- PHP 8.0 o superiore
- Web server (Apache/Nginx) o XAMPP
- Browser moderno (Chrome, Firefox, Safari, Edge)

### Setup Locale

1. **Clona il repository**
```bash
git clone https://github.com/tuousername/php-laravel-learning-platform.git
cd php-laravel-learning-platform
```

2. **Configura XAMPP (o server alternativo)**
```bash
# Sposta i file nella cartella htdocs di XAMPP
cp -r * /xampp/htdocs/esercizi-php/
```

3. **Avvia il server**
```bash
# Avvia Apache da XAMPP Control Panel
# Oppure usa il built-in PHP server:
php -S localhost:8000
```

4. **Apri nel browser**
```
http://localhost/esercizi-php/bootcamp.php
```

## 🎓 Come Usare

### Bootcamp PHP
1. Inizia dal **Livello 1** e procedi sequenzialmente
2. Leggi le istruzioni di ogni esercizio
3. Scrivi il codice nelle aree indicate
4. Testa il tuo codice e verifica l'output
5. Passa al livello successivo quando sei pronto

### Quiz
1. Leggi attentamente ogni domanda
2. Clicca sulla risposta che ritieni corretta
3. Ricevi feedback immediato
4. Leggi la spiegazione dettagliata
5. Procedi alla domanda successiva

## 📚 Percorso di Apprendimento

```
Livello 1: Basi           → Funzioni semplici, parametri, return
                ↓
Livello 2: Type Hinting   → Tipizzazione parametri e return
                ↓
Livello 3: Parametri      → Valori di default e opzionali
                ↓
Livello 4: Array          → Manipolazione array e cicli
                ↓
Livello 5: Array Assoc    → Array associativi e strutture dati
                ↓
Livello 6: Avanzato       → Algoritmi complessi (palindromi, fibonacci)
                ↓
Boss Challenge            → Sistema completo di gestione studenti
```

## 🎯 Obiettivi di Apprendimento

Al termine di questo percorso, sarai in grado di:

✅ Scrivere funzioni PHP con type hinting corretto  
✅ Manipolare array e array associativi  
✅ Implementare algoritmi comuni (sorting, filtering, search)  
✅ Comprendere i fondamenti dell'OOP in PHP  
✅ Creare applicazioni Laravel con routing e controllers  
✅ Utilizzare Eloquent ORM per interagire con database  
✅ Creare views dinamiche con Blade templates  
✅ Implementare validazione e middleware  

## 🆕 Miglioramenti Recenti (v2.0)

### Design Professionale
✅ **Linguaggio completamente italiano** - Tutti i titoli e le sezioni tradotti per coerenza  
✅ **Output box potenziati** - Bordi 2px solid, colori migliorati (#e7f2ff background, #0550ae testo), icona checkmark ✓  
✅ **Container unificato** - Max-width 1200px su tutte le pagine per layout consistente  
✅ **Sistema di design professionale** - Ispirato a GitHub/MDN con palette neutra  
✅ **CSS Variables** - Design tokens riutilizzabili per manutenzione facile  
✅ **Typography migliorata** - Font di sistema e pesi ottimizzati  

### Esperienza Utente
✅ **Navigazione coerente** - Link tra tutte le pagine (Home, Bootcamp 1/2, Quiz)  
✅ **Visibilità migliorata** - Output con bordi evidenti e shadow leggera  
✅ **Responsive ottimizzato** - Breakpoint @768px con spacing adattivo  
✅ **Badge semantici** - Colori distintivi per difficoltà (FACILE/MEDIO/DIFFICILE/AVANZATO)  

## 🌟 Features Pianificate (v3.0)

- [ ] **Code syntax highlighting** - Highlight.js per colorazione codice
- [ ] **Breadcrumb navigation** - Indicatori di progresso sui livelli
- [ ] **Sistema di autenticazione** - Login utenti
- [ ] **Database progressi** - Salvare completamento esercizi
- [ ] **Tracciamento statistiche** - Tempo, completamento, errori
- [ ] **Certificati di completamento** - Badge e PDF
- [ ] **Modalità sfida a tempo** - Quiz cronometrati
- [ ] **Leaderboard** - Classifiche globali
- [ ] **API REST** - Integrazioni esterne
- [ ] **Esportazione PDF** - Report risultati
- [ ] **Dark mode toggle** - Tema scuro opzionale

## 🤝 Contribuire

I contributi sono benvenuti! Se vuoi aggiungere nuovi esercizi, migliorare il design o correggere bug:

1. Fork il progetto
2. Crea un branch (`git checkout -b feature/NuovaFeature`)
3. Commit le modifiche (`git commit -m 'Aggiunge nuova feature'`)
4. Push al branch (`git push origin feature/NuovaFeature`)
5. Apri una Pull Request

### Aree di Contribuzione
- 📝 Nuovi esercizi e quiz
- 🎨 Miglioramenti design/UX
- 🐛 Bug fixes
- 📚 Documentazione
- 🌍 Traduzioni
- ♿ Accessibilità

## 📝 Licenza

Questo progetto è distribuito sotto licenza MIT. Vedi il file `LICENSE` per maggiori dettagli.

## 👨‍💻 Autore

**Fabio Bianco (b_bot)**
- GitHub: [@tuousername](https://github.com/tuousername)
- LinkedIn: [Il Tuo Profilo](https://linkedin.com/in/tuoprofilo)
- Portfolio: [tuosito.com](https://tuosito.com)

## 🙏 Ringraziamenti

- Ispirato dalla necessità di materiale pratico per imparare PHP
- Design influenzato da moderne piattaforme e-learning
- Creato per studenti che preparano esami di programmazione web

## 📊 Stats

![GitHub stars](https://img.shields.io/github/stars/tuousername/php-laravel-learning-platform?style=social)
![GitHub forks](https://img.shields.io/github/forks/tuousername/php-laravel-learning-platform?style=social)
![GitHub watchers](https://img.shields.io/github/watchers/tuousername/php-laravel-learning-platform?style=social)

---

⭐ Se questo progetto ti è stato utile, lascia una stella su GitHub!



📧 Contatti: biancofabio911.com
