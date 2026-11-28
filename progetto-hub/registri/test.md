# Verifiche

## Lotto 2 — 28 novembre 2026, ripresa da Work

- `pdb/atlas-health`: plugin 0.2.14 attivo, cinque CPT pubblicati dal modello. `pdb/list-templates`: Erbario Biblico, slug piante-della-bibbia-theme, template default/editorial/fullwidth/landing.
- `pdb/get-settings`: titolo hero "Le piante della Bibbia", descrizione breve, CTA "Esplora le piante", accenti #42634a e #ae8650.
- `ewpa/get-menu` #3: sette voci, sei radici e Metodo e fonti (#2036) figlio di Fonti (#257). Nessun menu footer assegnato.
- `ewpa/get-page`: #131, #778, #2035 tutte pubblicate; contenuto, permalink e metadati letti. Audit specializzato atlas-public-audit non accetta queste pagine standard (Scheda pubblica non disponibile).
- HTTP anonimo: homepage e sitemap non accessibili al browser di ricerca; sitemap via MCP fallisce con cURL 56 CONNECT tunnel 403. Non equivale a indisponibilità universale del sito.
- Campione #8677 Salvia palaestina: atlas-public-audit auto ripiega sul main locale autenticato. H1 1, immagini 4 tutte con ALT e srcset, 22 link di cui 15 interni, sei sezioni con ancore, zero marcatori editoriali rilevati e zero warning. Non certifica head pubblico, CSS, JS, link remoti o rendering mobile; nessuna verifica scientifica aggiuntiva.
- Ancora aperti: sorgenti tema attivo vs pacchetto, ricerca per query e filtri, visualizzazione reale su desktop/mobile, sitemap/canonical pubblici, benchmark, misure prestazionali. Nessuna scrittura WordPress.

Prossimo test: confronto sorgenti, verifica degli URL di ricerca da browser e degli archivi, quindi prototipo isolato con rollback.

## Lotto 3 — verifiche prototipo e sito
WPVibe get_page_html: homepage bozza .pdbh renderizzata con H1, form atlas_q, atlas_area=all, tre tavole, sei contatori (243 botaniche, 363 citazioni, 189 nomi, 198 medicinali, 2057 fonti, 70 famiglie con schede), sei ingressi, due percorsi esistenti, quattro piante dinamiche. Head bozza contiene assets/home-atlas.css?ver=1.1.0-draft1 e canonical homepage. Query HTTP del sito tramite WPVibe /atlante/?atlas_q=Olea%20europaea&atlas_area=pdb_plant, selettore #contenuto: campo valorizzato, risultati per Olea europaea, scheda #129 presente. Sito live H1 invariato. La lettura anonima tramite web e sitemap ancora bloccata; WPVibe DOM accessibile, non equivale a screenshot o misure performance. Non testati invio form da preview (token può perdersi su GET), altri filtri, tastiera, viewport o asset HTTP. PHP accettato da write_file. Nessun contenuto WP modificato.

## Lotto 4 — 28 novembre 2026
DOM anteprima: header e footer presenti, menu #3 e collegamenti alle cinque aree, form atlas_q, collegamenti #percorsi, #approfondimenti, #il-progetto, pagine #778/#2035; foglio editorial-shell.css presente nel head. Non verificati screenshot, tastiera, invio form, viewport o regressione su tutti i CPT.

## Lotto 5 — 28 novembre 2026
Rendering WPVibe della bozza: .pdbh-library 6 link (quattro fonti, bibliografia, metodo), .pdbh-stats 6 link, .pdbh-grid 6 SVG/6 link, .pdbh-featured 4 link. PHP e CSS scritti senza errore. I link sono presenti nel DOM, non tutti testati singolarmente. Screenshot precedente è verifica desktop della revisione precedente, non di questa. Mobile e contrasto effettivo ancora da controllare. Quota WPVibe segnalata 82/100 prima del salvataggio dei sorgenti.

## Lotto 6 — 28 novembre 2026
Rilettura MCP #8767: draft e slug corretti; Yoast aggiornato con esito positivo (titolo, description, CollectionPage). Tentativo anteprima anonima della pagina draft restituisce 404: rendering effettivo del template hub non verificato. Modulo PHP: php -l OK; otto test con stub WordPress OK (normalizzazione/deduplica, cap, tipi/stati, esclusione protetti e duplicati, registrazione shortcode, nonce, rifiuto ID non pubblicato, salvataggio). ZIP test integrità OK, git blob locale bbf287329f6cc71a130189bce7fa4baafcfa36ff uguale al sorgente GitHub. Test integrazione WP, UI metabox, input malformato, errori salvataggio e associazioni inverse restano aperti.

## Lotto 7 — 28 novembre 2026
Rilettura API #778 pubblicata, identità e URL invariati, contenuto uguale alla revisione GitHub, 7 righe e 6 H2 bilanciati, indicazione obsoleta eliminata, SEO preesistente conservata. Tutte le 12 destinazioni indicate nel registro collegamenti sono pubblicate e URL confrontati; nessun controllo HTTP indipendente in questa sessione.

## Lotto 8 — 28 novembre 2026
Rilettura #8770: draft, slug confermato, HTML identico al sorgente GitHub (8852 caratteri), 8 H2 aperti/chiusi, 4 righe tabella, 24 URL distinti. Yoast get-post-seo-data conferma titolo e descrizione; get-content manager non li espone. Nessuna tavola in evidenza (0), nessun rendering pubblico o mobile verificato.

## Lotto 9 — 28 novembre 2026
Rilettura #8771 draft, HTML identico GitHub 9637 caratteri, 8 H2 bilanciati, 7 righe tabella, 33 URL distinti, Yoast dedicato conferma titolo e descrizione. Featured media 0; rendering non verificato.

## Lotto 10 — 28 novembre 2026
Rilettura #8772 draft, HTML identico GitHub 10867 caratteri, 9 H2 aperti/chiusi, 3 tabelle con 8/7/11 righe, 36 URL distinti, Yoast dedicato conferma title/description. Featured media 0; rendering non verificato.

## Lotto 11 — 28 novembre 2026
Rilettura #8773 draft, HTML identico GitHub 10762 caratteri, 9 H2 aperti/chiusi, 3 tabelle 5/6/4 righe, 32 URL interni, Yoast dedicato conferma title/description. Featured media 0; rendering non verificato.

## Lotto 12 — 28 novembre 2026
Rilettura #8774 draft, HTML identico GitHub 12343 caratteri, 7 H2 bilanciati, quattro tabelle 6/7/8/5 righe, 35 URL distinti; Yoast dedicato conferma title/description. Featured media 0, rendering non verificato.

## Lotto 13 — 28 novembre 2026
Rilettura #8775 draft, HTML identico GitHub 11522 caratteri, 7 H2 bilanciati, quattro tabelle 11/9/7/5 righe, 40 URL distinti; 18 lang=he e dir=rtl, 14 lang=grc; Yoast dedicato conferma title/description. Featured media 0, rendering e ricerca effettiva non verificati in questo lotto.

## Lotto 14 — 28 novembre 2026
Rilettura #8776 draft, HTML identico GitHub 9789 caratteri, 8 H2 bilanciati, 3 tabelle 4/5/7 righe, 28 URL distinti; Yoast dedicato conferma title/description. Featured media 0, rendering non verificato.

## Lotto 15A — 28 novembre 2026
DOM homepage bozza 32239 caratteri: sezione percorsi, sette specie, nessun link a Sukkot/cereali draft, sezione famiglie e contatore 70; URL famiglie presenti, non test HTTP. PHP 8.4.24 lint OK su copia con hash Git identico 62c3b556; 15 test simulati OK. Indice rilettura API identica; 10 destinazioni campionate corrispondenti. Footer modificato dopo verifica DOM. Plugin non installato, diagnostica reale e risoluzione completa non effettuate.

## Lotto 15B — 28 novembre 2026
ZIP pdb-hub-0.2.0.zip, 7640 byte, SHA256 09bd326b019888340cbcca3082586e49794b7a7fca30f468dc37cb290a9f46f3, 3 file byte-identici ai blob GitHub (PHP 62c3b556, JSON 1f5bed2f, CSS e8a3e652). Lint PHP e 15 test fixture superati. Test simulazione matrice completa: stati attuali soltanto #778 visibile, 167 membri verificati senza esposizione draft; stati simulati pubblicati 8 card, 189 forward/189 reverse, 8 template. Primo tentativo test completo aveva stub get_post_status mancante, corretto stub, nessuna modifica al modulo. Audit HTTP #5750 ancora cURL 56 CONNECT 403; main locale autenticato verificato, H1 unico, 2 immagini con alt, nessuna nota rilevata. Non installato su WP.

## Lotto 15C.1 — 28 novembre 2026
Lotto 15C.1 — attivazione confermata da ewpa/get-active-plugins: pdb-hub 0.2.0 e pdb-atlante 0.2.14 attivi. Atlas-health positivo. Inventario pagine: #778, #131, #2035 pubblicate, #8767 e #8770–8776 draft. Audit #129: main locale autenticato completo, H1 unico, nessuna nota rilevata; HTTP anonimo cURL 56 CONNECT 403; nessun rimando hub nel main locale (il footer della bozza non fa parte del renderer locale). Accesso web anonimo home e #778 non disponibile. WPVibe 100/100, 1 reset non speso. Diagnostica Strumenti > Percorsi Atlante richiede accesso amministrativo da browser, non esposta via MCP proprietario. Non certificato il collaudo del modulo nel frontend.

## Lotto 15C.2 — 28 novembre 2026
Lotto 15C.2 — screenshot amministrativo fornito dall'utente, 28/11/2026 ore 17:01:25 (nome del file): Strumenti > Percorsi Atlante. Tutti gli 8 hub risolti: #778 15/15 publish; #8770 15/15, #8771 26/26, #8772 33/33, #8773 25/25, #8774 26/26, #8775 32/32, #8776 17/17, tutti draft. Totale 189/189, nessuna destinazione mancante segnalata. Collaudo reale risoluzione WordPress positivo; non equivale a test HTTP, rendering frontend, shortcode indice o rimandi inversi effettivi.

## 15E.1 — test locali layout hub
5/5 fixture PHP: hub con cover, indice senza cover, pagina protetta senza cover, pagina senza immagine, link indice pubblico. Lint hub.php OK. 12/12 verifiche Chromium per hub e indice a sei viewport (320,390,600,768,1024,1440 px): griglia attesa, nessun overflow globale, immagini caricate. Screenshot osservati desktop e mobile. CSS e PHP del template byte-identici ai blob Git indicati nel registro tema. Fixture sintetica, non test WordPress, non include tema base, shortcode effettivo, menu/header/footer, interazioni tastiera o audit prestazioni. Quota WPVibe esaurita: sincronizzazione, collaudo live draft e lint degli altri PHP ancora da fare.

## 15E.2a — PDB Theme Manager 0.1.0
PHP lint OK, 36/36 test con stub WordPress: registrazione sei ability, nessuna ability build, permessi, tema autorizzato, inventario, lettura, path traversal, symlink, hash e drift, proprietà sessione, idempotenza, staging non modifica live, approvazione stantia, policy file, clone separato, asset preservati, tema originale immutato, consumo sessione, abort, scadenza e pulizia. ZIP integrità OK. Test PHP 8.4, non WordPress reale; PHP 8.0 e DB/lock reali, nonce/admin POST, preview, tema clone e impostazioni da collaudare.

## 15E.2d — verifica pacchetto completo
Desktop.zip: 22/22 SHA live dopo normalizzazione CRLF→LF; overlay 8/8 Git blob al checkpoint; 27 file finali, 19/19 lint PHP 8.4.24, ZIP integro. Test sintattico non equivale a collaudo PHP 8.0/WordPress; tema non installato, anteprima e impostazioni pendenti.

## 16A finale — audit trasversale (28/11/2026)

Riletti integralmente via pdb/get-content gli otto corpi e indice #8767; metodologia #2035 e matrice riserve apparati; estratti live #1386/#1383 (gad), #807/#3153 (senape/miswak), #1031/#4117 (legumi). Confrontati frumenti e ploidia, miele/datteri, etrog/Cedrus, Salix/Populus, tappûaḥ, boṭnîm, cumino/nigella, aloe/agar, resine e balsami, senape, mandragora, termini non fitonimici e sicurezza. Due precisazioni puntuali: #8772 riserva Zohary riportata da Duke 2008 pp138–139 sul coriandolo; #8774 Salvadora persica ipotesi storica giudicata improbabile da Grilli Caiola et al., senape nera probabile non esclusiva. Entrambe draft, rilettura esatta e titoli, excerpt, slug, featured, template, SEO esposto da get-content e href invariati; sorgenti sincronizzati e riletti esattamente (commit ebb44f729dd4a79d06fb5f5adf820e794af6544b e b4f7260f5d04f894a9d4b89b3300005a5fd21b66). Nessuna modifica alle monografie/relazioni o pubblicazione. Manifesto riletto e tutte 189/189 associazioni ritrovate negli href correnti per slug normalizzato; 167 destinazioni distinte; copertine 8/8 e stati attesi verificati API. Nessuna nota interna evidente alla lettura; ricerca automatica roadmap/checkpoint/lotto/segnaposto negativa. Fonti e cautele coerenti con audit individuali; non nuova collazione integrale facsimili, non verifica indipendente di ogni attribuzione/DOI, non certificazione clinica. Le riserve degli apparati restano aperte. HTTP anonimo, rendering mobile, backlink universali e SEO pubblico da collaudare. SEO get-content restituisce vuoti sulle bozze, diversamente dal registro: occorre lettura Yoast dedicata in 16B prima di concludere che manchino metadati. Prossimo 16B.

## 16B.1 — 28/11/2026
Yoast 9/9 riletture positive, stati/canonical/robots/schema immutati; GSC tre URL pubblici indicizzati, non live crawl; home breadcrumb errore riferito al 24/11. Sitemap MCP 403 e web non accessibile, da collaudare dopo pubblicazione.

## 16C.1 — 28 novembre 2026
Due crawl OpenSEO reali, 10/10 HTTP 200 per ciascuno, 1 H1/pagina, nessun ALT mancante nel campione; unico warning limite di scansione, non audit completo. Home audit f5f397d9-ac25-450c-81d5-d9dc1a6e4e87: 8/8 Lighthouse; #778 audit c8f8c22d-3b33-4701-9c27-b1b120bfcb94: 10/10 Lighthouse. 8/8 media WebP e ALT verificati via API; didascalie #8782/#8783 non rileggibili con ability disponibile. Confermati menu #3 e tema. Sorgenti e test precedenti non equivalgono a rendering delle otto bozze. Mancano anteprime autenticata/mobile, verifica backup fresco, test manuali e schema corrente. Nessuna pubblicazione anticipata.

## 16C.2a — preflight strutturale (28/11/2026)
Riletti 9 corpi WP: 20 tabelle, 133 righe dati, colonne coerenti, wrapper scroll presenti, tag campionati bilanciati, zero link diretti alle bozze, 0 H1 nel corpo (template genera H1), 18 span he RTL e 14 grc LTR, indice 1 shortcode. Report JSON versionato. 8/8 cover WebP/ALT e metadata varianti verticali verificati; non test rendering/srcset o didascalia prime due. Gate manuali ancora aperti: backup recente completo e anteprime riservate. Nessuna pubblicazione.

## 16D.1 — collaudo pilota (28/11/2026)
Backup screenshot, anteprima utente accettata con riserva tabelle mobile; stato WP post-pubblicazione e corpo invariato verificati. Crawl pubblico 10/10 HTTP 200, #8770 unico H1, immagine ALT e sitemap. Rendering locale #525 H1 1, 4 immagini, 0 ALT mancanti, nessuna nota interna; non contiene backlink Sukkot, contesto local_atlas_main non certifica filtri richiesta pubblica. Verifiche homepage/backlink pubblici e fix responsive restano aperte.

## 16D.2 — collaudo dei tre hub (28/11/2026)
#8771 e #8772 pubblicati, corpo/excerpt/titolo/slug/media e metadati verificati invariati. #8773 scrittura riuscita prima del limite chiamate; rilettura separata, nessuna ripetizione della scrittura, corpo identico al sorgente Git e dimensione preflight, slug e media corretti. Tre crawl pubblici conclusi, 30 fetch HTTP 200 su 30 (URL non necessariamente distinti). Anteprime individuali, rendering mobile delle tabelle, backlink pubblici, card homepage e schema completo non verificati. Riserva mobile del pilota mantenuta.

## 16D.3 — ultimi tre hub (28/11/2026)
#8774/#8775/#8776 pubblicati, rilettura esatta pre/post corpo/excerpt/titolo/slug/media e SEO. Tre crawl: URL principali HTTP 200, H1 unico, 1 immagine con ALT, indicizzabili. #8776 non in sitemap al primo crawl; da ricontrollare. Anteprime individuali, tabelle mobile e backlink pubblici non certificati.

## 16D.4 — indice generale pubblico (28/11/2026)
Preflight 8/8 hub publish, slug manifest e media associati. #8767 pubblicato ultimo, confronto pre/post corpo e SEO positivo. Crawl pubblico 20/20 HTTP 200 include 8 hub, indice e home. Indice 8 immagini, 17 link interni, H1 unico; home 15 immagini e 98 link interni. Non prova puntuale di ciascun link, layout o backlink: QA visiva e DOM ancora aperta. Medicina sitemap verificata al secondo crawl.

## 16E.1–2 — verifica modifiche (28/11/2026)
#2035 rilettura esatta e invarianti titolo/slug/stato/excerpt/media/Yoast. #8772/#8774/#8775 confronto esatto WP/Git prima, inversione modifica identica al corpo precedente, rilettura esatta dopo, ancore 9/7/7, Yoast e altri campi preservati. Interazione details e comportamento scroll nel browser pubblico non ancora collaudati.

## 16E.3 — QA locale CSS (28/11/2026)
Chromium/Playwright su fixture, 5 viewport, 15/15 tabelle contenute; 5/5 indice Enter/ancora; 5/5 focus con tabindex fixture. Report lotto-16e-qa/TEST-RESPONSIVE.md, non sito pubblico. Installazione e collaudo del CSS attivo ancora aperti.

## 16E.4 — verifiche markup e candidato (28/11/2026)
Rilettura 8/8 pagine, wrapper 1/1/1/3/3/4/4/3 = 20, trasformazione inversa esatta, SEO preservato. Candidati 4 file verificati Git. Simulazione JS raggruppamento 70/70, 18 iniziali. Non lint completo o browser live. Tema attivo non modificato. Archivio integrale necessario per pacchetto installabile.

## 16E.5 — rilettura finale pre-pacchetto (28/11/2026)
Report lotto-16e-qa/preflight-live-2026-11-28.json commit 10363885318468e3f176b6c89bbef8c8ab32d057: 9/9 pagine publish, 20/20 wrapper nominati e focusabili, 23/23 link interni con target. Rilettura API, non DOM pubblico. Archivio completo 1.1.0 non presente in runtime; precedente accesso ai byte da Libreria non autorizzato; discovery plugin proprietario conferma solo staging, non export del tema attivo. Non aggirato blocco, non consumato reset WPVibe. Serve allegato ZIP integrale per assemblaggio verificabile; nessun tema modificato.

## 16E.6 — QA pacchetto 1.1.1
19/19 PHP lint, 27 file ZIP CRC OK, 22 byte-identici. Chromium su fixture con CSS assemblati site.css/hub-editorial.css: 15/15 tabelle contenute a 5 viewport, 5/5 interazioni indice e focus. Non prova runtime WordPress o resa pubblica. Verificare menu/logo con nuovo slug.

## 16E.7 — collaudo dopo attivazione
Tema confermato, menu primary #3, dati e plugin conservati. Due crawl 10/10 HTTP 200 ciascuno, URL campionati sovrapposti, tutti H1 unico, indicizzabili e in sitemap. 16/16 Lighthouse completati. Report JSON commit 7739e37deaaabb33d6f45f4b5abaece5df8a109a. Mancano collaudo visivo su dispositivi reali, navigazione interattiva A-Z, tabelle, logo, backlink e ricerca/filtri. Non modificato tema o impostazioni.

## 16E.8 — catalogo e test HTTP dei filtri
#131 aggiornato e riletto esattamente; titolo, stato, slug, media, excerpt e shortcode preservati. Tre crawl da 10 pagine, 30/30 HTTP200 (campioni sovrapposti), URL base e due query rispondono con 569/736/2149 parole e 6/18/0 immagini rispettivamente. Report lotto-16e-qa/catalogo-test-2026-11-28.json commit b25aff30a9685e4fbda5b8f317894489db5853dd. Differenza aggregata non certifica pertinenza delle singole risposte, paginazione, filtri rimanenti o backlink pubblici. Cache oggetti WP pulita per #131, nessun plugin page-cache rilevato; cache server non verificata.

## 16E.9a — completamento test HTTP aree e reperimento plugin (28/11/2026)
Altre tre aree /atlante/?atlas_area=pdb_term, pdb_medicine e pdb_source: tre audit completati 10/10 HTTP200 ciascuno, H1 unico, output aggregati differenti (2803/1975/2754 parole); indicizzabili secondo crawler, non in sitemap. Report lotto-16e-qa/catalogo-test-aree-restanti-2026-11-28.json commit 8435659e6d32ece6377196d36ff39c3399bd97a3. Sommati ai test precedenti, cinque aree raggiungibili, non prova dei singoli risultati/paginazione o canonical. Plugin 0.2.14 reperito nella Libreria come pdb-atlante-0.2.14-riconciliazione-lemmi.zip, 3808775 byte; estrazione raw-file negata (nessun percorso autorizzato). Serve allegato diretto per audit renderer; non aggirato blocco, nessuna modifica al codice o sito.

## 16E.9b — plugin 0.2.15 assemblato
Archivio originale acquisito come allegato. 44 file, 38/43 originali identici; 16/16 lint PHP, 32/32 test fixture, CRC OK. Report [BUILD-ATLANTE-0.2.15](../lotto-16e-qa/BUILD-ATLANTE-0.2.15.md). Nessuna integrazione WP/MySQL verificata o installazione eseguita.

## 16E.9c — collaudo dopo attivazione 0.2.15 (28/11/2026)
Health e plugin attivi confermano 0.2.15, MCP opt-in e sette tavole bundled presenti. Tema 1.1.1. Conteggi CPT invariati 243/363/189/198/2057; 70 famiglie. Coverage attuale con fonti 243/362/174/198/2056: lacune da valutare scientificamente, non prova perdita/creazione di relazioni. Quattro audit pubblici completati 10/10 HTTP200 ciascuno (campioni sovrapposti): catalogo, piante pagina 2, fonti pagina 172, ricerca Olea. Risposte aggregate 6/12/0/12 immagini, H1 unico; ricerca non indicizzabile, catalogo indicizzabile e in sitemap. 8/8 Lighthouse. Report post-attivazione-atlante-0.2.15.json, commit d8083228727b038b639e5291e316ec53e721f654. Mancano verifica semantica risultati/ultima pagina, canonical HTML, DOM backlink, RTL, interazione manuale e confronto completo relazioni. Nessuna ulteriore modifica.

## 16E.10a — pagine finali
Ultime pagine previste di cinque archivi raggiungibili (21/31/16/17/172), query sintetica HTTP200 e isIndexable false. Cinque nuovi crawl completati 50/50 HTTP200. Report COLLAUDO-PAGINAZIONE-0.2.15.md. Mancano verifica DOM del numero e identità dei risultati, messaggio zero risultati, canonical e backlink; test fuori intervallo senza auditId. Nessuna modifica.

## 16E.10b — riconciliazione hub
Report lotto-16e-qa/inventario-destinazioni-hub-finale.json commit dc08b0ba32c70364dd38f15e0b0b04518cdba185. Prima lettura parziale per cap effettivo 50 API, poi completate tutte 5 pagine: 243/243 piante e 72/72 associazioni botaniche; 189/189 href per 8 hub. Tentativo inventario altri CPT respinto, non sono link rotti. Restano diagnostica risoluzione pubblica di tutti i tipi, DOM backlink, visiva mobile.

## 16E.10c — Diagnostica amministrativa finale
Screenshot fornito dall'utente nella chat, 28/11/2026, 1000120108.jpg: otto hub in stato publish, risoluzione destinazioni 15/15, 15/15, 26/26, 33/33, 25/25, 26/26, 32/32, 17/17 = 189/189. Nessuna destinazione mancante segnalata. Chiusa riserva di risoluzione del manifesto per tutti i CPT; non equivale a verifica HTTP individuale o backlink nel DOM pubblico. Nessuna modifica a contenuti o relazioni. Avviso aggiornamento WordPress visibile: rinviato a manutenzione separata, non aggiornato contestualmente al collaudo.

## 16E.11 — navigazione e backlink
Fixture locale con esatto blocco PHP e CSS tema ZIP 1.1.1, 70 nomi live già enumerati (URL/conteggi simulati), 5 viewport, 18 gruppi, 90/90 attivazioni tastiera, controlli >=44 px, nessun overflow globale. Sorgente footer verifica generazione backlink fuori main, template single e override tavole chiamano footer. HTTP MCP tre campioni 403 tunnel, non prova di errore pagina. Test visivo reale e schema live aperti; report COLLAUDO-16E11-2026-11-28.md.

## 16F.1 — test restyling
20 tabelle WP/133 righe/420 celle strutturalmente compatibili. Chromium fixture 140/140 a 7 viewport, markup e href preservati, 420 label, albero AX con ruoli table/columnheader/cell, fallback no-JS/complesso; PHP 19/19, JS syntax e CRC OK. Non live WP, Safari o screen reader. Utente confermava tre test visivi della 1.1.1, non ancora della 1.1.2.

## 16F.2 — Collaudo pubblico dopo attivazione
Nove pagine publish, copertine originali, 20/20 wrapper focusabili, 133 righe e 420 celle. Conteggi CPT 243/363/189/198/2057 invariati, 289 media, 11 pagine. Audit 0b27b9d4-d009-43de-b927-ad0b170a3117 e 19001910-5aee-44aa-981d-45de771409e0: 20/20 HTTP200 (campioni sovrapposti), H1 unico, zero ALT mancanti, tutte campionate indicizzabili e in sitemap. 12/12 Lighthouse. Report post-attivazione-1.1.2.json commit e3d1eb56965b08503cbf76653afa10b46881f373. Non ispezione DOM delle nuove card o verifica Safari/lettori schermo. Richiesta conferma visiva Sukkot e Nomi antichi.

## 16F.3 — Conferma utente
Screenshot reale su smartphone del percorso Nomi e lingue antiche conferma visualizzazione a card e leggibilità delle scritture antiche nel campione. Design accettato dall'utente. Non estendere il risultato a tutti i browser o a un collaudo visivo desktop della 1.1.2. Nessuna modifica al sito.
