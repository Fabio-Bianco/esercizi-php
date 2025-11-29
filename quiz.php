<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz PHP & Laravel</title>
    <link rel="stylesheet" href="css/quiz.css">
</head>

<body>

<div class="container">
    <h1>Quiz di Valutazione PHP & Laravel</h1>
    <div class="intro">
        <p>Testa le tue conoscenze di PHP e Laravel attraverso domande a risposta multipla. Clicca sulle risposte per vedere le spiegazioni.</p>
        <p>
            <a href="index.html">← Home</a> |
            <a href="bootcamp.php">Bootcamp 1: Funzioni PHP</a> |
            <a href="bootcamp2.php">Bootcamp 2: Laravel & OOP</a>
        </p>
    </div>

    <!-- ========== SEZIONE PHP BASE ========== -->
    <h2>Sezione 1: Fondamenti PHP</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 1.1 - Variabili
        </div>
        <p class="testo-domanda">Quale di questi è il modo corretto per dichiarare una variabile in PHP?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) var nome = "Mario";
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) $nome = "Mario";
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) string nome = "Mario";
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) let nome = "Mario";
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            In PHP tutte le variabili iniziano con il simbolo <code>$</code>. Le opzioni A e D sono JavaScript, mentre C è simile a Java/C#.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 1.2 - Array
        </div>
        <p class="testo-domanda">Come si accede al secondo elemento di un array <code>$numeri = [10, 20, 30];</code>?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) $numeri[2]
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) $numeri[1]
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $numeri{1}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $numeri.1
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            Gli array in PHP sono indicizzati a partire da 0. Quindi: [0]=10, [1]=20, [2]=30.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 1.3 - Concatenazione
        </div>
        <p class="testo-domanda">Quale operatore si usa per concatenare stringhe in PHP?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) +
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) .
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) &
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) ,
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            Il punto <code>.</code> è l'operatore di concatenazione: <code>"Ciao" . " " . "Mondo"</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 1.4 - Funzioni
        </div>
        <p class="testo-domanda">Quale keyword si usa per restituire un valore da una funzione?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) echo
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) return
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) print
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) output
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>return</code> restituisce un valore che può essere salvato in una variabile. <code>echo</code> e <code>print</code> stampano solo a schermo.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 1.5 - Type Hinting
        </div>
        <p class="testo-domanda">Cosa significa questa dichiarazione: <code>function somma(int $a, int $b): int</code>?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) $a e $b sono stringhe, il risultato è un intero
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) $a e $b sono interi, il risultato è un intero
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $a e $b possono essere di qualsiasi tipo
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) La funzione non può essere chiamata
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            Il type hinting specifica che i parametri e il valore di ritorno devono essere interi. Questo previene errori di tipo.
        </div>
    </div>

    <!-- ========== SEZIONE PHP OOP ========== -->
    <h2>Sezione 2: PHP Orientato agli Oggetti</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 2.1 - Classi
        </div>
        <p class="testo-domanda">Come si crea un'istanza di una classe in PHP?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) $utente = create User();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) $utente = new User();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $utente = User.new();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $utente = User();
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            La keyword <code>new</code> crea una nuova istanza (oggetto) di una classe.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 2.2 - Visibilità
        </div>
        <p class="testo-domanda">Quale modificatore di accesso rende una proprietà accessibile solo all'interno della classe?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) public
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) private
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) protected
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) internal
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>private</code> = solo nella classe, <code>protected</code> = classe + ereditarietà, <code>public</code> = ovunque.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 2.3 - Costruttore
        </div>
        <p class="testo-domanda">Come si chiama il metodo costruttore in PHP?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) constructor()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) init()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) __construct()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) new()
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>__construct()</code> è il metodo magico che viene chiamato automaticamente quando si crea un oggetto.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 2.4 - Ereditarietà
        </div>
        <p class="testo-domanda">Quale keyword si usa per ereditare da una classe?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) implements
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) inherits
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) extends
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) from
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>class Admin extends User</code> - Admin eredita da User. <code>implements</code> è per le interfacce.
        </div>
    </div>

    <!-- ========== SEZIONE LARAVEL ROUTING ========== -->
    <h2>Sezione 3: Laravel Routing</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 3.1 - Route File
        </div>
        <p class="testo-domanda">Dove si definiscono le route web in Laravel?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) app/Http/routes.php
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) routes/web.php
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) config/routes.php
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) resources/routes.php
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>routes/web.php</code> contiene le route per l'interfaccia web. Esiste anche <code>routes/api.php</code> per le API.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 3.2 - Route GET
        </div>
        <p class="testo-domanda">Come si definisce una route GET in Laravel?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) Route::get('/home', 'HomeController');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) Route::get('/home', [HomeController::class, 'index']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) Route('GET', '/home', HomeController);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) get('/home', HomeController@index);
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            Sintassi moderna: <code>Route::get('url', [Controller::class, 'metodo'])</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 3.3 - Parametri Route
        </div>
        <p class="testo-domanda">Come si cattura un parametro nella route <code>/user/{id}</code>?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) function($param) { }
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) function($id) { }
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) function(Request $request) { $request->id }
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $_GET['id']
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            Il nome del parametro nella route <code>{id}</code> deve corrispondere al nome del parametro nella funzione <code>$id</code>.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 3.4 - Named Routes
        </div>
        <p class="testo-domanda">Come si assegna un nome a una route?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) Route::get('/home', [...])->name('home');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) Route::get('/home', [...], 'home');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) Route::name('home')->get('/home', [...]);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) Route::get('home', '/home', [...]);
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            Il metodo <code>->name('nome')</code> assegna un nome alla route, utile per generare URL: <code>route('home')</code>
        </div>
    </div>

    <!-- ========== SEZIONE ELOQUENT ORM ========== -->
    <h2>Sezione 4: Eloquent ORM</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 4.1 - Model Location
        </div>
        <p class="testo-domanda">Dove si trovano i model Eloquent per default?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) app/Models/
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) app/Eloquent/
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) database/models/
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) resources/models/
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            I model si trovano in <code>app/Models/</code>. Nelle versioni più vecchie di Laravel stavano direttamente in <code>app/</code>.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 4.2 - Recuperare tutti i record
        </div>
        <p class="testo-domanda">Come si recuperano tutti gli utenti con Eloquent?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) User::get();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) User::all();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) User::fetch();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) User::select();
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>User::all()</code> recupera tutti i record. <code>get()</code> funziona ma si usa dopo query builder: <code>User::where(...)->get()</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 4.3 - Creare un record
        </div>
        <p class="testo-domanda">Quale metodo crea E salva un record nel database?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) User::new(['name' => 'Mario']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) User::create(['name' => 'Mario']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) User::insert(['name' => 'Mario']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) User::add(['name' => 'Mario']);
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>create()</code> crea e salva in un colpo solo. Richiede <code>$fillable</code> o <code>$guarded</code> nel model.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 4.4 - Where Clause
        </div>
        <p class="testo-domanda">Come si trovano tutti gli utenti con email contenente "gmail"?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) User::where('email', 'gmail')->get();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) User::where('email', 'like', '%gmail%')->get();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) User::whereContains('email', 'gmail')->get();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) User::search('email', 'gmail')->get();
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>where('campo', 'like', '%valore%')</code> per ricerche parziali. I simboli <code>%</code> sono wildcard SQL.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 4.5 - Eliminare un record
        </div>
        <p class="testo-domanda">Come si elimina un utente con ID 5?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) User::remove(5);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) User::find(5)->remove();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) User::find(5)->delete();
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) User::destroy(5);
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B (ma anche D è corretta!)</strong><br>
            Entrambi funzionano: <code>User::find(5)->delete()</code> o <code>User::destroy(5)</code>. Destroy può accettare anche array di ID.
        </div>
    </div>

    <!-- ========== SEZIONE BLADE ========== -->
    <h2>Section 5: Blade Templates</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 5.1 - Blade Files
        </div>
        <p class="testo-domanda">Qual è l'estensione corretta per un file Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) .blade
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) .blade.php
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) .php.blade
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) .tpl.php
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            I template Blade hanno estensione <code>.blade.php</code> e si trovano in <code>resources/views/</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 5.2 - Echo Variable
        </div>
        <p class="testo-domanda">Come si stampa una variabile in Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) &lt;?php echo $nome; ?&gt;
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) {{ $nome }}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) {! $nome !}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) &lt;%= $nome %&gt;
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>{{ $variabile }}</code> stampa con escape automatico HTML. <code>{!! $variabile !!}</code> stampa senza escape (pericoloso!).
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 5.3 - Ciclo Foreach
        </div>
        <p class="testo-domanda">Come si fa un ciclo foreach in Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) @foreach($users as $user) ... @endforeach
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) {{ foreach($users as $user) }} ... {{ end }}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) @for($users as $user) ... @endfor
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) &lt;?php foreach($users as $user): ?&gt; ... &lt;?php endforeach; ?&gt;
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            Le direttive Blade iniziano con <code>@</code>: <code>@foreach</code>, <code>@if</code>, <code>@for</code>, ecc.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 5.4 - Layout Inheritance
        </div>
        <p class="testo-domanda">Come si estende un layout in Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) @extends('layouts.app')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) @include('layouts.app')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) @layout('layouts.app')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) @use('layouts.app')
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>@extends('layouts.app')</code> estende un layout. Poi usi <code>@section('nome')</code> per definire i contenuti.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 5.5 - Condizioni
        </div>
        <p class="testo-domanda">Come si scrive un if-else in Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) @if($condizione) ... @else ... @endif
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) {{ if($condizione) }} ... {{ else }} ... {{ endif }}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) @if($condizione): ... @else: ... @end
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) #if($condizione) ... #else ... #end
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>@if</code>, <code>@elseif</code>, <code>@else</code>, <code>@endif</code>. Blade supporta anche <code>@unless</code> e <code>@isset</code>.
        </div>
    </div>

    <!-- ========== SEZIONE ARTISAN & MIGRATIONS ========== -->
    <h2>Sezione 6: Artisan & Migrations</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 6.1 - Creare Controller
        </div>
        <p class="testo-domanda">Quale comando Artisan crea un controller?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) php artisan make:controller UserController
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) php artisan create:controller UserController
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) php artisan new controller UserController
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) php artisan generate:controller UserController
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>make:controller</code> crea un controller. Aggiungi <code>--resource</code> per metodi CRUD automatici.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 6.2 - Creare Model
        </div>
        <p class="testo-domanda">Come si crea un model con migration e controller?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) php artisan make:model User
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) php artisan make:model User -m
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                C) php artisan make:model User -mcr
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) php artisan make:all User
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: C</strong><br>
            <code>-m</code> = migration, <code>-c</code> = controller, <code>-r</code> = resource controller. Puoi combinarli: <code>-mcr</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 6.3 - Eseguire Migrations
        </div>
        <p class="testo-domanda">Quale comando esegue le migration?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) php artisan migrate
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) php artisan db:migrate
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) php artisan run:migrations
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) php artisan migration:run
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>php artisan migrate</code> esegue le migration. <code>migrate:rollback</code> annulla l'ultimo batch.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 6.4 - Tipo Colonna
        </div>
        <p class="testo-domanda">Come si crea una colonna VARCHAR in una migration?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) $table->string('nome');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) $table->varchar('nome');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $table->text('nome');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $table->char('nome');
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>string()</code> crea VARCHAR(255). Altri: <code>text()</code>, <code>integer()</code>, <code>boolean()</code>, <code>timestamp()</code>
        </div>
    </div>

    <!-- ========== SEZIONE MIDDLEWARE & VALIDATION ========== -->
    <h2>Sezione 7: Middleware e Validazione</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 7.1 - Middleware Auth
        </div>
        <p class="testo-domanda">Come si protegge una route con autenticazione?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) Route::get('/dashboard', ...)->middleware('auth');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) Route::auth('/dashboard', ...);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) Route::protected('/dashboard', ...);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) Route::get('/dashboard', ...)->auth();
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>->middleware('auth')</code> richiede autenticazione. Puoi anche applicarlo nel costruttore del controller.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 7.2 - Validazione Request
        </div>
        <p class="testo-domanda">Come si valida che un campo sia obbligatorio e sia un'email?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) $request->validate(['email' => 'required|email']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) $request->validate(['email' => 'required, email']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $request->validate(['email' => ['required', 'email']]);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) Sia A che C sono corrette
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: D (A e C sono entrambe corrette!)</strong><br>
            Puoi usare pipe <code>'required|email'</code> o array <code>['required', 'email']</code>. Entrambi funzionano!
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 7.3 - Mostrare errori
        </div>
        <p class="testo-domanda">Come si visualizzano gli errori di validazione in Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) @error('campo') {{ $message }} @enderror
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) {{ $errors->get('campo') }}
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) @if($errors->has('campo')) ... @endif
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) Tutte le precedenti
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: D (tutte corrette!)</strong><br>
            <code>@error</code> è il modo più semplice, ma puoi anche usare <code>$errors</code> direttamente con <code>has()</code>, <code>get()</code>, <code>first()</code>.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 7.4 - Old Input
        </div>
        <p class="testo-domanda">Come si recupera il valore precedente di un input dopo validazione fallita?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) old('campo')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) $request->previous('campo')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) session('campo')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $errors->input('campo')
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>old('campo')</code> recupera il valore precedente. Utile per pre-compilare form dopo errori: <code>&lt;input value="{{ old('nome') }}"&gt;</code>
        </div>
    </div>

    <!-- ========== SEZIONE AVANZATA ========== -->
    <h2>Sezione 8: Concetti Avanzati</h2>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge php">PHP</span> Domanda 8.1 - Array Functions
        </div>
        <p class="testo-domanda">Quale funzione PHP trasforma un array in stringa?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) array_merge()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) implode()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) explode()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) join()
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B (ma anche D è corretta!)</strong><br>
            <code>implode()</code> unisce array in stringa: <code>implode(', ', ['a', 'b', 'c'])</code> → "a, b, c". <code>join()</code> è alias di implode.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 8.2 - Relazioni Eloquent
        </div>
        <p class="testo-domanda">Quale metodo definisce una relazione uno-a-molti?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) belongsTo()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) hasMany()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) hasOne()
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) manyToMany()
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            <code>hasMany()</code> = uno-a-molti (un utente ha molti post). <code>belongsTo()</code> è l'inverso (un post appartiene a un utente).
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 8.3 - Query Builder
        </div>
        <p class="testo-domanda">Come si ordina una query in modo decrescente?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) ->orderBy('created_at', 'asc')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) ->orderBy('created_at', 'desc')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) ->sortBy('created_at')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) ->latest('created_at')
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B (ma anche D funziona!)</strong><br>
            <code>orderBy('campo', 'desc')</code> ordina decrescente. <code>latest('campo')</code> è shortcut per <code>orderBy('campo', 'desc')</code>.
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 8.4 - Sessioni
        </div>
        <p class="testo-domanda">Come si salva un valore in sessione?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, true)">
                A) session(['chiave' => 'valore']);
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                B) Session::set('chiave', 'valore');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) $request->session('chiave', 'valore');
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) $_SESSION['chiave'] = 'valore';
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: A</strong><br>
            <code>session(['chiave' => 'valore'])</code> salva. <code>session('chiave')</code> recupera. Puoi anche usare <code>$request->session()->put()</code>
        </div>
    </div>

    <div class="domanda">
        <div class="titolo-domanda">
            <span class="badge laravel">LARAVEL</span> Domanda 8.5 - Componenti Blade
        </div>
        <p class="testo-domanda">Come si include un componente Blade?</p>
        <div class="opzioni">
            <div class="opzione" onclick="mostraRisposta(this, false)">
                A) @include('components.button')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, true)">
                B) &lt;x-button /&gt;
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                C) @component('button')
            </div>
            <div class="opzione" onclick="mostraRisposta(this, false)">
                D) {{ component('button') }}
            </div>
        </div>
        <div class="spiegazione" style="display: none;">
            ✅ <strong>Risposta corretta: B</strong><br>
            I componenti Blade usano sintassi XML: <code>&lt;x-nome /&gt;</code> o <code>&lt;x-nome&gt;&lt;/x-nome&gt;</code>. File: <code>resources/views/components/nome.blade.php</code>
        </div>
    </div>

    <hr>
    <div class="final-message">
        <strong>Quiz Completed!</strong> You have successfully answered all questions.
        <p style="margin-top: 12px;">Review the explanations to reinforce your understanding of PHP and Laravel concepts.</p>
    </div>
</div>

    <script>
        function mostraRisposta(elemento, corretta) {
            // Trova il contenitore della domanda
            const domanda = elemento.closest('.domanda');
            const opzioni = domanda.querySelectorAll('.opzione');
            const spiegazione = domanda.querySelector('.spiegazione');

            // Disabilita tutte le opzioni
            opzioni.forEach(opzione => {
                opzione.style.pointerEvents = 'none';
            });

            // Colora l'opzione cliccata
            if (èCorretta) {
                elemento.classList.add('corretta');
            } else {
                elemento.classList.add('sbagliata');
                // Mostra anche quella corretta
                opzioni.forEach(opzione => {
                    if (opzione.getAttribute('onclick').includes('true')) {
                        opzione.classList.add('corretta');
                    }
                });
            }

            // Mostra la spiegazione
            spiegazione.style.display = 'block';
        }
    </script>
</div>

</body>

</html>