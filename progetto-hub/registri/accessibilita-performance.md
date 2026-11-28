# Accessibilità e prestazioni

Acquisire misure di laboratorio su viewport reali.

## Lotto 3
CSS homepage isolato, breakpoint 850/480px, focus visibile, form con label esplicita, immagini con srcset e alt vuoto quando ridondanti rispetto a testo del link, lazy loading sotto hero, nessuna libreria JS o font esterno aggiunti. Verifica DOM effettuata, non misure reali CWV, contrasto calcolato, zoom, navigazione tastiera o screenshot. Ottimizzare attributo sizes per tavole hero e card; test con viewport reali prima di pubblicare.

## Lotto 4 — 28 novembre 2026
Aggiunto tabindex=-1 al target skip link, label ricerca, menu mobile details, focus visibile, CSS responsive 1020/600px; verifica effettiva da completare.

## Lotto 5 — 28 novembre 2026
Icone SVG decorative aria-hidden, link contatori espliciti, immagini hero con sizes responsive, nessuna libreria aggiuntiva. Focus preesistente conservato. Verifica visiva reale della nuova revisione, tastiera e performance non completate.

## 16C.1 — 28 novembre 2026
OpenSEO audit f5f397d9-ac25-450c-81d5-d9dc1a6e4e87 (home) e c8f8c22d-3b33-4701-9c27-b1b120bfcb94 (#778), entrambi completati. Home desktop/mobile: Performance 100/92, Accessibilità 97/96, SEO 100/100, LCP 404/1830 ms, CLS 0/0. #778 desktop/mobile: 100/90, 97/96, 100/100, LCP 664/1954 ms, CLS 0/0. Misure laboratorio, non CWV sul campo; INP non disponibile. Mobile archivio nomi LCP 4864 ms, scheda agmon 4545 ms. Rilevati mismatch nome visibile/accessibile sei contatori e contrasto banner Iubenda (2 nodi). Stime Lighthouse home: immagini 105 KiB, cache 196 KiB, JS inutilizzato 277 KiB; non risparmi misurati. Patch contatori proposta separatamente, non applicata. Non alterato consenso. Test manuali smartphone, tastiera, zoom, RTL, scroll tabelle e anteprime draft ancora pendenti.

## 16C.2a — preflight accessibilità (28/11/2026)
286/289 immagini con ALT, mancanti #522/#69/#27 fuori hub. 8/8 cover con ALT e metadata 1024×1536, varianti 320×480, 768×1152, 960×1440. Sorgente completo candidato front-page-accessibilita.php riletto, due sole righe modificate e reversibilità esatta, 7/7 fixture espressioni isolate PHP 8.4.24 e lint fixture OK; non lint integrale né distribuzione. Test visivi, tastiera, zoom, RTL e contrasto Iubenda pendenti.

## 16D.1 — riserva mobile tabelle (28/11/2026)
L'utente ha accettato anteprima Sukkot ma riferisce tabella non completamente responsive. Correzione trasversale da isolare nel CSS del template comune: contenimento overflow, leggibilità, scroll orizzontale accessibile, test smartphone/tablet/desktop. Nessuna correzione dichiarata applicata; nessun cambiamento ai dati scientifici. Patch contatori resta non distribuita.

## 16E.3 — candidato tabelle responsive (28/11/2026)
CSS circoscritto a .pdbhub e indici interni, file lotto-16e-qa/pdb-hub-responsive.css e TEST-RESPONSIVE.md. Chromium locale con fixture 2/3/4 colonne e RTL: 15/15 tabelle entro viewport a 320/390/600/768/1280 px, overflow confinato allo scroll wrapper; 5/5 apertura indice Enter e navigazione ancora. Focus wrapper 5/5 con tabindex nella fixture, non ancora nel markup live. Test iniziale a 600px aveva assert eccessivo per 3 colonne già contenute; corretto test, non CSS. Non installato né testato sul tema completo attivo. Prossimo: markup accessibile tabelle, normale distribuzione CSS insieme a patch contatori, collaudo reale.

## 16E.4 — wrapper accessibili e directory famiglie (28/11/2026)
20/20 tabelle su otto hub aggiornate live con region, etichetta derivata dal titolo di sezione, tabindex 0; trasformazione inversa identica al corpo precedente, rilettura WP, SEO e altri campi preservati. Snapshot Git per ogni pagina, per #778 copia dopo; sorgente storico Sukkot differisce per formattazione dal live, conservati prima/dopo separati. CSS candidato non distribuito. Directory alfabetica dinamica candidata: simulazione su 70 famiglie live 70 ID distinti/70 raggruppati in 18 iniziali, zero fallback. Non rendering PHP reale né certificazione accessibilità.

## 16E.7 — Lighthouse pubblico post-attivazione
Due audit d0487d7d-bb26-488d-aa1f-a155bbeefe48 e 2ee8e24c-654c-43fb-b410-510b0502334e, 16/16 misurazioni (4 URL distinti su 2 dispositivi, ripetute). Home desktop P100 A97 SEO100, mobile P89–94 A96 SEO100, LCP 1830–2403 ms, CLS0. Indice P99–100/91–95, A97/96, SEO100, mobile LCP1200–1711 ms CLS0. Fruttiferi P100/94, A97/97, SEO100, mobile LCP1505–1952 ms CLS0. Atlante P97–98/76–78, mobile LCP4340–5163 ms, CLS0 mobile/0.0984 desktop. Mismatch label contatori non segnalato negli audit home; resta contrasto 2 nodi banner Iubenda, non modificato. INP non disponibile. Stime home mobile 279 KiB JS inutilizzato, 149 KiB cache, 84 KiB immagini, non risparmi reali. Verifica visiva/interattiva tabelle, famiglie, logo, backlink aperta. Non certificazione WCAG.

## 16E.8 — diagnosi catalogo mobile
Lighthouse audit 2ee8e24c-654c-43fb-b410-510b0502334e, /atlante/ mobile P76, LCP5163 ms: stime 279 KiB JS inutilizzato (Analytics/Iubenda fra risorse principali), 168 KiB cache, 96 KiB immagini, 11 KiB CSS, script atlas-home-compact.js e CSS tra richieste bloccanti. Non sono risparmi effettivi. Priorità: verificare immagini responsive, dimensioni renderizzate, strategia cache e caricamento script compatibile con consenso. Nessuna disattivazione servizi, nessuna modifica plugin/tema/immagini. Per intervenire nel renderer acquisire sorgente esatto pdb-atlante 0.2.14.

## 16E.9b — candidato catalogo
Paginazione 12 card, caricamento dei soli oggetti correnti, anteprima sei post completi, sizes e decoding async sulle immagini catalogo. Non quantificati risparmi o prestazioni live. Nessuna modifica a servizi consenso/Analytics, tavole o tema.

## 16E.9c — prestazioni dopo 0.2.15
Audit ca984a30-2f96-4cce-a230-ea27d356172c completato. Catalogo desktop P98 A97 SEO100 LCP487ms CLS0.0984; mobile P83 A96 SEO100 LCP4280ms CLS0 (prima P76–78 LCP4340–5163ms, confronto misure di laboratorio non prova causale). Home P100/94; indice P100/97; fruttiferi P100/90. 8 misure concluse, INP non disponibile. LCP mobile catalogo resta >4s: ulteriore diagnosi dimensioni immagini e script/consenso/cache, non disattivare Iubenda o Analytics. QA visivo ancora aperto.

## 16E.10a — LCP residuo
Rilettura Lighthouse /atlante/ mobile P83 LCP4280ms, stime 279 KiB JS, 237 KiB cache, 146 KiB immagini, 11 KiB CSS. Contrasto Iubenda residuo. Risparmi stimati non misurati; prossimo audit immagini responsive e cache, non alterare servizi consenso/Analytics.

## 16F.2 — Lighthouse tema 1.1.2
Home desktop 100 mobile 91–93, indice desktop 100 mobile 91–96, Sukkot desktop 99 mobile 92, Nomi antichi desktop 100 mobile 95. Accessibilità hub Sukkot e Nomi antichi 97/97, SEO e best practices 100 per tutti i campioni, CLS 0 in tutti i 12 test; LCP mobile Sukkot 1355 ms, Nomi 1965 ms. Resta contrasto Iubenda 2 elementi, nessun altro problema accessibilità segnalato nei due audit mobile hub; non certificazione WCAG. Nessun aggiornamento servizi consenso o core.
