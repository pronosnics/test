# Fase B — SEO bibliografico L02: verifica documentale interna (04/12/2026)

Ripresa dal verbale L01 (commit 144667199470b6960246c7dc75564ed3a423c553). Sola lettura WordPress tramite plugin proprietari. Backup UpdraftPlus 03/12 12:02 CET: 5/5 componenti registrati, 76133 s all'interrogazione; non verifica fisica/ripristino. Diagnostics 0.1.2, tema pdb-erbario-biblico-1-1-2, DOM e DNS operativi. Nessuna nuova attestazione diretta della versione del modulo SEO.

## Ricontrollo campionario
7 fonti aggiuntive controllate in questa sessione (#137,8506,8530,8534,8557,8591,8639): tutte 200, canonical unico, index/follow, H1 singolo; #137 e #8506 titoli manuali preservati, quattro fonti con titolo editoriale specifico, #8591 (oltre soglia) ancora generico. Non sommare al totale storico senza deduplicazione. Quattro controlli CPT #129/139/140/141: 200, titolo salvato identico al pubblico, canonical unico e H1 singolo, index/follow. Nessuna certificazione globale o baseline indipendente.

## Sette candidati L01 verificati internamente
Schede integrali, dati bibliografici e titolo pubblico riletti. 7/7 pubblicate, HTTP 200, canonical unico, H1 singolo, index/follow; 7/7 titoli generici. atlas-seo-get: title, description e focus_keyword vuoti per tutti, Yoast attivo; fingerprint dei tre valori 10cf77c6586ab7d0f5b993ba9bd578802466ea7406a4b61bee42fa8ac80ce0de (non fingerprint raw postmeta o contenuto). Proposte non approvate, nessuna scrittura.

| ID | Titolo HTML attuale | Proposta | Caratteri | Nota |
|---|---|---|---:|---|
| 1086 | Moldenke e Duke \| Bibliografia biblica | Moldenke e Duke — Cicoria comune, semi e merorim, pp. 74–75 e 100–104 | 69 | Pagine e lemma conservati; interpretazione storica plurale, non identificazione esclusiva. |
| 3063 | Kew POWO 2026 \| Bibliografia biblica | Kew POWO 2026 — Salix mucronata Thunb.: nome accettato e areale | 63 | Conserva autorità e status; numero sinonimi e limiti geografici restano nella scheda. |
| 3429 | EFSA 2018 \| Bibliografia biblica | EFSA 2018 — Derivati idrossiantracenici negli alimenti: sicurezza | 65 | Non estendere il giudizio agli usi medicinali EMA; DOI 10.2903/j.efsa.2018.5090. |
| 4334 | Lawrence 2004 \| Bibliografia biblica | Lawrence 2004 — Bĕrôš: incoerenze traduttive, Bible Translator 55(1) | 68 | Fascicolo e lemma conservati; metadati bibliografici incompleti e PDF non riaperto in questo lotto. |
| 6203 | Murukarthick Jayakodi et al. (2023) \| Bibliografia biblica | Jayakodi et al. (2023) — Genoma diploide e variabilità della fava | 65 | Titolo originale e DOI 10.1038/s41586-023-05791-5 preservati nel record. |
| 7488 | Haidari et al. (2020) \| Bibliografia biblica | Haidari 2020 — Aneto in polvere: trial randomizzato, diabete tipo 2 | 67 | Foglie essiccate in polvere, non olio essenziale; nessuna promessa terapeutica. |
| 9113 | Thippeswamy et al. (2011) \| Bibliografia biblica | Thippeswamy 2011 — Nymphaea alba e coordinazione motoria nei topi | 65 | Mantiene specie e modello animale; identità tassonomica e limiti sperimentali riservati. |

## Sei descrizioni ellittiche, verificate su HTML e testo integrale
| ID | Proposta non applicata | Nota |
|---|---|---|
| 3063 | Scheda POWO di Salix mucronata Thunb.: nome accettato, sinonimi e areale nativo; la lista Kew consultata non include la Palestina. | Negazione interrotta: priorità alta; affermazione riferita alla consultazione archiviata, non verifica POWO aggiornata. |
| 4334 | Lawrence (2004) analizza le traduzioni di Bĕrôš e discute i limiti dell’identificazione del termine biblico con una sola specie moderna. | Metadati incompleti: nuova verifica PDF prima dell'approvazione. |
| 4079 | Kew POWO: Chrysopogon zizanioides (L.) Roberty, nome accettato, sinonimi e areale nativo dall’India nord-orientale all’Indocina. | Completamento dell'areale dalla scheda. |
| 9927 | Kew POWO: Salvia fruticosa Mill., nome accettato, areale mediterraneo e sinonimo eterotipico Salvia triloba L.f. | Preserva la distinzione sinonimica documentata. |
| 3090 | Kew POWO: Caroxylon inerme, nome accettato, sinonimi e distribuzione nativa, secondo la consultazione riportata nella scheda. | Nessun elenco geografico parziale; non risolve il titolo generico. |
| 4233 | BrassiBase: Zilla spinosa e taxa infraspecifici. Confronto di nomi storici e status nomenclaturali, senza presumere sinonimie universali. | Mantiene il limite tassonomico. |

#3063 descrizione HTML termina con «but NOT…»; scheda integrale indica che la Palestina non compare nella lista Kew consultata. #4334 termina dopo l'introduzione ai lessici/traduzioni; #4079 dopo India; #9927 dopo autore del sinonimo; #3090 dopo Iran; #4233 dopo altre. Non inferire nuove affermazioni da stringhe troncate. I sei suggerimenti sono sintesi editoriali interne, non rilettura indipendente delle pubblicazioni. Verifica collisioni globale, raw fingerprint, fonti originarie (priorità #4334 e #3063), descrizioni e backup nuovo prima di un eventuale gate di scrittura esplicitamente autorizzato. Cache CDN/browser, schema/social integrali e audit globale non certificati. Nessuna purga, nessuna modifica WordPress, WPVibe, immagine. Tutte le riserve A/B e L01 mantenute, incluse BIB-R05, orfane #1056–1059, bozze, Capua, BIB-SEO-R01/R02, SEO-R01, FIL-R01–03.
