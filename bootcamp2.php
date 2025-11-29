<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootcamp 2 - Laravel & PHP Avanzato</title>
    <link rel="stylesheet" href="css/bootcamp2.css">
</head>

<body>
          
    <h1>🚀 BOOTCAMP 2 - LARAVEL & PHP AVANZATO 🚀</h1>
    <div class="intro">
        <p>Livello successivo! Impara Laravel, OOP e i concetti avanzati di PHP attraverso teoria ed esercizi pratici!</p>
        <p>
            <a href="bootcamp.php" style="color: #1a202c; text-decoration: underline; font-weight: 600;">← Bootcamp 1</a> |
            <a href="quiz.php" style="color: #1a202c; text-decoration: underline; font-weight: 600;">📝 Vai ai Quiz</a>
        </p>
    </div>

    <!-- ========== SEZIONE 1: PHP ORIENTATO AGLI OGGETTI (OOP) ========== -->
    <h2>📦 SEZIONE 1 - PHP OOP (Object Oriented Programming)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">TEORIA</span> Cos'è una Classe?
        </div>
        <div class="teoria">
            <strong>Classe:</strong> Un "progetto" o "blueprint" per creare oggetti<br>
            <strong>Oggetto:</strong> Un'istanza concreta di una classe<br><br>
            <strong>Esempio della vita reale:</strong><br>
            - Classe = "Ricetta della Pizza"<br>
            - Oggetto = "La pizza che hai fatto seguendo la ricetta"
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio OOP 1.1 - Crea la tua prima classe
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una classe <code>Auto</code></li>
                <li>Proprietà: <code>$marca</code>, <code>$modello</code>, <code>$anno</code></li>
                <li>Metodo costruttore che inizializza le proprietà</li>
                <li>Metodo <code>descrizione()</code> che restituisce una stringa: "Auto: [marca] [modello] del [anno]"</li>
                <li>Crea 2 oggetti Auto e stampa le loro descrizioni</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio OOP 1.2 - Metodi con logica
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una classe <code>ContoBancario</code></li>
                <li>Proprietà private: <code>$saldo</code> (inizializzato a 0)</li>
                <li>Metodo <code>deposita($importo)</code> - aggiunge soldi al saldo</li>
                <li>Metodo <code>preleva($importo)</code> - toglie soldi (controlla che ci siano fondi sufficienti!)</li>
                <li>Metodo <code>getSaldo()</code> - restituisce il saldo attuale</li>
                <li>Testa depositando 100€, prelevando 30€, e stampando il saldo</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <!-- ========== SEZIONE 2: LARAVEL FONDAMENTI ========== -->
    <h2>🔥 SEZIONE 2 - LARAVEL FONDAMENTI</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta laravel">TEORIA</span> Cos'è Laravel?
        </div>
        <div class="teoria">
            <strong>Laravel</strong> è un framework PHP che ti fornisce una struttura organizzata per creare applicazioni web.<br><br>
            
            <strong>Vantaggi:</strong><br>
            ✅ Routing elegante<br>
            ✅ ORM (Eloquent) per gestire il database<br>
            ✅ Template engine (Blade)<br>
            ✅ Autenticazione integrata<br>
            ✅ Artisan CLI (comandi da terminale)<br><br>
            
            <strong>Struttura base:</strong><br>
            📁 <code>app/</code> - Logica dell'applicazione (Models, Controllers)<br>
            📁 <code>resources/views/</code> - File Blade (HTML + PHP)<br>
            📁 <code>routes/</code> - Definizione delle rotte<br>
            📁 <code>database/</code> - Migrazioni e seeder<br>
            📁 <code>public/</code> - File accessibili pubblicamente (CSS, JS, immagini)
        </div>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">DOMANDA</span> Laravel - Routing Base
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si crea una rotta GET che mostra "Benvenuto" quando visiti <code>/home</code>?
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">DOMANDA</span> Laravel - Route Parameters
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come accetti un parametro nell'URL? Es: <code>/utente/{id}</code>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">DOMANDA</span> Laravel - Controllers
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si crea un controller e si usa nelle rotte?
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <!-- ========== SEZIONE 3: ELOQUENT ORM ========== -->
    <h2>💾 SEZIONE 3 - ELOQUENT ORM (Database)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta laravel">TEORIA</span> Cos'è Eloquent?
        </div>
        <div class="teoria">
            <strong>Eloquent</strong> è l'ORM (Object-Relational Mapping) di Laravel.<br>
            Ti permette di interagire con il database usando classi PHP invece di scrivere SQL puro.<br><br>
            
            <strong>Esempio:</strong><br>
            Invece di: <code>SELECT * FROM users WHERE id = 1</code><br>
            Scrivi: <code>User::find(1)</code><br><br>
            
            <strong>Operazioni comuni:</strong><br>
            <code>Model::all()</code> - Prendi tutti i record<br>
            <code>Model::find($id)</code> - Trova per ID<br>
            <code>Model::where('campo', 'valore')->get()</code> - Filtra<br>
            <code>Model::create([...])</code> - Crea nuovo record<br>
            <code>$model->update([...])</code> - Aggiorna<br>
            <code>$model->delete()</code> - Elimina
        </div>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">DOMANDA</span> Eloquent - Creare un Model
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si crea un Model per la tabella <code>prodotti</code>?
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">DOMANDA</span> Eloquent - Query Base
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si recuperano dati dal database con Eloquent?
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DOMANDA</span> Eloquent - CRUD Completo
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si fanno operazioni CREATE, READ, UPDATE, DELETE?
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <!-- ========== SEZIONE 4: BLADE TEMPLATES ========== -->
    <h2>🎨 SEZIONE 4 - BLADE TEMPLATES</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta laravel">TEORIA</span> Cos'è Blade?
        </div>
        <div class="teoria">
            <strong>Blade</strong> è il template engine di Laravel.<br>
            I file Blade hanno estensione <code>.blade.php</code> e si trovano in <code>resources/views/</code><br><br>
            
            <strong>Sintassi base:</strong><br>
            <code>{{ $variabile }}</code> - Stampa variabile (escaped)<br>
            <code>{!! $html !!}</code> - Stampa HTML non escaped<br>
            <code>@if, @else, @endif</code> - Condizioni<br>
            <code>@foreach, @endforeach</code> - Loop<br>
            <code>@extends, @section, @yield</code> - Layout
        </div>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">DOMANDA</span> Blade - Sintassi Base
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si stampano variabili e si usano condizioni in Blade?
        </div>
        <div class="code-area">
{{-- Commento in Blade --}}

{{-- Stampare variabili --}}
<h1>{{ $titolo }}</h1>
<p>Prezzo: {{ $prezzo }}€</p>

{{-- Condizioni --}}
@if($user->isAdmin())
    <p>Benvenuto Admin!</p>
@elseif($user->isModerator())
    <p>Benvenuto Moderatore!</p>
@else
    <p>Benvenuto Utente!</p>
@endif

{{-- Loop --}}
@foreach($prodotti as $prodotto)
    <div>
        <h3>{{ $prodotto->nome }}</h3>
        <p>{{ $prodotto->prezzo }}€</p>
    </div>
@endforeach

{{-- Loop con check se vuoto --}}
@forelse($prodotti as $prodotto)
    <p>{{ $prodotto->nome }}</p>
@empty
    <p>Nessun prodotto disponibile</p>
@endforelse
        </div>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">DOMANDA</span> Blade - Layout e Sezioni
        </div>
        <div class="domanda">
            <strong>Domanda:</strong> Come si crea un layout riutilizzabile con Blade?
        </div>
        <div class="code-area">
{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Default Title')</title>
</head>
<body>
    <header>
        <nav>Menu qui</nav>
    </header>
    
    <main>
        @yield('content')
    </main>
    
    <footer>
        @section('footer')
            Footer predefinito
        @show
    </footer>
</body>
</html>

{{-- File: resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>Benvenuto!</h1>
    <p>Questa è la home page</p>
@endsection

@section('footer')
    @parent  {{-- Mantiene il contenuto del parent --}}
    <p>Footer personalizzato per home</p>
@endsection
        </div>
    </div>

    <!-- ========== SEZIONE 5: ESERCIZI PRATICI LARAVEL ========== -->
    <h2>💪 SEZIONE 5 - ESERCIZI PRATICI LARAVEL</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DIFFICILE</span> Progetto Mini Blog
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea un sistema di blog con Laravel</li>
                <li><strong>Model:</strong> Post (titolo, contenuto, autore, data)</li>
                <li><strong>Rotte:</strong> 
                    <ul>
                        <li>GET /posts - Lista tutti i post</li>
                        <li>GET /posts/{id} - Mostra singolo post</li>
                        <li>GET /posts/create - Form creazione</li>
                        <li>POST /posts - Salva nuovo post</li>
                    </ul>
                </li>
                <li><strong>Controller:</strong> PostController con metodi index, show, create, store</li>
                <li><strong>Views:</strong> index.blade.php, show.blade.php, create.blade.php</li>
            </ul>
        </div>
                <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <hr>
    <div class="final-message">
        🎓 Continua ad esercitarti! Laravel è potente ma richiede pratica costante!
    </div>

</body>

</html>