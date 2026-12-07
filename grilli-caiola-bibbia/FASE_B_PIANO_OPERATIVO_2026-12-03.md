# Fase B — Piano operativo, 03/12/2026
Autorizzazione esplicita: pianificazione B e sola istruttoria B01-L01; B02–B08 non avviati. A1–A8 chiuse con riserve, non riaprire audit. Piano del 02/12 nella roadmap apparati preservato. Sequenza proposta B01→B02→B03→B04→B05→B06→B07→B08, modificabile solo con approvazione; prerequisito trasversale: compatibilità strumenti tema e HTTP anonimo.
## Baseline documentale G04
3758 record, 3756 pubblicati, 2 bozze; 261 piante, 390 passi, 251 lemmi, 218 medicine, 2636 fonti pubblicate; 8661 relazioni: 7411 bibliografiche, 500 passo–lemma, 750 identificazioni (118 consolidate, 117 probabili, 515 controverse); 466 #775. Non nuovo censimento live.
## Sottolotti e accettazione
| Lotto | Priorità | Sottolotti in sequenza | Accettazione |
|---|---|---|---|
| B01 | Urgente | L01 istruttoria/inventario; L02 diagnostica HTTP/menu/sitemap/redirect e compatibilità in sola lettura; L03 proposta; L04 applicazione autorizzata; L05 collaudo | Nessun 404 interno sui percorsi verificati, nessun ciclo/catena evitabile, URL finali coerenti, evidenza HTTP |
| B02 | Molto alta | L01 requisiti/schema/indici; L02 ricerca botanica/lessicale/biblica; L03 filtri combinati; L04 interfaccia/paginazione/URL; L05 collaudo | Risultati deduplicati, query parametrizzate, paginazione e reset; nome comune/scientifico/sinonimi documentati, script ebraico/greco, traslitterazione, Strong pertinente, riferimento biblico; famiglia/Testamento/libro/certezza/tipologia/uso solo se documentati; combinazioni sulla stessa relazione, null e alternative preservati; casi di test negativi e positivi |
| B03 | Alta | L01 modello #8773; L02 #778/#8770; L03 #8771/#8772/#8773; L04 #8774/#8775/#8776; L05 #8767 e #2035 | Introduzione critica, specie/lemmi/passi/certezza, alternative, fonti, percorsi reciproci; tabelle mobile senza scorrimento orizzontale, copertine esistenti |
| B04 | Alta | L01 compatibilità tema; L02 gerarchia; L03 staging; L04 applicazione/collaudo | Ricerca prominente, accessi alle cinque aree, hub, famiglie e fonti, contatori verificati, responsive e identità preservata |
| B05 | Alta | L01 raccordo BIB-R05/#775; L02 struttura capitoli/localizzatori; L03 relazioni esistenti; L04 Zohary/Duke/Moldenke/Dafni–Böck; L05 collaudo | Fonti dirette/indirette, 466 collegamenti baseline, riserve e localizzatori, no duplicazione BIB-R05 o riproduzione estesa del volume |
| B06 | Alta | L01 mappa relazioni; L02 piante/lemmi/passi; L03 medicina/fonti; L04 test bidirezionali | Navigazione solo su relazioni documentate; alternative e certezza relazione-specifica, non globale |
| B07 | Media | L01 canonical/sitemap/SEO; L02 accessibilità/tastiera; L03 mobile/tabelle; L04 prestazioni/cache/regressioni | Verifica HTTP/head/browser, H1, ALT, contrasto/focus, breadcrumb, schema coerente, controllo indicizzazione filtri e misure comparabili prima/dopo |
| B08 | Finale | L01 baseline; L02 end-to-end; L03 registri; L04 verbale/approvazione | Nessuna variazione scientifica non autorizzata; verifiche e riserve esplicite, approvazione conclusiva |
## Gate e rollback
Ogni sottolotto richiede autorizzazione distinta; prima di scrivere: backup recente e limiti espliciti, schema/health, assenza pending, snapshot contenuti/versioni/fingerprint e file/redirect coinvolti, diff e piano rollback. Bloccare conflitti, dati scientifici toccati o strumenti incompatibili. Correzioni link: ripristino puntuale contenuto/menu/file/regole precedenti, no ripristino DB globale salvo necessità e autorizzazione. Staging tema: nessuna attivazione automatica; rollback versione precedente verificata. Dopo: readback, diff, renderer e HTTP separati, regressione mobile/browser ove disponibile, journal/matrice/roadmap GitHub con confronto integrale, nuova approvazione. Nessuna nota interna visibile.
## Vincoli
Matrice scientifica intatta, tutti i capitoli 1–10/R04 e riserve G04 conservati; #1056–1059 bloccate, #1055/#4108 separate, #5599/#3415 bozze, BIB-R05 non avviato, Capua esclusa. No 100% forzato; no modifica autonoma a CPT o relazioni, no WPVibe, no immagine, no update/installazione/preview/scrittura tema durante L01. Uso esclusivo plugin proprietario e GitHub. L02 soltanto previa approvazione.


### 06/12/2026 — REV-01-L34u
- [Verbale L34u](FASE_B_REV01_L34u_2026-12-06.md), commit 2a8611721d0848aad2eee547fbdc8f4c1a734b93. Applicazione autorizzata: 11 record #2753 #2754 #2755 #2773 #2801 #2802 #2803 #2820 #2821 #2822 #2823 aggiornati, +11 DOI univoci su 2637 fonti, 43 metadati e due titoli editoriali corretti, relazioni identiche 20/20, doppia rilettura e impronte Yoast 11/11, HTTP anonimo 200 e DOI/canonical coerenti 11/11. Snapshot privati prima/dopo, repository con punto finale. Backup recente secondo metadati, file fisici/ripristino non verificati. Totale atteso 1002 DOI compilati, non nuovo censimento globale. Riserve SICI, #2009, documentazione storica e gruppi di duplicati mantenute. L34u chiuso con riserve pregresse, L34v dopo #2823 previa riconciliazione inventario.


### 06/12/2026 — REV-01-L34v (verifica)
- [Verbale L34v](FASE_B_REV01_L34v_2026-12-06.md), commit faa7024af2a853451e3914df214c3dfc28206f8a. 60 record acquisiti dopo #2823 fino a #3023, 20 candidati isolati; otto esaminati, sette DOI assenti e URL univoci su tutte le 2637 fonti, controllo titolo originale esatto. Riserva Hansen #2424/#2870/#4035 (15+2+0 relazioni) mantenuta senza modifiche. Nessuna scrittura WP. Autori residui, preflight backup/snapshot e applicazione autorizzata dei sette candidati; poi altri 12 candidati dopo #2899. Riserve pregresse mantenute.


### 06/12/2026 — REV-01-L34v (applicazione)
- [Verbale L34v](FASE_B_REV01_L34v_2026-12-06.md), commit 09570173a06860c3fdc339e672f2e121876a9942. 7 fonti aggiornate (#2861 #2862 #2873 #2874 #2875 #2898 #2899), 25 campi meta, 7 DOI univoci su 2637 fonti, relazioni identiche 11/11, doppia rilettura e impronte Yoast 7/7, HTTP 200 e DOI/canonical coerenti 7/7. Snapshot privati prima/dopo; backup da metadati, nessun ripristino. Autori residui #2861 #2874 #2898 #2899; Hansen #2424/#2870/#4035 (17 relazioni) invariato. Totale atteso DOI 1009, non censimento globale. Integrazione conclusa con riserve; prossimi 12 candidati dopo #2899, riserve pregresse mantenute.


### 06/12/2026 — REV-01-L34w (verifica)
- [Verbale L34w](FASE_B_REV01_L34w_2026-12-06.md), commit 65475c873a5691d09ac19836eceda2e310d74e28. 70 record acquisiti dopo #2899, 12 fonti esaminate fino a #3004, 12 DOI mancanti e URL univoci su 2637 fonti, controllo titoli originali esatti. #2983 DOI verificato presso editore; #3004 anno corretto 2014, distinta versione Spine. Autori #2958/#3003 da riconciliare prima di scrivere. Nessuna scrittura WP. Riserve mantenute; prossimo preflight e applicazione autorizzata, poi dopo #3004.


### 06/12/2026 — REV-01-L34w (applicazione)
- [Verbale L34w](FASE_B_REV01_L34w_2026-12-06.md), commit 1c040255d77a067ba8d842b2720714c76f8c93d7. 12 fonti aggiornate (#2900 #2901 #2931 #2932 #2933 #2934 #2958 #2959 #2982 #2983 #3003 #3004), 48 campi, 13 scritture, 12 DOI univoci su 2637 fonti, relazioni identiche 37/37, doppia rilettura e impronte Yoast 12/12, HTTP 200 e DOI/canonical coerenti 12/12. Snapshot privati prima/dopo; backup da metadati, nessun ripristino. Autori completati e verificati; anno bibliografico #3004 2014, titolo editoriale preesistente conservato. Totale atteso DOI 1021, non censimento globale. Integrazione conclusa; L34x dopo #3004, riserve pregresse mantenute.


### 06/12/2026 — REV-01-L34x (verifica)
- [Verbale L34x](FASE_B_REV01_L34x_2026-12-06.md), commit d2ae7e059834e5c7a174ed1fe312dc5317c5f63f. 60 record acquisiti dopo #3004 fino a #3169, sei fonti esaminate (#3026 #3144 #3145 #3148 #3149 #3150). Sei DOI assenti e URL univoci su tutte le 2637 fonti, controllo titoli originali esatti. #3148 attribuzione corretta a Journal of Herbal Medicine; #3144 metanalisi multispecie; #3145 grafia di un autore da riconciliare. Accessi diretti parzialmente limitati, riscontri indicizzati/editoriali e istituzionali. Nessuna scrittura WP. Riserve mantenute; prossimo preflight e applicazione autorizzata, poi L34y dopo #3150. Totale atteso DOI invariato 1021.


### 06/12/2026 — REV-01-L34x (applicazione)
- [Verbale L34x](FASE_B_REV01_L34x_2026-12-06.md), commit 1d0abc9116ebad8876d46a929769027519da69c0. Sei fonti aggiornate (#3026 #3144 #3145 #3148 #3149 #3150), 24 campi, sei DOI univoci su 2637 fonti, relazioni identiche 12/12, doppia rilettura e impronte Yoast 6/6, HTTP 200 e DOI/canonical coerenti 6/6. Snapshot privati prima/dopo; backup da metadati, nessun ripristino. Grafia #3145 confermata nell'edizione originale (testo PDF; screenshot non disponibile). Interruzione limite chiamate recuperata con rilettura, nessuna duplicazione scritture. Totale atteso DOI 1027, non censimento globale. Integrazione conclusa; L34y dopo #3150, riserve pregresse mantenute.


### 06/12/2026 — REV-01-L34y (verifica)
- [Verbale L34y](FASE_B_REV01_L34y_2026-12-06.md), commit 6148d4a3f72a7c1550a8e9bfd3adf2238e2118f5. 70 record acquisiti dopo #3150 fino a #3360, 12 fonti selezionate fino a #3288; nove DOI riscontrati in PubMed, DOI storico #3288 in riserva, due fonti senza DOI individuato (#3172/#3206). Ricerca esatta su 2637 fonti, 12 URL univoci; nessun DOI candidato presente. #3209 errata 2025 sulle strutture stereochimiche, conclusioni dichiarate invariate; #3206 correggere Corey Levenson e rilevare conflitto di interessi; #3288 anno 1981. Autori residui da completare. Nessuna scrittura WP. Totale atteso DOI invariato 1027. Prossimo preflight backup/snapshot e applicazione autorizzata dei metadati confermati; poi dopo #3288. Riserve mantenute.


### 06/12/2026 — REV-01-L34y (applicazione)
- [Verbale L34y](FASE_B_REV01_L34y_2026-12-06.md), commit cf9e7c8641cdc89a315667ae9e0d6c229abd30cb. 12 fonti aggiornate (#3172 #3205 #3206 #3207 #3208 #3209 #3210 #3211 #3238 #3239 #3240 #3288), 47 campi, 14 scritture, nove DOI univoci su 2637 fonti, relazioni identiche 30/30, doppia rilettura e impronte Yoast 12/12, HTTP 200 e canonical coerenti 12/12, link DOI 9/9. Snapshot privati prima/dopo; backup da metadati, nessun ripristino. #3172/#3206 senza DOI individuato, #3288 anno 1981 e autori corretti, DOI storico in riserva; #3206 conflitto di interessi e #3209 errata registrati in nota. Totale atteso DOI 1036, non censimento globale. Integrazione conclusa con riserva; proseguire dopo #3288. Backup da ricontrollare prima delle nuove scritture, riserve pregresse mantenute.


### 06/12/2026 — REV-01-L34z (verifica e applicazione)
- [Verbale L34z](FASE_B_REV01_L34z_2026-12-06.md), commit 729287fd6298e1a16b4e2353135c8dc53481114b. Procedura accorpata autorizzata, riutilizzata verifica backup precedente senza nuova interrogazione. 70 record acquisiti dopo #3288 fino a #3464; sette candidati, cinque fonti aggiornate (#3289 #3291 #3343 #3382 #3387), 14 campi, cinque DOI univoci su 2637 fonti, relazioni identiche 11/11, doppia rilettura e impronte Yoast 5/5, HTTP 200 e DOI/canonical coerenti 5/5. Snapshot privati prima/dopo. #3318/#3363 duplicato (4 relazioni) invariato; #3365 DOI non individuato; #3291 autori residui, #3387 doppia indicizzazione PubMed da riconciliare. Totale atteso DOI 1041, non censimento globale. L34z concluso con riserve; proseguire dopo #3387, finestra fino a #3464 già acquisita.


### 06/12/2026 — REV-01-L34aa (screening esteso e applicazione)
- [Verbale L34aa](FASE_B_REV01_L34aa_2026-12-06.md), commit 96c997d8abdfe75506cb8076ba41e06e00fb4715. Screening 400 record dopo #3387 fino a #4466: 69 DOI già compilati, 331 assenti; filtro euristico sette candidati, quattro risorse non prioritarie, #3610 approfondimento Dafni–Böck, #4227 articolo storico senza DOI reperito, invariati. #3710 corretto anno 2009, autori, titolo, rivista, DOI 10.1071/FP09120 e anno nella nota, sei campi. Snapshot privati prima/dopo, doppia rilettura e impronta SEO, relazione 1/1 identica, HTTP 200, canonical e DOI verificati; ricerca esatta su 2637 fonti, DOI unico. Nessuna nuova interrogazione backup su richiesta. Totale atteso DOI 1042, non censimento globale. Riserve mantenute; proseguire dopo #4466.


### 06/12/2026 — REV-01-L34ab (screening e applicazione)
- [Verbale L34ab](FASE_B_REV01_L34ab_2026-12-06.md), commit 74aac4153df9f7f3bbf70540aaaaedf38e81eb0e. 400 record dopo #4466 fino a #5717; 53 DOI già compilati, 347 assenti, 13 candidati euristici. Quattro fonti aggiornate (#4739 #4868 #4900 #5041), 16 campi meta, tre DOI univoci su 2637 fonti, relazioni identiche 8/8, doppia rilettura e impronte Yoast 4/4, HTTP 200 e canonical 4/4, link DOI 3/3. Snapshot privati prima/dopo; backup non interrogato nuovamente su richiesta. #4739 anno bibliografico 1987, titolo editoriale ancora 1986 da correggere separatamente; #4900 DOI candidato in riserva, resolver non accessibile; #4814/#4951 gruppo Dafni–Böck invariato. Totale atteso DOI 1045, non censimento globale. Prossimo dopo #5717, riserve mantenute.


### 06/12/2026 — REV-01-L34ac (screening e applicazione)
- [Verbale L34ac](FASE_B_REV01_L34ac_2026-12-06.md), commit 562f00bcaffe85fc7ed4911b57004091f6ff8b63. 400 record dopo #5717 fino a #7769; 302 DOI compilati, 98 assenti, 12 candidati euristici. #5843 normalizzati autori e rivista, due campi, snapshot privati prima/dopo, relazione 1/1 intatta, doppia rilettura e impronta SEO, HTTP 200/canonical coerente. DOI Avni #5859 già in #6182 (due relazioni complessive), riserva senza fusione. Altri DOI non reperiti; #7289 parere istituzionale. Nessun nuovo DOI; totale atteso 1045, non censimento globale. Backup non interrogato nuovamente su richiesta; riserve mantenute. Prossimo dopo #7769.


### 06/12/2026 — REV-01-L34ad (screening e normalizzazione)
- [Verbale L34ad](FASE_B_REV01_L34ad_2026-12-06.md), commit 3f2c2397d061fbacb742071c3d154d95befa0c1a. 400 record dopo #7769 fino a #9303; 299 DOI compilati, 101 assenti, 15 candidati euristici. Due fonti aggiornate (#7771 titolo originale francese; #8605 nota con DOI della raccolta 10.1007/BF02866501, non attribuito alla singola sezione), due campi meta, quattro relazioni identiche, doppia rilettura e impronte Yoast 2/2, HTTP 200/canonical 2/2. Snapshot privati prima/dopo. Nessun campo DOI nuovo; totale atteso 1045, non censimento globale. Accessi PubMed parzialmente limitati, screenshot #8589 fallito ma testo originale datato maggio 2007 disponibile. Backup non interrogato nuovamente su richiesta; riserve mantenute. Prossimo dopo #9303.


### 06/12/2026 — REV-01-L34ae (fine screening e censimento effettivo)
- [Verbale L34ae](FASE_B_REV01_L34ae_2026-12-06.md), commit a8b478b85b406f2f99bf8d5f0edfe281d0cd612c. 425 record dopo #9303 fino a fine inventario; 166 DOI compilati, 259 assenti, nove candidati euristici. #9549 integrata rivista/volume/fascicolo/pagine, un campo, snapshot privati prima/dopo, relazione 1/1 intatta, doppia rilettura e impronta SEO, HTTP 200/canonical coerente. #9653 SICI e #9865 discrepanza editoriale in riserva; PDF #9865 non accessibile, screenshot #9549 fallito. Nessuna nuova interrogazione backup su richiesta. Censimento globale effettivo 14 pagine, 2637 fonti, 1045 con DOI non vuoto (39,63%), 1592 senza; ultimo ID #10531. Il conteggio non prova la validità dei singoli DOI. Screening progressivo concluso; prossimo riconciliazione finale delle riserve L34 e classificazione delle lacune pertinenti, sola lettura prima di interventi.


### 07/12/2026 — REV-01-L34af (riconciliazione finale in sola lettura)
- [Verbale L34af](FASE_B_REV01_L34af_2026-12-07.md), commit 36b0d708f0999bcbf6084663fb5f7b1932c2da71. Censimento 2637 fonti, 1045 DOI compilati, 1037 distinti dopo normalizzazione, sei gruppi ripetuti/14 record/191 relazioni (totali da ability). Registro iniziale 148/148 ID presenti: 70 ora con DOI, 78 senza. Inventario residuo privato e riconciliazione verificati commit f756ba68cde8d12a73961c324a54cfb660818166. Dieci DOI confermati e assenti nel catalogo (#1232 #2084 #2727 #2728 #2902 #2930 #2935 #2961 #2962 #3290), sei MDPI sfuggiti al filtro progressivo. Tipologia assente 654 complessivi, 552 senza DOI. Otto ulteriori riscontri individuali e 44 residui da classificare secondo verbali/riscontri; dossier, duplicati e SICI separati, nessun merge. Nessuna scrittura WP. Prossimo L34ag preflight e applicazione dieci DOI; poi riscontri residui e normalizzazione tipologie. Riserve mantenute, non dichiarare validità universale dei DOI o chiusura senza riserve.
