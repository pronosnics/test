# B02-L05 — checklist di accettazione privata sul sito reale
Non pubblicare o attivare nuovi plugin. Aprire /atlante/ da amministratore già autenticato e usare la voce della barra amministrativa "Anteprima nuovo Atlante". Non copiare né inviare URL con nonce, cookie, password o header di richiesta. Le prove sono in sola lettura.
## Prove manuali minime
| ID | Impostazioni | Risultato atteso |
|---|---|---|
| T01 | Anteprima appena aperta | Banner privato, cinque sezioni, sei piante illustrate, otto percorsi; conteggi secondo dati effettivi |
| T02 | Tipo Piante, Ricerca nelle schede, olivo / ulivo / Olea europaea | Olivo #129 pertinente e prioritario |
| T03a | Tipo Nomi biblici, Ricerca nelle schede, H7021, poi qiqayon | Lemma #2641 reperibile; distinguere indicizzazione lessicale da equivalenza |
| T03b | Percorso Piante associate ai nomi biblici, H7021, stato Qualsiasi | #2639 Ricinus communis, #1944 Lagenaria siceraria, evidenze #348/#349 distinte |
| T03c | Stesso input con stato Probabile / Controversa / Consolidata | Ricino / zucca a bottiglia / nessuna corrispondenza, rispettivamente |
| T04 | Tipo Passi biblici, ricerca diretta Genesi 12:6 | Nessuna corrispondenza nella baseline congelata; controllare eventuale differenza live senza creare schede |
| T05 | Nomi biblici: זית / ΑΜΠΕΛΟΣ / קיקיון | #140, #145, #2641 reperibili |
| T06 | Piante nei passi biblici; Genesi 3:7; famiglia Moraceae; codice GEN; stato Probabile | #152 fico, evidenza #3; con Consolidata nessuna, con Oleaceae nessuna |
| T08 | Tipo Piante senza testo, pagina successiva e reset; query zzqxnovalidmatch | Conteggio stabile, ID distinti, reset privato, nessun risultato per query assente |
| T09 | Aprire i due risultati Giona e le copertine esistenti | Link pertinenti, URL pubblici raggiungibili |
| T10 | In finestra anonima aprire https://piantedellabibbia.altervista.org/atlante/?pdb_atlas_preview=1 (senza nonce) | Anteprima non disponibile, 403 lato applicazione; nessun contenuto privato. Poi /atlante/ normale: catalogo pubblico |
| T11 | Desktop e smartphone; tabulazione, focus, form | Nessuno scorrimento orizzontale, etichette leggibili, pulsanti e link accessibili |
| T12 | DevTools Network, tempi richieste normali e relazionali | Annotare TTFB e totale, senza catturare credenziali/nonce |
| T13 | DevTools Response Headers dell'anteprima e della richiesta anonima | Cache-Control private/no-store, X-Robots-Tag noindex, nofollow, noarchive, Referrer-Policy no-referrer; non condividere request headers |
| T14 | Nessuna prova invasiva sul sito | Input duplicati e POST testati solo in ambiente isolato |
 
Per il primo riscontro inviare schermate dei risultati T03b/T03c e T06 e della negazione T10, con barra indirizzi e dati amministrativi esclusi. Non è un'autorizzazione alla pubblicazione. Gate cache: una risposta anonima 403 senza nonce è necessaria ma non prova da sola la separazione da una risposta admin già memorizzata. Richiede verifica indipendente autorizzata senza divulgare token. 
