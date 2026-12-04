# B03-L02 — Terra Promessa e Sukkot: revisione proposta, non applicata
04/12/2026. Baseline GitHub 7659d95cbacd760407fed3c8bec0ffc2e797d70b. Pagine pubbliche lette integralmente, snapshot corpo/metadati pubblici. Nessuna modifica WordPress.

## Inventario e riscontri
- #778, modificata 2026-11-28 21:31:15, HTTP 200, canonical unica, index/follow, H1 unico, 57 link DOM complessivi, SHA256 HTTP 8c02ff3669ef84a87d755ef1e9b5d14401c414387c4468f4743e0baae7dc65a6. Corpo {"h2":6,"tables":1,"rows":7,"links":18}. Sette voci, otto schede botaniche nella tabella per due frumenti, confronto dicocco/spelta nel testo. Conservare miele/datteri non esclusivi, distinzione colture/prodotti, ploidia, fonti, Numeri 13 numerazioni diverse, bikkurim e alleanza.
- #8770, modificata 2026-11-28 21:31:45, HTTP 200, canonical unica, index/follow, H1 unico, 65 link DOM complessivi, SHA256 HTTP 4a9d6efa05297c061d536625e6a75fcbc5e369b2a582d20125538d0196a42f37. Corpo {"h2":8,"tables":1,"rows":4,"links":26}. Quattro voci rituali, cinque monografie nella tabella perché due salici candidati; altre specie comparative non aggiunte all'elenco rituale. Conservare distinzione Lv 23:40/Ne 8:15, etrog/frutto originario, lulav/fronda, hadas/ramo frondoso, salici non esclusivi, cronologia Ramat Rahel, simbolismo non botanico.

## Modifiche puntuali candidate
| ID | Intervento | Fondamento |
|---|---|---|
| 778 | Classe introduttiva già utilizzata dagli altri hub | Coerenza editoriale, nessuna variazione testuale |
| 778 | Link etichettato Dt 8:8, contesto Dt 8:7–8 mantenuto | Scheda #218 letta integralmente, metadati start/end 8/8; commenta v.7 ma non lo cita come versetto della scheda |
| 778 | Nota orzo: il versetto non distingue sottospecie | Testo della scheda #218 e relativa distinzione, nessuna nuova assegnazione |
| 778,8770 | scope=col nei rispettivi 3/4 header | Accessibilità nativa, compatibile con enhancement JS del tema |
| 778 | Tre rimandi a cereali, fruttiferi, Sukkot | Prime due destinazioni e Sukkot HTTP 200, H1/canonical coerenti; relazione editoriale, non scientifica |
| 8770 | Tre rimandi a fruttiferi, controversie, lingue antiche | Destinazioni HTTP 200, H1/canonical coerenti |

Proposte HTML complete accanto alle baseline JSON. Conteggi dopo: #778 {"h2":7,"tables":1,"rows":7,"links":21}; #8770 {"h2":9,"tables":1,"rows":4,"links":29}. Titolo, slug, excerpt, copertina, SEO e relazioni non modificati. Tutti i riferimenti originali conservati; unico testo di link cambiato per precisione. Nessuna nuova fonte inferita. Ricerca scheda Tel Rehov, lemma miele: nessun candidato restituito con le chiavi usate; ciò non prova assenza nel catalogo. Mantenere link PMC originale e citazione; studio primario e testi rabbinici non ricollazionati in questo lotto. Verificati singolarmente i collegamenti Lv 23:40, Ne 8:15 e quattro hub proposti; non tutti i link originali. Fonti e riserve A1–A8/BIB-R05 immutate. Non aggiungere TOC manuale prima di verificare TOC tema; responsive già predisposto ma non collaudato in browser reale per queste pagine. Nessuna certezza globale aggiunta.

## Gate applicativo
Richiede approvazione distinta delle proposte e strumento di scrittura esplicitamente autorizzato; backup aggiornato, nuova verifica versione/contenuto e snapshot, diff e rollback puntuale. Verificare renderer e link, 320/390/720/1024/1440, fallback senza JS, accessibilità tastiera, canonical, H1. Nessuna chiamata WPVibe, tema o nuove immagini. Nessuna modifica CPT/relazioni. B03-L03 cereali/legumi, spezie/resine e fruttiferi solo dopo approvazione passaggio; non chiudere B03.
