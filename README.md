# 🔥 PHP & Laravel Learning Platform

Una piattaforma interattiva per l'apprendimento di PHP e Laravel, con esercizi progressivi e quiz a risposta multipla. Progettata per studenti che vogliono padroneggiare le funzioni PHP, l'OOP e i fondamenti di Laravel.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

## 📸 Screenshot

![Bootcamp PHP](https://via.placeholder.com/800x400/667eea/ffffff?text=Bootcamp+PHP+Screenshot)
*Bootcamp 1 - Esercizi progressivi sulle funzioni PHP*

![Quiz Interattivi](https://via.placeholder.com/800x400/667eea/ffffff?text=Quiz+Screenshot)
*Sistema di quiz interattivi con feedback immediato*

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

- **Glassmorphism UI** con effetti backdrop-filter
- **Gradient design** moderno (purple/violet theme)
- **Fully responsive** - mobile, tablet, desktop
- **Dark mode code blocks** per migliore leggibilità
- **Smooth animations** e transizioni
- **Accessible** e user-friendly

## 🛠️ Tech Stack

### Backend
- **PHP 8.0+** - Linguaggio principale
- **XAMPP/Apache** - Server locale

### Frontend
- **HTML5** - Markup semantico
- **CSS3** - Styling avanzato (gradients, backdrop-filter, flexbox)
- **JavaScript (Vanilla)** - Interattività quiz

### Design Pattern
- **Separation of Concerns** - CSS separato in file esterni
- **Component-based structure** - Elementi riutilizzabili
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

## 🌟 Features Pianificate

- [ ] Sistema di autenticazione utenti
- [ ] Database per salvare progressi
- [ ] Tracciamento statistiche (tempo, completamento, errori)
- [ ] Certificati di completamento
- [ ] Modalità sfida a tempo
- [ ] Leaderboard
- [ ] API REST per integrazioni
- [ ] Esportazione risultati in PDF
- [ ] Versione per Scienze Sociali
- [ ] Dark mode toggle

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

**Il Tuo Nome**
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

💬 Hai domande? Apri una [Issue](https://github.com/tuousername/php-laravel-learning-platform/issues)

📧 Contatti: tuaemail@example.com
