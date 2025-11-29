<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Bootcamp - Funzioni</title>
    <link rel="stylesheet" href="css/bootcamp.css">
</head>

<body>

    <h1>🔥 BOOTCAMP PHP - FUNZIONI DALL'INFERNO 🔥</h1>
    <div class="intro">
        <p>Impara le basi delle funzioni PHP e della manipolazione degli array attraverso esercizi progressivi!</p>
        <p>
            <a href="bootcamp2.php" style="color: #1a202c; text-decoration: underline; font-weight: 600;">Vai al Bootcamp 2 →</a> |
            <a href="quiz.php" style="color: #1a202c; text-decoration: underline; font-weight: 600;">📝 Vai ai Quiz</a>
        </p>
    </div> <!-- ========== LIVELLO 1: BASI ========== -->
    <h2>📗 LIVELLO 1 - LE BASI (Warm-up)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">FACILE</span> Esercizio 1.1 - La tua prima funzione
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione chiamata saluta() che stampi "Ciao Mondo"</li>
                <li>Poi chiamala</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function saluta()
            {
                echo "Ciao Mondo!";
            }
            saluta();
            ?>
        </div>

        <div class="code-area">
function saluta()
{
    echo "Ciao Mondo!";
}
saluta();
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">FACILE</span> Esercizio 1.2 - Funzione con parametro
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione salutaPersona($nome) che stampi "Ciao [nome]!"</li>
                <li>Chiamala con il tuo nome</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function salutaPersona($nome)
            {
                echo "Ciao " . $nome . "!";
            }
            salutaPersona("Fabio");
            ?>
        </div>

        <div class="code-area">
function salutaPersona($nome)
{
    echo "Ciao " . $nome . "!";
}
salutaPersona("Fabio");
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">FACILE</span> Esercizio 1.3 - Funzione con return
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione somma($a, $b) che RESTITUISCA la somma di due numeri</li>
                <li>Non usare echo dentro la funzione, usa return</li>
                <li>Salva il risultato in una variabile e stampalo</li>
            </ul>

        </div>

        <div class="output">
            <?php
            function somma($a, $b)
            {
                return $a + $b;
            }
            echo $result = somma(1, 1);
            ?>
        </div>

        <div class="code-area">
function somma($a, $b)
{
    return $a + $b;
}
echo $result = somma(1, 1);
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta facile">FACILE</span> Esercizio 1.4 - Molteplici parametri
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione calcolaRettangolo($base, $altezza)</li>
                <li>Deve restituire l'area del rettangolo (base * altezza)</li>
                <li>Chiamala con base=5 e altezza=10</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function calcolaRettangolo($base, $altezza)
            {
                $area = $base * $altezza;
                return $area;
            }
            $risultato = calcolaRettangolo(5, 10);
            echo $risultato;
            ?>
        </div>

        <div class="code-area">
function calcolaRettangolo($base, $altezza)
{
    $area = $base * $altezza;
    return $area;
}
$risultato = calcolaRettangolo(5, 10);
echo $risultato;
        </div>

    </div>

    <!-- ========== LIVELLO 2: TIPO HINTING ========== -->
    <h2>📘 LIVELLO 2 - TYPE HINTING (Si inizia a fare sul serio)</h2>
    <div>
        💡 Perché tipizzare?
        ✅ VANTAGGI:
        Sicurezza: Previeni errori passando dati sbagliati
        Documentazione: Capisci subito cosa accetta la funzione
        Autocompletamento: L'editor ti aiuta meglio
        Debug: Errori più chiari e immediati
    </div>
    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio 2.1 - Tipizzazione parametri
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione moltiplica(int $a, int $b): int</li>
                <li>Deve restituire il prodotto dei due numeri</li>
                <li>Nota: specifica i tipi sia nei parametri che nel return!</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function moltiplica(int $a, int $b): int
            {
                return $a * $b;
            }
            $risultatoMoltiplicazione = moltiplica(10, 10);
            echo "Il risultato della moltiplicazione è " . $risultatoMoltiplicazione;
            ?>
        </div>

        <div class="code-area">
function moltiplica(int $a, int $b): int
{
    return $a * $b;
}
$risultatoMoltiplicazione = moltiplica(10, 10);
echo "Il risultato della moltiplicazione è " . $risultatoMoltiplicazione;
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio 2.2 - Stringhe tipizzate
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione urlize(string $testo): string</li>
                <li>Deve convertire gli spazi in trattini e tutto in minuscolo</li>
                <li>Es: "Ciao Mondo" -> "ciao-mondo"</li>
                <li>Usa str_replace() e strtolower()</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function urlize(string $testo): string
            {
                $tuttoMinuscolo = strtolower($testo);
                $testoConTrattini = str_replace(" ", "-", $tuttoMinuscolo);
                return $testoConTrattini;
            }
            echo urlize("Ciao Mondo");
            ?>
        </div>

        <div class="code-area">
function urlize(string $testo): string
{
    $tuttoMinuscolo = strtolower($testo);
    $testoConTrattini = str_replace(" ", "-", $tuttoMinuscolo);
    return $testoConTrattini;
}
echo urlize("Ciao Mondo");
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio 2.3 - Boolean return
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione èMaggiore(int $a, int $b): bool</li>
                <li>Deve restituire true se $a > $b, altrimenti false</li>
                <li>Testa con diversi valori</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function èMaggiore(int $a, int $b): bool
            {
                if ($a > $b) {
                    echo "a è maggiore di b";
                    return true;
                } else {
                    echo "a è minore di b";
                    return false;
                }
            }
            èMaggiore(5, 8);
            ?>
        </div>

        <div class="code-area">
function èMaggiore(int $a, int $b): bool
{
    if ($a > $b) {
        echo "a è maggiore di b";
        return true;
    } else {
        echo "a è minore di b";
        return false;
    }
}
èMaggiore(5, 8);
        </div>

    </div>

    <!-- ========== LIVELLO 3: PARAMETRI OPZIONALI E DEFAULT ========== -->
    <h2>📙 LIVELLO 3 - PARAMETRI OPZIONALI (Qui serve concentrazione)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio 3.1 - Valore di default
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione potenza(int $base, int $esponente = 2): int</li>
                <li>Deve calcolare $base elevato a $esponente</li>
                <li>Se non passi l'esponente, deve elevare al quadrato</li>
                <li>Chiamala sia con 1 parametro che con 2</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function potenza(int $base, int $esponente = 2): int
            {
                return $base ** $esponente;
            }
            echo potenza(2, 6);
            ?>
        </div>

        <div class="code-area">
function potenza(int $base, int $esponente = 2): int
{
    return $base ** $esponente;
}
echo potenza(2, 6);
// Con 1 parametro: potenza(5) -> 5² = 25
// Con 2 parametri: potenza(2, 6) -> 2⁶ = 64
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta medio">MEDIO</span> Esercizio 3.2 - Saluto personalizzato
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione salutaCompleto(string $nome, string $saluto = "Ciao"): string</li>
                <li>Deve restituire "$saluto, $nome!"</li>
                <li>Es: salutaCompleto("Mario") -> "Ciao, Mario!"</li>
                <li>Es: salutaCompleto("Mario", "Buongiorno") -> "Buongiorno, Mario!"</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function salutaCompleto(string $nome, string $saluto = "Ciao"): string
            {
                return $saluto . ", " . $nome . "!";
            }
            $salutaUtente = salutaCompleto("Mario", "Buongiorno");
            echo $salutaUtente;
            ?>
        </div>

        <div class="code-area">
function salutaCompleto(string $nome, string $saluto = "Ciao"): string
{
    return $saluto . ", " . $nome . "!";
}
$salutaUtente = salutaCompleto("Mario", "Buongiorno");
echo $salutaUtente;
// Con 1 parametro: salutaCompleto("Mario") -> "Ciao, Mario!"
// Con 2 parametri: salutaCompleto("Mario", "Buongiorno") -> "Buongiorno, Mario!"
        </div>

    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DIFFICILE</span> Esercizio 3.3 - Calcolo sconto
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione calcolaPrezzo(float $prezzo, float $sconto = 0, float $iva = 22): float</li>
                <li>1. Applica lo sconto (in percentuale)</li>
                <li>2. Aggiungi l'IVA (in percentuale)</li>
                <li>3. Restituisci il prezzo finale</li>
                <li>Es: calcolaPrezzo(100, 10, 22) -> 100 - 10% = 90, 90 + 22% = 109.8</li>
            </ul>
        </div>

        <div class="output">
            <?php
            function calcolaPrezzo(float $prezzo, float $sconto = 0, float $iva = 22): float
            {
                $prezzoScontato = $prezzo - ($prezzo * $sconto / 100);
                $prezzoFinale = $prezzoScontato + ($prezzoScontato * $iva / 100);
                return $prezzoFinale;
            }
            echo calcolaPrezzo(100, 10);
            ?>
        </div>

        <div class="code-area">
function calcolaPrezzo(float $prezzo, float $sconto = 0, float $iva = 22): float
{
    // Passo 1: Applica lo sconto
    $prezzoScontato = $prezzo - ($prezzo * $sconto / 100);
    
    // Passo 2: Aggiungi l'IVA
    $prezzoFinale = $prezzoScontato + ($prezzoScontato * $iva / 100);
    
    return $prezzoFinale;
}
echo calcolaPrezzo(100, 10);
// Esempio: 100 - 10% = 90, poi 90 + 22% IVA = 109.8
        </div>

    </div>

    <!-- ========== LIVELLO 4: ARRAY COME PARAMETRI ========== -->
    <h2>📕 LIVELLO 4 - ARRAY E FUNZIONI (Ora si suda davvero)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DIFFICILE</span> Esercizio 4.1 - Somma array
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione sommaArray(array $numeri): int</li>
                <li>Deve restituire la somma di tutti gli elementi</li>
                <li>NON usare array_sum(), fallo con un ciclo!</li>
                <li>Testa con: [1, 2, 3, 4, 5]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        
                    function sommaArray(array $numeri): int
                {
                    $totale = 0;
                    
                    for ($i = 0; $i < count($numeri); $i++) {
                        $totale += $numeri[$i];
                    }
                    
                    return $totale;
                }

                    $risultatoFinale = sommaArray([1, 2, 3, 4, 5]);

                    echo $risultatoFinale;

        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DIFFICILE</span> Esercizio 4.2 - Media array
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione calcolaMedia(array $numeri): float</li>
                <li>Deve restituire la media aritmetica</li>
                <li>Usa la funzione sommaArray() dell'esercizio precedente!</li>
                <li>Testa con: [10, 20, 30, 40, 50]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta difficile">DIFFICILE</span> Esercizio 4.3 - Filtra pari
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione filtraPari(array $numeri): array</li>
                <li>Deve restituire un nuovo array contenente SOLO i numeri pari</li>
                <li>NON usare array_filter(), fallo manualmente con un ciclo!</li>
                <li>Testa con: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 4.4 - Trova massimo
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione trovaMassimo(array $numeri): int</li>
                <li>Deve restituire il numero più grande dell'array</li>
                <li>NON usare max(), fallo con un ciclo e una variabile temporanea!</li>
                <li>Testa con: [15, 3, 99, 42, 7, 88, 12]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <!-- ========== LIVELLO 5: ARRAY ASSOCIATIVI ========== -->
    <h2>📔 LIVELLO 5 - ARRAY ASSOCIATIVI (Boss Level)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 5.1 - Stampa persona
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione stampaPersona(array $persona): string</li>
                <li>L'array contiene: ['nome' => 'Mario', 'cognome' => 'Rossi', 'eta' => 30]</li>
                <li>Deve restituire: "Mario Rossi ha 30 anni"</li>
                <li>Gestisci il caso in cui una chiave non esista!</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 5.2 - Conta vocali
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione contaVocali(string $testo): array</li>
                <li>Deve restituire un array associativo con il conteggio di ogni vocale</li>
                <li>Es: "ciao" -> ['a' => 1, 'e' => 0, 'i' => 1, 'o' => 1, 'u' => 0]</li>
                <li>Ignora maiuscole/minuscole</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 5.3 - Maggiorenne
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione filtraMaggiorenni(array $persone): array</li>
                <li>$persone è un array di array associativi con 'nome' e 'eta'</li>
                <li>Deve restituire solo le persone con eta >= 18</li>
                <li>Testa con: [['nome' => 'Mario', 'eta' => 25], ['nome' => 'Luigi', 'eta' => 15]]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <!-- ========== LIVELLO 6: FUNZIONI AVANZATE ========== -->
    <h2>📓 LIVELLO 6 - FUNZIONI AVANZATE (Final Boss)</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 6.1 - Palindromo
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione èPalindromo(string $testo): bool</li>
                <li>Deve verificare se una parola è palindroma (si legge uguale al contrario)</li>
                <li>Es: "anna" -> true, "radar" -> true, "ciao" -> false</li>
                <li>Ignora spazi e maiuscole: "Anna" -> true</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 6.2 - Fibonacci
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione fibonacci(int $n): array</li>
                <li>Deve generare i primi $n numeri della sequenza di Fibonacci</li>
                <li>Fibonacci: ogni numero è la somma dei due precedenti [0, 1, 1, 2, 3, 5, 8, 13...]</li>
                <li>Es: fibonacci(7) -> [0, 1, 1, 2, 3, 5, 8]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 6.3 - FizzBuzz
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione fizzBuzz(int $n): array</li>
                <li>Per i numeri da 1 a $n:</li>
                <li>- Se divisibile per 3 e 5: "FizzBuzz"</li>
                <li>- Se divisibile per 3: "Fizz"</li>
                <li>- Se divisibile per 5: "Buzz"</li>
                <li>- Altrimenti: il numero stesso</li>
                <li>Es: fizzBuzz(15) -> [1, 2, "Fizz", 4, "Buzz", "Fizz", 7, 8, "Fizz", "Buzz", 11, "Fizz", 13, 14, "FizzBuzz"]</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">AVANZATO</span> Esercizio 6.4 - Validatore email
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea una funzione validaEmail(string $email): bool</li>
                <li>Deve verificare che l'email sia valida:</li>
                <li>- Contiene una @ e almeno un punto dopo la @</li>
                <li>- Non inizia o finisce con @ o punto</li>
                <li>- Ha almeno un carattere prima della @</li>
                <li>NON usare filter_var(), fallo manualmente!</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        


        ?>
    </div>

    <hr>
    <h2>🏆 CHALLENGE FINALE - IL BOSS FINALE</h2>

    <div class="esercizio">
        <div class="titolo-esercizio">
            <span class="difficolta avanzato">BOSS FINALE</span> Sistema di Gestione Studenti
        </div>
        <div class="istruzioni">
            <ul>
                <li>Crea un mini-sistema con TUTTE queste funzioni:</li>
                <li><strong>1. creaStudente(string $nome, string $cognome, array $voti): array</strong><br>
                    Restituisce un array associativo con i dati dello studente</li>
                <li><strong>2. calcolaMediaStudente(array $studente): float</strong><br>
                    Calcola la media dei voti dello studente</li>
                <li><strong>3. èPromosso(array $studente): bool</strong><br>
                    Restituisce true se la media è >= 6</li>
                <li><strong>4. trovaStudenteMigliore(array $studenti): array</strong><br>
                    Restituisce lo studente con la media più alta</li>
                <li><strong>5. generaReport(array $studenti): string</strong><br>
                    Genera un report testuale con tutti gli studenti e le loro medie</li>
                <li>Testa il sistema con almeno 3 studenti!</li>
            </ul>
        </div>
        <?php
        // SCRIVI QUI IL TUO CODICE
        // Questa è la tua prova finale!
        










        ?>
    </div>

    <hr>
    <div class="final-message">
        💪 Hai completato tutti gli esercizi? SEI UN MOSTRO! 💪
    </div>
</body>

</html>