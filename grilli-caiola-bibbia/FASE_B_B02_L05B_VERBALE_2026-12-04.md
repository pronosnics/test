# B02-L05b — ottimizzazione relazionale, 04/12/2026

Autorizzazione utente "procedi" dopo proposta del sottolotto. Sviluppo e collaudo isolato, nessuna installazione o modifica WordPress. Baseline 9eed6ce8e98b9df2ec5eeb91f1ee9318ac6df55f (ramo pdb-b02-l05-acceptance-20261204); candidato pdb-b02-l05b-performance-20261204, head cab1064539b0bb6a606a1acb83816db2d7435059.
## Modifica circoscritta
Due file runtime: faceted-provider.php blob 5076745209571c2c88554efe716e3da2c4b55826 e interface.php blob 3008fccfaad10e2d18fcdef9218082a8869c0e7d. Il provider espone impronta SHA256 di snapshot solo dopo doppio riscontro positivo. Dopo hydration, il ramo relazionale rilegge una volta l'intero snapshot e lo confronta con impronta iniziale, invece di rifare run() con due snapshot e calcolo ranking. 4→3 acquisizioni; nessuna cache persistente, nessuna modifica a selezione, ordinamento, filtri, fonti, relazioni, presentazione scientifica, CSS, JS, nonce o permessi. Rimangono controllo di eleggibilità pubblica, cap, validazione e doppio controllo delle evidenze. Il controllo finale è più conservativo sulle variazioni osservate anche fuori dalla pagina restituita; ha un campionamento temporale in meno, non è una transazione e non garantisce assenza di cambiamenti tra letture. Nessuna modifica core/tema.
## Benchmark controllato
Stesso WordPress/MariaDB isolato, baseline seguita da candidato, 3758 CPT sintetici (3756 pubblicati), 750 identificazioni, 6825 righe meta, corpo sintetico 2240 byte. Tre round per cinque casi, cache WordPress svuotata fra round, non carico concorrente o tempi HTTP live. Primo run 47305558652: benchmark e 8 mutazioni positivi, parser Python includeva riga riepilogo non JSON; riconciliazione indipendente 15/15 coppie HTML identiche; corretto solo parser. Run finale 47305751942/job 144948185859 interamente positivo, 15/15 coppie HTML identiche, 30/30 richieste misurate senza non-SELECT, nessuna crescita del numero SQL.
| Caso | SELECT prima/dopo | Mediana ms prima/dopo |
|---|---:|---:|
| browse_all | 118/118 | 324.13/328.13 |
| plant_text | 16/16 | 23.29/23.93 |
| quote_relation | 242/183 | 436.56/318.22 |
| source_text | 88/88 | 315.48/311.51 |
| no_match | 115/115 | 235.70/240.15 |

Relazionale −59 SELECT, −24.38%, −118.34 ms, −27.11% nella seconda esecuzione (prima 629.11→486.62 ms). Tempi diretti sostanzialmente simili, lievi aumenti in tre casi finali, nessuna conclusione statistica con n=3 e ordine non randomizzato. Picco osservato 61.34→57.15 MB nel caso relazionale, non attribuibile con certezza al codice perché baseline include processo di seeding. Nessuna regressione HTML nei 15 casi, non dimostrazione di equivalenza globale.
## Regressioni e deriva
191/191 suite PHP, 24/24 accettazione con WordPress reale, 137/137 integrazione (asserzioni in parte ripetute; due non-SELECT di cache core noti nel rendering shell), 170/170 asserzioni browser sintetico. Nuove 8/8 prove di fingerprint e deriva: impronta iniziale, stabilità, input errati, azzeramento impronta obsoleta, cambio certezza, ripristino fixture, cambiamento dopo hydration, modifica metadato non restituito. Tutte scritture deliberate di fixture solo in DB usa-e-getta, nessuna sul sito. Log verificati. Manifest [esiti CI](FASE_B_B02_L05B_ESITI_CI_2026-12-04.json), commit 6c0cafe911c8a4b50cf869364ce72ec1ee418780, blob 58b63f0f6704b1fe5714faa3e50ec9394fbba355, rilettura identica.
## Gate
Candidato positivo in ambiente isolato. Non è pacchetto di rilascio, non aggiornato header di versione, non installare; proposta successivo sottolotto preparazione di ZIP versione distinta (0.1.3 proposta) e collaudo privato autenticato su esplicita approvazione, con backup e rollback, verifica cache/headers, misure hosting, UI mobile reale e controllo accesso anonimo. Non pubblicare prima di approvazione distinta. Nessuna WPVibe, immagine o modifica WordPress; tutte riserve scientifiche e tecniche precedenti mantenute.
