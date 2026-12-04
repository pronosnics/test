# Matrice funzionale fase B — B01-L01, 03/12/2026
Separata dalla matrice scientifica, che resta invariata. Gravità P1 bloccante, P2 alta, P3 media, P4 bassa. Un limite non prova un guasto pubblico; nessun esito HTTP 404/301/302 certificato oggi.
| ID | URL/origine | Destinazione/evidenza | Stato e gravità | Proposta | Rischio |
|---|---|---|---|---|---|
| B01-F01 | Homepage /, menu, tema attivo | pdb-erbario-biblico-1-1-2; pdbtheme/inventory e read front-page.php, header.php, page-percorsi-tematici.php rifiutano: Tema attivo diverso dal tema padre autorizzato | Blocco strumento P1, non guasto sito | Acquisire sorgenti/strumenti compatibili in sola lettura; eventuale patch separata | Alto se si cambia tema o autorizzazioni; vietato ora |
| B01-F02 | #8774 /identificazioni-botaniche-controverse-bibbia/ | publish; 42 href; audit HTTP rifiutato Scheda pubblica non disponibile | HTTP ignoto P1; segnalazioni storiche 2×404 + 1×301 per gruppo #8774/#778/#8770 non attribuite singolarmente | Rilevare URL di origine effettivo, status, Location, catena, pagina finale | Medio-alto redirect errato |
| B01-F03 | #778 /sette-piante-terra-promessa-bibbia/ | publish; 17 href; stesso rifiuto HTTP | HTTP ignoto P1 | Come F02, verificare link da #8774/#8770/#8773/#8771 | Medio-alto |
| B01-F04 | #8770 /quattro-specie-sukkot-piante-festa-capanne/ | publish; 24 href; stesso rifiuto HTTP | HTTP ignoto P1 | Come F02, rilevare link da indice e menu | Medio-alto |
| B01-F05 | #8767 /percorsi-tematici/ | publish; 6 href statici; shortcode [pdb_hub_index] non espanso; nessun link hub diretto nel corpo salvato | Generazione dinamica non verificata P1 | Ispezionare output pubblico e shortcode, non aggiungere link duplicati | Medio |
| B01-F06 | #131 /atlante/ | publish; [pdb_atlante], 5 query atlas_area; link #8767/#2035; audit HTTP rifiutato | Filtri e renderer pubblico ignoti P2 | Verificare destinazione e stato di ogni area | Medio |
| B01-F07 | #8771/#8772/#8773/#8775/#8776/#2035 | publish; audit HTTP rifiutato come per le prioritarie | HTTP ignoto P2 | Verifica hub, link reciproci generati e canoniche | Medio |
| B01-F08 | #775 /fonti-bibliografiche/grilli-caiola-guarrera-travaglini-le-piante-nella-bibbia/ | HTTP anonimo tentato, cURL56 CONNECT tunnel failed response 403, public_http_verified=false; non risposta origin | Blocco trasporto P1 | Strumento HTTP anonimo proprietario compatibile; non dichiarare 403 del sito | Basso lettura, alto aggiramento non autorizzato |
| B01-F09 | /sitemap_index.xml, sitemap figli, canonical | Nessuna abilità proprietaria per sitemap arbitraria; 11 canonical salvate vuote e noindex=false, head pubblico ignoto | Verifica bloccata P2, canonical vuota non prova assenza tag | Leggere sitemap e head pubblici, no scrittura SEO | Medio-alto indicizzazione |
| B01-F10 | #2035 → /fonti-bibliografiche/ | Archivio CPT, non singola pagina; non verificato HTTP | Aperto P2 | Confermare route archivio e destinazione, non sostituire senza prova | Medio |
| B01-F11 | #8774/#778/#8770/#8771/#8772/#8773/#8775/#8776/#8767 | 34 link a percorsi pagina (incluse query); #778 riceve 4 link statici; nessun link statico verso #8774/#8770 dagli altri 10 corpi; possibili link dinamici | Asimmetria statica osservata, non isolamento pubblico P3 | Mappare menu/shortcode/related effettivi prima di B03 | Medio duplicazione |
| B01-F12 | 11 pagine, 310 href distinti per origine | 190/190 CPT non fonte + 52/52 fonti match slug pubblicato storico; 23/23 anchor presenti HTML salvato; 34/34 path pagina; 10 esterni non verificati, 1 archivio | Documentale positivo; HTTP non verificato P2 | Conservare link validi, verificare destinazioni live e query; esterni separati | Basso |
| B01-F13 | #8776 stesso href fonte #775 e studio etnofarmacologico in forma relativa/assoluta | Doppia forma URL, entrambe con slug storico corrispondente; non prova duplicato scientifico | Osservazione P4 | Normalizzare solo se motivato e approvato, non deduplicare claim | Basso |
## Evidenze
FASE_B_B01_L01_LINK_B01_2026-12-03.json; FASE_B_B01_L01_LINK_B02_2026-12-03.json; FASE_B_B01_L01_CONFRONTO_CPT_2026-12-03.json; FASE_B_B01_L01_CONFRONTO_FONTI_E_HUB_2026-12-03.json. 8 inventari G02 con blob esatti, 3758 righe storiche, confronto normalizzato slug percent-encoded/NFC/case, non certificazione permalink/HTTP.
## Test futuri non avviati
B02 ricerca/filtri relazione-specifici; B03 hub e mobile; B04 homepage/staging; B05 #775/BIB-R05; B06 bidirezionalità; B07 SEO/accessibilità/prestazioni; B08 baseline e regressioni. Ogni test avrà origine, input, atteso, osservato, evidenza, stato e approvazione.
## Rollback
Nessun rollback necessario per L01 (zero scritture WP). Prima di future correzioni snapshot mirato di contenuto/menu/file/regole, versione e fingerprint; applicazione minima; ripristino esatto del delta e ricollaudo, nessun restore globale automatico. Nessuna correzione autorizzata ora.


## Addendum B01-L02 — 03/12/2026
| ID | Esito dell'approfondimento | Stato / prossima azione |
|---|---|---|
| B01-F01 | Sorgente Theme Manager 0.1.0: BASE=piante-della-bibbia-theme, root() impone template e stylesheet uguali BASE; tema attivo 1.1.2 con slug differente. README conferma limitazione intenzionale | Causa documentale del blocco individuata; proporre diagnostica separata read-only, non sostituire globalmente BASE |
| B01-F02–F05 | #8774/#778/#8770/#8767 HTTP200 in entrambi i crawl storici 28/11; nessuna prova odierna; manifest 8/8 ID/slug/publish; indice sorgente usa get_permalink e controllo visibilità | Aperte verifiche pubbliche; nessun redirect proposto senza riproduzione |
| B01-F06–F07 | Candidato home 1.1.1 usa get_permalink e add_query_arg; build 1.1.2 dichiara home/header/footer immutati; non certificati byte live | Origini effettive e risposte pubbliche da verificare |
| B01-F08 | Discovery live conferma mancanza di diagnostica HTTP proprietaria compatibile; errore L01 CONNECT403 non ripetuto a strumenti invariati | Bloccante; nessuna prova HTTP nuova |
| B01-F09–F10 | Report storico 28/11 con sitemap positiva per campione, non head/canonical o catene correnti; nessuna ability proprietaria idonea | Aperti, diagnosticare menu/sitemap/canonical e archivio |
| B01-F11–F12 | Manifest 189/189 associazioni editoriali presenti nei link salvati e con match CPT storico, 167 membri distinti; indice e backlink generati dinamicamente nel sorgente, non live DOM | Nessuna modifica manifest giustificata; verifica pubblica necessaria |
| B01-F13 | Nessuna nuova prova di errore URL | Osservazione, non correggere automaticamente |
| B01-F14 | Menu storico primary=3 (7 voci), footer=0; discovery live priva di ability proprietaria menu | Stato corrente non verificato; acquisire snapshot read-only |
Documenti: FASE_B_B01_L02_PROPOSTA_DIAGNOSTICA_2026-12-03.md (244efae17070031aec1b88f37d2a3647fb2f35c9), FASE_B_B01_L02_JOURNAL_2026-12-03.json (a837bb427e856b18798b5d3ebd156d9e4b0d30d6). Riletti integralmente. Proposta B01-L03a subordinata ad approvazione distinta: sviluppo e test diagnostica su GitHub, senza installazione; eventuale L03b solo dopo collaudo e autorizzazione. Zero scritture WP/tema, preview, WPVibe, immagini. B02–B08 non avviati.


## Addendum B01-L03a — 03/12/2026
| ID | Esito sviluppo e test | Stato / gate |
|---|---|---|
| B01-F01 | Candidato PDB Diagnostics 0.1.0 separato; inventory e lettura dei 10 file autorizzati del tema esatto 1.1.2, hash, limiti, symlink/traversal e tema diverso rifiutati nelle fixture | Implementato e testato localmente; non collaudato sul tema live |
| B01-F02–F08 | HTTP solo host HTTPS esatto, route/query allowlist, DNS pubblico preliminare e wp_safe_remote_get, redirect manuale (max 5), max 1 MiB, hash, errore trasporto separato da status; test 301/302/404, loop, downgrade, destinazione esterna, limite e trasporto | Test simulati positivi; nessuna verifica HTTP pubblica nuova; blocco CONNECT403 ancora aperto |
| B01-F09–F10 | Canonical/robots/H1 e parser XML sitemap con offset/limit e hash, rifiuto DTD/ENTITY, no DOM fallback verificato | Due gruppi DOM sospesi; ext-dom necessaria, nessun canonical/sitemap live certificato |
| B01-F11–F12 | Snapshot hub/shortcode/manifest e paginazione href, controllo anchor implementati; fixture hub positiva | DOM paginazione/anchor da testare; nessun link corretto |
| B01-F14 | Snapshot menu, pagina iniziale, permalink, distinzione URL oggetto/menu, nasconde target post_type non pubblici | Fixture positiva; menu reale non verificato |
| B01-F15 | Sette ability read-only, permessi e guard nei callback, schema chiuso, REST non esposto; assenza di scritture persistenti esplicite verificata staticamente, 87 test locali positivi, 2 gruppi DOM sospesi | Gate pre-release aperto; serve PHP compatibile con DOM e collaudo Abilities API/adapter, DNS e trasporto reale in ambiente autorizzato; no IP pinning, no rate limiter persistente; no garanzia globale sugli effetti di hook/cache/GET |
Documenti: progetto-hub/modulo-pdb-diagnostics/ (sorgente 44a4aed150e259adff617184859140f7f23dfab5; test 9da5f00b997cf3e182e7599e056e1cade40d8161; esiti 7ddc18f59f839a4cbad59781b4d771636f0e66e6; README dfd5d1adb049a99bc7fc0067b1ca7d44709240f0); journal FASE_B_B01_L03A_JOURNAL_2026-12-03.json commit e8f9b0e569f0a1ad21bcc4578d37a51850d19566. Riletture esatte e sorgente/test/esiti con blob locali coincidenti. PHP 8.4.24 CLI, fixture/stub, 2 lint positivi; nessuna ZIP di rilascio o installazione. Prossimo: autorizzazione distinta per completare gate di collaudo L03a, senza installare/attivare sul sito. B01-L03b/L04/L05 e B02–B08 non avviati. Zero scritture WP/tema, WPVibe, immagini.


## Addendum B01-L03a — collaudo residuo, 03/12/2026
Utente approva candidato, sorgenti e 87 test precedenti; autorizzato esclusivamente completamento L03a, ZIP condizionata. Riconciliazione integrale main/revisioni approvate: 4/4 file identici per contenuto e blob Git, sorgente 3ed26e00aecba353059b211428a58e5a386563c8. Nessun nuovo test runtime conteggiato.
| ID | Esito residuo | Stato |
|---|---|---|
| B01-F09–F10 | PHP 8.4.24 CLI, libxml disponibile, DOMDocument assente; nessun dom.so trovato, nessun altro PHP; rete locale non risolve wordpress.org. Revisione statica: DTD/ENTITY respinti, LIBXML_NONET, nessun flag esplicito NOENT/DTDLOAD/DTDATTR/DTDVALID/PARSEHUGE | BLOCCANTE: test HTML/XML effettivi e XXE non eseguiti. Verificare UTF-8 senza charset, namespace sitemap e XML malformati/entità |
| B01-F15 | Sette definizioni e sette guardie, manage_options e multisite, schema chiuso, REST non esposto, nessuna scrittura persistente esplicita nella scansione euristica e nessun $wpdb. Discovery live: 0 ability pdbdiag; health proprietario conferma Atlante 0.2.15. Meta show_in_rest del candidato false vs health nativo true | BLOCCANTE: registro/categoria site, schema, permessi e visibilità MCP in WordPress reale o staging; PHP minimo 7.4 e hosting non certificati |
| B01-F02–F08 | wp_safe_remote_get, wp_http_validate_url, TLS, redirect manuale, limiti timeout/corpo presenti. Trasporto reale non eseguito; nessuna nuova prova origin HTTP | BLOCCANTE: DNS, resolver, TLS, filtri, redirect e limiti in ambiente isolato. Restano no IP pinning e possibili effetti indiretti |
| B01-F01/F11–F14 | Nessuna modifica sorgenti, tema, menu o hub; fixture precedenti preservate | Nessuna nuova certificazione live |
Journal aggiornato: FASE_B_B01_L03A_JOURNAL_2026-12-03.json commit 50066fe5a95ace80f0da9c0f9794b01796e95b68 blob 741979301cdfae4ff04ae9f690f870ff182078a6, rilettura integrale identica. Gate non superato: nessuna ZIP o SHA-256 di pacchetto, nessuna installazione/attivazione; nessuna scrittura WordPress/tema, WPVibe o immagine. A1–A8 chiuse con tutte le riserve; L03b/L04/L05 e B02–B08 non avviati.


## Addendum B01-L03a — CI isolata con DOM, 03/12/2026
Branch pdbdiag-b01-l03a-isolated-ci, sorgente e fixture approvati immutati. Workflow finale 026ff312c44cb6b49cdef8a465cd6131440712e3; test residui 4174654f5b51dc77ad5710138c0b389daf6c3082, riletture integrali identiche. Container PHP senza rete, sorgente montato RO, credenziali checkout non persistenti, nessun deploy. Ambiente locale ancora senza DOM e DNS download non disponibile.
| ID | Esito CI | Stato |
|---|---|---|
| B01-F09–F10 | Run 47085500466: PHP 7.4.33, 8.0.30 e 8.4.28; DOM attivo, 91/91 test originali per ambiente, 0 fallimenti e 0 skip; log 3/3 letti, lint positivi | Gate fixture DOM/PHP superato, non equivalenza con hosting |
| B01-F09–F10 | Run 47085625196: 12/13 test avversi per ambiente; rifiuto entità file/rete/interne/indefinite, XML malformati, NUL, UTF-8 invalido, codifica non UTF-8, BOM UTF-16, ripristino modo errori libxml e sitemap valida; UTF-8 con charset positivo | Protezioni XML verificate su fixture senza rete; non certificazione totale del parser |
| B01-F09/F11–F12 | UTF-8 HTML senza charset: 1/13 fallimento riproducibile in ciascuno dei tre ambienti (titolo/link/anchor); namespace sitemap errato e loc mancante accettati come parsed | BLOCCANTE: correzione mirata separatamente approvata; distinguere parsing XML da validità protocollo sitemap |
| B01-F15 | Registro WP reale, categoria site, schemi e adapter MCP non testati | Aperto |
| B01-F02–F08 | DNS/TLS/HTTP reali e proxy non testati; test fixture rete disabilitata | Aperto |
Journal commit 28187520195b176a86359e566e3c72857d73e56f, blob 56bf44255982a4446d904b39b93f24b96214b6c7, rilettura identica. Evidenze: https://github.com/pronosnics/test/actions/runs/47085500466 e https://github.com/pronosnics/test/actions/runs/47085625196. ZIP bloccata; nessun cambio al sorgente approvato, nessuna installazione/attivazione, nessuna scrittura WP/tema, WPVibe o immagini. L03b/L04/L05 e B02–B08 non avviati.


## Addendum B01-L03a — candidato 0.1.1, 03/12/2026
| ID | Esito | Evidenza / limite |
|---|---|---|
| B01-F09–F12 / DIAG-001–003 | CORRETTI nelle fixture | UTF-8 HTML esplicito, namespace sitemap e singolo loc assoluto non vuoto; distinzione XML parsed/struttura valida; non XSD completo. |
| B01-F09–F15 | PASS CI PHP/DOM | Run 47086365359: 115/115 ciascuno su PHP 7.4.33, 8.0.30 e 8.4.28; 345 asserzioni, zero fail/skip. |
| B01-F15 | PASS integrazione reale isolata | Run 47086678052 e 47086953041: 56/56; WordPress 7.1.5, PHP 8.3.37, MCP Adapter 0.7.1; sette abilità registrate e discoverable, schemi e permessi reali, invocazione PHP delle meta-ability. Non sessione MCP remota completa né multisite reale. |
| B01-F02–F08 | PASS HTTP da CI | Run 47086953041, 12/12: homepage e sitemap HTTP 200, hash corpo, nessuna troncatura, sitemap 12 elementi valida; DNS/TLS/allowlist/limiti richieste verificati. Non certifica loopback/proxy dell'hosting; redirect/timeout/troncatura avversi solo fixture. |
| B01-F01/F11–F14 | Fixture e diagnostica implementate; live aperto | Nessuna scrittura o audit menu/tema live; verificare ambiente hosting, backup, invarianti e permessi solo in L03b autorizzata. |
| Gate pacchetto | PASS, in attesa di approvazione | Run 47087350513 artifact 15709791202; ZIP interno pdb-diagnostics-0.1.1.zip, 10921 byte, SHA-256 a62c227792d5813a8d477af2330f9f10f60cf52dc1d77adda6ef5a292ee05824. Quattro file esatti verificati; checksum OK, documentazione e rollback inclusi. |
Candidato 0.1.1 esclusivamente branch pdbdiag-b01-l03a-isolated-ci, sorgente blob 230d2cc1cfeee8eab88f4d9207368e8117f6f915, 0.1.0 su main invariato blob 3ed26e00aecba353059b211428a58e5a386563c8. Totale 413 asserzioni positive (senza ricontare run WP ripetuto), zero fallimenti. [Pacchetto](https://github.com/pronosnics/test/actions/runs/47087350513/artifacts/15709791202) con ZIP interno e SHA256SUMS.txt; scadenza artifact 02/01/2027. Journal commit 57aa8a5bbaacd66fe9cf6b626cdac5e0d5bb0a1f blob 49a5abcee9c8fa7b38508657c1dbf9c87cd03d31, rilettura identica. Nessuna installazione o attivazione sul sito; solo WordPress temporaneo CI. Nessuna modifica tema/core scientifico/WPVibe/immagini. A1–A8 chiuse con riserve; L03b/L04/L05 e B02–B08 non avviati.


## B01-L03b — preflight produzione, 03/12/2026
| Controllo | Esito |
|---|---|
| Backup UpdraftPlus | Metadati positivi, avvio 08:42:06 CET, 5/5 componenti, manifest coerente; archivi fisici/restore non verificati |
| Core e schema | pdb-atlante 0.2.15, health/schema identici integralmente a G02, nessun piano pendente |
| Ambiente | core/get-environment-info nativo read-only via MCP: produzione PHP 8.0.30, WP 7.1.4; CI integrazione WP 7.1.5/PHP 8.3.37, fixture PHP 8.0.30 positiva; DOM/libxml, versione adapter e tema live ancora da verificare |
| Invarianti mirate | 3756 pubblicati, distribuzione 261/390/251/218/2636 identica G02; 2 bozze #5599/#3415 confermate, #1056–1059 e #1055/#4108 presenti separatamente, #1864/#1865 presenti e #1866/#1867 assenti, #775 466; non nuovo inventario completo |
| Pacchetto | Artifact 15709791202 disponibile, non scaduto; ZIP interno 10921 byte SHA-256 a62c227792d5813a8d477af2330f9f10f60cf52dc1d77adda6ef5a292ee05824 verificato in CI |
| Installazione/attivazione | BLOCCO: discovery 159 abilità, nessuna capacità approvata installazione/attivazione plugin, 0 pdbdiag; nessun aggiramento, nessuna WPVibe |
Prossimo passaggio: verifica manuale archivi backup e Salute del sito (DOM/libxml, tema, adapter), poi caricamento manuale dello ZIP interno esatto senza attivazione fino al completamento del preflight. Journal f2f937b2c52b06c15878a3358feaaa228e813e70 blob 6dda36dd5e1adc63ff745aa6fd81a67a36aa9ab3, rilettura esatta. Zero scritture WP/tema/core, installazioni, attivazioni, immagini, WPVibe. Tutte le riserve conservate; L04/L05 e B02–B08 non avviati.


## B01-L03b — collaudo iniziale in produzione, 03/12/2026
Installazione manuale riuscita riferita dall'utente; attivazione effettiva confermata da discovery, health e lista plugin attivi, non eseguita dall'assistente. MCP Adapter 0.7.2; PHP 8.0.30/WP 7.1.4 da preflight, tema 1.1.2, DOM e DNS disponibili.
| Abilità | Esito |
|---|---|
| health | PASS 0.1.1, sette abilità registrate, discovery 159→166, tutte readonly/non-destructive e REST diretto disabilitato |
| theme-inventory | PASS, 28 file, 86201 byte, tree SHA-256 3347ce0694af48606fc401d0beee7a2588cb098ab2b96042a20a4ebca1f0040f; inventario hash più ampio della allowlist lettura contenuti (10 file) |
| theme-read | PASS style.css, SHA-256 d5f681e4aad08772cda57e268f3afd512755dda0672ddd6d109a7fcbcaed99c4 identico a inventory |
| navigation | PASS metadati, menu 7 voci e 11 pagine candidate; non HTTP |
| hub-audit | PASS metadati, 8 hub, 189/189 membri risolti, 8 slug corrispondenti, 3 shortcode; manifest runtime SHA-256 40c85b2fc940eea365b77deaae8f7b952816db310719a2a50c974c45ea0f5e3d |
| http-audit | BLOCCATO trasporto proxy_connect/http_request_failed, nessuno status HTTP origin, verified=false, HTML non analizzato |
| sitemap-audit | BLOCCATO stesso trasporto, XML non analizzato, nessuna conclusione sulla sitemap origin |
Postflight: health/schema identici G02; 3756 pubblicati, fonte #775 466, nessun piano pendente; non censimento integrale. Restano aperti disponibilità fisica backup/restore, prova permessi con utenti anonimi/non admin live, anomalia proxy. Nessun bypass o correzione automatica, zero scritture WordPress da assistente; nessuna modifica tema/core, WPVibe, immagini. Journal 46c7dee37770e54906d9e205a31c005f18ee2051 (blob edfb4bfa63ee8d871b90f9271bfa799b0019b329) riletto integralmente. L03b aperta; non dichiarare collaudo completo. Modulo attivo constatato; decisione amministrativa su mantenimento/rollback da esplicitare. L04/L05 e B02–B08 non avviati.


## B01-L03b — approfondimento proxy (03/12/2026)
| Controllo | Esito |
|---|---|
| Core 0.2.15, atlas-public-audit HTTP #129 | cURL 56: CONNECT tunnel failed, response 403, public_http_verified=false; riproduce il blocco indipendentemente da Diagnostics |
| Core 0.2.15, renderer locale #129 | main locale 62242 byte, DOM positivo, 1 H1, 4 immagini, 0 alt mancanti, 143 link (94 interni); non verifica HTTP/head/browser |
| Riesame sorgente Diagnostics | blob 230d2cc1cfeee8eab88f4d9207368e8117f6f915; classificazione corretta, gate DNS/URL prima del trasporto, TLS e redirect invariati |
| Confronto esterno | CI 47086953041 precedente HTTP 200 homepage e sitemap; nuovo fetch web non accessibile, nessuno status deducibile |
| Ipotesi provider | whitelist server-to-server documentata https://help.altervista.org/it/Connessioni_server-to-server; staff Altervista 20/09/2025 suggerisce sblocco per errore analogo https://forum.it.altervista.org/wordpress/295213-blocco-chiamate-api-custom-plugin-curl-error-56-connect-tunnel-failed-403-a.html; configurazione account non verificata |
Gate amministrativo: controllare impostazione server-to-server nel pannello; se necessario usare procedura ufficiale autorizzata, altrimenti assistenza provider. Nessuna modifica proxy/TLS, nessun bypass, nessuna nuova scrittura WP/tema/core. Retest limitato dopo conferma. Journal 7db1bce0f335fba41a7af08ca8004e8c6ed0d87f blob 2a2db47dcbc9aeebfcea9c57df0186371709e823 riletto integralmente. L03b aperta, riserve mantenute; L04/L05 e B02–B08 non avviati.


## B01-L03b — sblocco provider in attesa, controlli non HTTP (03/12/2026)
Screenshot: whitelist limitata. Utente conferma identificazione completata e pannello in attesa rimozione whitelist (fino a due ore); sblocco non ancora accertato.
| Controllo | Esito |
|---|---|
| Tema 1.1.2 | 28 file, 86201 byte, tree SHA-256 3347ce0694af48606fc401d0beee7a2588cb098ab2b96042a20a4ebca1f0040f identico alla precedente rilevazione live; build documentale riletta; confronto byte sorgenti GitHub bloccato dallo strumento, non certificato, nessun bypass |
| Hub | Manifest runtime SHA-256 40c85b2fc940eea365b77deaae8f7b952816db310719a2a50c974c45ea0f5e3d identico; 8/8 conteggi per hub uguali L02, 189/189 membri risolti, 8/8 slug, 3/3 shortcode |
| Navigation | 11/11 ID uguali L01, 11 candidati pubblici, canonical salvate vuote; primary=3, 7 voci, metodo e fonti figlia di Fonti; permalink /%postname%/; non certifica HTTP |
| HTTP | Non ripetuto in attesa dello sblocco; precedente blocco proxy aperto |
Piano retest FASE_B_B01_L03B_PIANO_RETEST_HTTP_2026-12-03.md commit 9d9925763bff2feba46b22123fa52b39dde68e32 blob 6cbc7104ec6af025ab395a16853a2664ba1b3406, rilettura identica. Primo gruppo G0 soltanto homepage + sitemap dopo conferma sblocco e gate; stop su trasporto. G1–G6 candidati non eseguiti. Journal 370a75e4855a91b43065403d55a93641d59cce5b blob 7f30bca79d7bf69fe63457eceb426e7c9ef60771, riletto integralmente. Zero modifiche WP/core/tema, WPVibe, immagini. Riserva backup fisico e permessi live preservata, tutte le riserve precedenti mantenute. L03b aperta; L04/L05 e B02–B08 non avviati.


## B02 — preistruttoria documentale parallela (03/12/2026)
Preparazione documentale in attesa sblocco Altervista, senza avvio operativo B02-L01 o modifica della sequenza. Documento FASE_B_B02_L01_PREISTRUTTORIA_2026-12-03.md, commit ad1f90b0268cf712e605b3444ba256570ce26a74, blob 860d4eac3c451a9b4e2584226a1274a0215f8c51, rilettura identica. Requisiti schema e filtri, casi di riferimento da G02, nessuna esecuzione motore. Certezza sulla singola relazione; null, alternative, bozze, orfani e riserve preservati. Sorgente completo core 0.2.15 non individuato nella ricerca filename GitHub; reperire archivio esatto prima di implementare o certificare query/indici. B01-L03b aperta; G0 solo dopo conferma sblocco. Nessuna modifica WordPress, tema, plugin o relazioni; nessuna WPVibe o immagine. B02 operativo richiede approvazione distinta, B03–B08 non avviati.


## B02-L01 — analisi operativa autorizzata in parallelo (03/12/2026)
| ID | Evidenza | Esito |
|---|---|---|
| B02-F01 | Backup 12:02:30, 5/5 componenti, health/schema identici G02, nessun pending, core 0.2.15 | PASS metadati; fisico/restore non verificati |
| B02-F02 | Build storico 0.2.15: ZIP pdb-atlante-0.2.15-catalogo.zip, 3812164 byte, SHA256 1a35a157f9abcb0c1b744b4e3f2c9b1fede4ba8b32604c020e0e50713f3445b5, 44 file; report 55c7e304dc90a3c56cc9f120f8b1a17bda5720c5 e verifica storica 02/12 bf3b84a79e9169be312ed14bbdbdac20f8606d7e | Sorgente non disponibile in questa sessione, hash non ricalcolato; precedente blocco raw non aggirato |
| B02-F03 | atlas-get #129: sinonimi testo libero con qualifica sottospecie, vernacolari; family-list 72 termini, 71 non vuoti, somma conteggi 256, #77 Tamaricaceae vuota; #129 assegnata #69 Oleaceae | Campione positivo; non dedurre copertura distinta né correggere assegnazioni |
| B02-F04 | atlas-get #141: plant_id 129, parte Foglie, evidence_level traditional, campi storici distinti da evidenza | Campione positivo; non certifica schema universale |
| B02-F05 | atlas-list pubblicati: ulivo [1551,152,143,129]; זַיִת [10519,140]; ἄμπελος [145]; H2132 [140]; Giovanni 15:5 [] | Osservazioni amministrative, non motore pubblico; ranking esatto vs menzione e ricerca intervalli da progettare |
| B02-F06 | Access path logici candidati per relazioni, tassonomia, CPT/stato e meta; query parametrizzate e filtri stessa relazione | DDL, indici fisici, collation ed EXPLAIN non verificati, nessuna migrazione o query arbitraria |
Journal 944f49e8de94db94698a19a28b1c490b77933291 blob 9852fb128f7ccf0fda69b54d71a2f053d8f8542e riletto integralmente. B02-L01 aperto, richiede ZIP originale allegato o sorgente esatto accessibile prima di certificare implementazione. B02-L02–L05 non avviati. B01-L03b in attesa sblocco, nessun retest HTTP in questa sessione; B01-L04/L05 e B03–B08 non avviati. Zero modifiche WP/core/tema, WPVibe, immagini; tutte le riserve precedenti preservate.


## B02-L01 — sorgente originale verificato (03/12/2026)
| ID | Esito |
|---|---|
| B02-F02 | ZIP allegato 3812164 byte, 44 file, CRC valido, SHA256 ricalcolato 1a35a157f9abcb0c1b744b4e3f2c9b1fede4ba8b32604c020e0e50713f3445b5 identico al build. Sorgente storico verificato, byte installati live non certificati. |
| B02-F03/F04 | core.php: 68 campi (17/15/8/16/12), pdb_family, meta single; whitelist atlas-schema più stretta. |
| B02-F05 | Confermato da codice: atlas-list non è motore pubblico; shortcode delega a renderer v2, ricerca SQL parametrizzata 9 meta key e 12 placeholder, rank/dedup, paginazione 12, noindex testuale. B02-R01–R08: intervalli, ranking token, cap/condizione fallback, Unicode, Strong, filtri relazione-specifici, filtri UI, guard password pubblicati potenziale (nessuna fuga accertata). |
| B02-F06 | DDL dichiarato: passage_terms UNIQUE quote_term + KEY term_id; identifications 5 KEY singole; source_citations object_lookup + source_id; tutte PK id. Indici fisici/EXPLAIN/collation live non accessibili, riserva mantenuta, nessun DDL. |
| B02-F07 | PHP 8.4.24 lint 16/16, fixture di comportamento sorgente non modificato 16/16 con WP/DB stub, non integrazione reale. |
Audit FASE_B_B02_L01_AUDIT_SORGENTE_2026-12-03.md commit 07d33eed06d67f95b60bc02ecc6143e341c23670 blob bf3809fe82ad5c1e0a65d9ef39e2470f425e0dbe, journal 42dbe24d137262114b3515e53657c63d8dadb0af blob 2181259147bad7643c02509cd8e61459a7de77ba, riletture integrali identiche. Proposta chiusura documentale L01 con riserve, non ancora approvata; L02 richiede autorizzazione distinta per sviluppo isolato e conservazione sorgenti. Nessuna modifica core/tema/WP/DB, WPVibe, immagini. B01-L03b aperta attesa sblocco, nessun HTTP; L02–L05 e B03–B08 non avviati. Tutte le riserve precedenti preservate.


## B02-L05e — 04/12/2026, regressione isolata e preparazione 0.1.4
- Baseline immutabile: commit c54358e444aefeaac7246893bc120a13aa192517, tree 4a7e5c8365a627df38ba1421fc933a3bf2f49b97; rollback 0.1.3 conservato, non installare automaticamente.
- CI WordPress https://github.com/pronosnics/test/actions/runs/47313632889: success, job 144974992094; editoriali 31/31, interfaccia WP 24/24, anteprima WP 40/40. ZIP di test (non release): SHA256 4f171955e0bd90d0918ea3800232fe4554fe8cf26525690e7f5f510653734806. Ambiente effimero isolato; non sito reale. Full shell: 18 SELECT e 2 insert cache WP core identificati, nessuna scrittura scientifica.
- Browser https://github.com/pronosnics/test/actions/runs/47313459853: success sul commit 68664fc2fbf7ed1d041730c4b2ec0e2a1141c623; confronto con baseline: solo asserzione test WP e fingerprint workflow, UI invariata. 170 asserzioni dichiarate dal workflow. Nuova esecuzione prevista sul candidato versionato.
- V01–V08: banner, anno zero, etichette italiane, compattezza, pertinenza, certezza esclusivamente per identificazioni corrispondenti, grammatica, percorsi brevi. Nessuna modifica tassonomica, relazionale o scientifica. Riservare codici sconosciuti e alternative.
- Candidato 0.1.4: solo incremento versione plugin e cache busting CSS/JS rispetto alla baseline collaudata; pipeline ZIP deterministico 12 file, hash sorgenti, lint, test editoriali, installazione e regressione in WP isolato, verifica versione attiva e artefatto. Esito nuova CI e hash ZIP 0.1.4 NON ancora verificati al momento del commit.
- Aperto: verifica privata effettiva 0.1.4, filtri e sicurezza live (anonimo, utente non admin, nonce errato, noindex/canonical/cache e reset), confronto fingerprint e rollback verificato; nessun consenso implicito. 0.1.3 resta installata secondo l'ultimo stato riferito. Nessuna scrittura WordPress, tema/core, immagini o WPVibe. Nessuna pubblicazione o merge. Tutte le riserve A e B01 preservate.
- Aggiornamento sul solo ramo candidato; documenti storici conservati, nessuna certificazione retroattiva degli altri lotti o modifica del ramo principale.


## B02-L05f — pacchetto privato 0.1.4 verificato (04/12/2026)
- Sorgenti 9efb5f8eb2d48a06d02b5c22f70a6332ce6c9b88. CI package 47314776968 e browser 47314777036 entrambe completed/success; job 144978896239: 31/31 editoriali, 24/24 interfaccia WP, 40/40 anteprima WP, ZIP installato e versione 0.1.4 attiva nell'ambiente effimero; browser 170 asserzioni (gate workflow). Artefatto 15830187301, scadenza 03/01/2027.
- ZIP interno 32366 byte, SHA256 272bc0569a1d6cbd6f55d4d2a2d1f5945b77ff8e95146dd9a1e21c3330e7bc27, 12 file allowlist, CRC e confronto contenuti sorgente superati in CI. Trasferito dal log autenticato (base64), SHA256 ricalcolato sui byte decodificati e identico alla CI; blob fbfe0f00cc6ebf3588695fca9f74be43cd2bc041. Lettura diretta binaria del blob non supportata dal connettore testuale; verifica del tree separata. Percorso progetto-hub/releases/pdb-atlas-preview-0.1.4.zip. Rollback 0.1.3 conservato.
- Consegnabile per aggiornamento manuale della sola anteprima privata dopo backup; nessuna installazione o attivazione da assistente. Live filtri, sicurezza, noindex/canonical/cache, prestazioni, rollback e verifica su installazione reale ancora aperti. Nessuna pubblicazione o merge. Tutte le riserve A/B01 mantenute; nessuna modifica WordPress, WPVibe, tema/core o immagini.


## B02-L05f — installazione riferita e postflight parziale (04/12/2026)
- Utente conferma installazione 0.1.4; versione attiva non ancora verificata indipendentemente. Health core 0.2.15, cinque CPT disponibili, sette tavole bundled presenti; Diagnostics 0.1.2, tema e template pdb-erbario-biblico-1-1-2, DOM/DNS disponibili, schema restituito con successo (non confronto integrale con baseline).
- Backup UpdraftPlus avviato 09:38:50 CET, esito positivo riportato, cinque componenti standard e manifest coerente, nessuna verifica fisica/ripristino.
- HTTP diagnostico anonimo /atlante/ 200, nessun redirect, canonical unica https://piantedellabibbia.altervista.org/atlante/, robots index/follow, H1 unico, 63 link, body SHA256 92b1c34db9242c2ba28633861ce4a6d984eb3b89d40c181f7aeb81ef221325a0; non browser. Trasporto proxy precedente non riprodotto per questa sola pagina.
- Diagnostica URL con flag anteprima: url_not_allowed, nessuno status origin; fetch esterno web non accessibile, nessun esito inferibile. Predisposto workflow separato con 3 GET anonimi pubblici (nessuna credenziale, nonce reale, POST o aggiramento autenticazione): homepage Atlante, flag senza nonce e flag con valore fittizio; controlli risposta specifica 403, cache privata, noindex/referrer. CI non ancora conclusa al momento del commit.
- Anteprima admin e filtri live non verificabili dal connettore: richiesta verifica manuale nel browser, senza condividere URL con nonce. Non approvare pubblicazione; B02-L05f/g aperti. Tutte le riserve precedenti preservate. Nessuna modifica WordPress, WPVibe, tema/core o immagini.


## B02-L05f/g — evidenza manuale desktop e sicurezza anonima (04/12/2026)
- Screenshot utente 12:14–12:16: anteprima amministrativa visibile, banner senza versione obsoleta; olivo 76 risultati (prima pagina 1/7, Olea in evidenza; cattura composita discontinua, non prova layout difettoso), ricino 16 (pagina 1/2, Ricinus e Lagenaria, tavole esistenti), Giovanni 15:5 con tipo Passi biblici 1 (Giovanni 15:1–6), H2132 1 (Zayit), זַיִת 4 (Zayit primo, Gen 8:11, Olea, Šemen), Oleaceae 11 in ricerca libera (non filtro tassonomico). Reset confermato dall'utente. Non verificata completezza, precisione universale, click pagina successiva o versione effettiva da file live. Screenshot non pubblicati su GitHub.
- CI anonima 47316734685, job 144985595095: success. Atlante pubblico HTTP 200; flag anteprima senza nonce e con valore fittizio entrambi 403 con messaggio specifico plugin, cache private/no-store/max-age=0, X-Robots-Tag noindex/nofollow/noarchive, Referrer-Policy no-referrer. Nessuna credenziale, solo GET. Non prova utente autenticato non admin, nonce errato con admin, header anteprima autorizzata, assenza fughe cache tra sessioni o prestazioni live.
- Riserve: E01 ricerca libera Oleaceae non dimostra filtro famiglia (Elaeagnus presente come menzione, non assegnazione); E02 certezza relazione-specifica non visibile nei risultati ricino in modalità schede, provare percorso identificazioni; E03 H2132 mostra prudente pertinenza lessicale, distinguere riscontro del codice da identificazione botanica; E04 livelli evidence_level traditional/established non tradotti (etichetta italiana, valore inglese); E05 griglia desktop con spazi verticali per altezza diversa delle schede, possibile rifinitura non bloccante; E06 mobile reale, paginazione, filtri combinati, non-admin e header autorizzati, prestazioni e rollback da verificare. E03–E05 proposte, nessuna modifica autorizzata. Non aggiungere certezza globale né alterare ranking o dati senza test/approvazione.
- Esito parziale positivo. Mantenere 0.1.4 privata, nessuna pubblicazione. Journal, matrice e piano operativo aggiornati sul ramo candidato, riserve A/B01 preservate. Nessuna scrittura WordPress, WPVibe, tema/core o immagini.


## B02-L05g — candidato 0.1.5, rifinitura circoscritta (04/12/2026)
- Baseline a6d755dc95457a86609b7fc3b2623d48e82c2b21, ZIP 0.1.4 resta rollback/installato, nessuna modifica WP. Verifica amministrativa readonly: Oleaceae #69 count 2; Olea #129 e Fraxinus #1771 assegnati #69, Elaeagnus #1723 assegnato #70 Elaeagnaceae count 1. Sorgente faceted-provider/faceted-search usa term_relationships e term_taxonomy, filtro per ID; non equivale al test dell'interfaccia live. Atteso filtro Piante/Oleaceae senza testo: due specie se entrambe pubbliche e accessibili; prova manuale ancora aperta.
- E03/E04: etichette per codice lessicale corrispondente ma pertinenza da verificare; traditional/established visualizzati in italiano con codice originale, nessuna inferenza clinica, chiavi filtri e metadati immutati. Valori non riconosciuti invariati. Aiuto filtri distingue menzione testuale da tassonomia. E05: piastre risultati a 190px da 640px, composizione laterale da 1280px, contain e ordine DOM/ranking conservati; landing invariata. Scelte di presentazione da valutare nel collaudo visivo.
- Candidato 0.1.5 su ramo pdb-b02-l05g-final-polish; modifica solo presentazione/interfaccia, CSS, tre riferimenti versione/cache, test e CI; motore/ranking/provider/guard invariati. Nuovi test editoriali e verifica grafica browser; CI packaging deterministico, regressione WordPress e browser non ancora verificati. Non installare né pubblicare prima di esito CI, verifica ZIP e approvazione. Restano aperti filtro live combinato, relazioni ricino/H7021, mobile reale, paginazione, non-admin autenticato, header admin, cache, prestazioni e rollback. Tutte le riserve precedenti preservate; nessuna immagine, WPVibe, scrittura WordPress o core.


## B02-L05h — autorizzazione pilota pubblico (04/12/2026)
- Utente autorizza espressamente la pubblicazione e il collaudo direttamente sul sito per traffico ridotto; non equivale a prova eseguita dei filtri, mobile, prestazioni o sicurezza autenticata. 0.1.5 CI package 47325323418 e browser 47325323469 success; log 39/39 editoriali, 24/24 interface WP, 40/40 preview WP; ZIP 32635 byte SHA256 CI 2e5584de7903d5bf24e092fd7ac839b930ced9c8183e06e80c3110bac71f8ff6; non archiviato in questa sessione. Baseline sorgenti 9ca863976a45def25da186db278ddc4aefec6c58. Rollback ZIP 0.1.4 già in repo.
- Preflight backup Updraft 09:38:50 CET, cinque componenti standard e manifest coerente, solo metadati, fisico/restore non verificati. Raccomandato nuovo backup prima dell'upgrade manuale. Nessuna abilità proprietaria per installare/attivare plugin: consegna manuale necessaria, nessun bypass.
- Candidato 0.1.6 ramo pdb-b02-l05h-public-pilot: solo adapter route pubblica su pagina #131 pubblicata senza password, tema compatibile, GET/HEAD, namespace rigoroso; anteprima privata invariata, guard separato, nessun nonce nelle pagine pubbliche. Root landing conserva SEO originaria; query noindex/follow, canonical root Yoast, no-store, redirect canonical disabilitato solo query. Ricerca header atlas_q singola migrata; parametri legacy non gestiti e tracking rimangono nel catalogo precedente; namespace malformato 400. Nessuna modifica al core, al tema attivo, ai dati o alle relazioni. Scelta di compatibilità documentata; verificare canonical/head e cache sul sito reale.
- Nuovi test pubblici WordPress effimero + regressione privata/browser e ZIP deterministico. CI in attesa di esito; nessuna installazione effettiva, nessuna pubblicazione certificata. Postflight live e rollback obbligatori; non chiudere B02. Nessuna WPVibe, immagine o modifica scientifica.


### B02-L05h — primo collaudo pubblico e correzione fixture
Browser 47326775496 success; integrazione 47326775501 job 145019829056: regressione privata 40/40, interfaccia 24/24, pubblico 31/32; unico FAIL root not forced noindex. Il workflow installa WP con wp_install(...,false,...) quindi blog_public=0. L'adapter non modifica la visibilità globale. Corretto esclusivamente il test isolato: verifica esplicita che la visibilità privata sia preservata, poi imposta blog_public=1 nella fixture e verifica robots prima/dopo gate e opzione invariata. Nessun cambio ai byte del plugin. Fingerprint aggiornato, nuova CI da verificare. Nessuna installazione o modifica sul sito, pubblicazione ancora aperta.


### B02-L05h — ZIP pubblico 0.1.6 certificato in CI e consegnabile (04/12/2026)
- CI 47327073264 job 145020862440 success, editoriali 39/39, interfaccia 48/48, preview 25/25, WP interfaccia 24/24, WP privata 40/40, WP pubblica 36/36. Versione 0.1.6 attiva in WP effimero. Visibilità privata e pubblica preservate; browser 170/170 sul precedente commit 257ce016, byte plugin invariati al commit 1aa67ceddd100969e1242f881f29cc201b5e1a0a (solo fixture/workflow/registri cambiati).
- ZIP esatto dal log CI: 33174 byte, SHA256 d766d95abc3843f3ecc09ca28bbfed0a95b034aa95e1a9cf3b3a0cf11a370c0b ricalcolato sui byte decodificati e identico alla CI, 12 file, blob 5f273ebb8512e462640a79e885c7ac627705daee. Artefatto CI 15838011101; ZIP interno archiviato in progetto-hub/releases/pdb-atlas-preview-0.1.6.zip con file .sha256. Lettura binaria diretta non supportata dal connettore testuale; verifica tree separata. Rollback 0.1.4 già conservato.
- Autorizzazione utente a pubblicare confermata; installazione manuale del solo ZIP dopo backup recente. Nessun aggiornamento o pubblicazione effettivi eseguiti da assistente; nessuna capacità proprietaria di installazione plugin. Dopo conferma utente: test live root e query pubbliche, legacy, SEO/canonical/cache, sicurezza privata, prestazioni e contenuti invariati, mobile; rollback immediato in caso di regressione. Non chiudere B02 prima del postflight. Nessuna WPVibe, immagine o modifica scientifica.


### B02-L05h — installazione 0.1.6 confermata e primo postflight live (04/12/2026)
Utente conferma aggiornamento riuscito. Diagnostica readonly: core 0.2.15, tema/template 1.1.2, Diagnostics 0.1.2; /atlante/ HTTP 200 senza redirect, H1 unico «Alla scoperta delle piante della Bibbia», canonical unica root, robots index/follow, 65 link, SHA256 HTML 7701ad8dff922cd2d968eda389b27987c41eeec486110ee92093768de34fc9f5. Cinque sezioni pubbliche 261/390/251/218/2636 = 3756, otto percorsi e indice linkati; non censimento integrale relazioni. Sitemap index HTTP 200 XML valido nel controllo strutturale, 12 voci. Backup 12:38:28 CET cinque componenti standard coerenti, solo metadati. Versione 0.1.6 riferita, asset da verificare indipendentemente. Query diagnostica rifiutata url_not_allowed (non HTTP). Workflow live indipendente con GET anonimi limitati e pause: root, ricerca, pagina 2, famiglia, versetto, Strong, ebraico, header, relazioni, legacy, accesso privato negato e duplicati; esito ancora da verificare. Test live prestazioni osservazionali, nessuna prova di carico. Mobile reale, autenticato non-admin/nonce, cache tra sessioni e restore aperti. Nessuna modifica WordPress da assistente; nessuna WPVibe, immagine o variazione scientifica. B02 non ancora chiusa.


### B02-L05h — verifica anonima produzione 0.1.6 e criterio Yoast (04/12/2026)
Run 47328114274 job 145024439153: root HTTP 200, H1/main unici, 6 schede landing, asset 0.1.6, otto percorsi, 5 conteggi baseline, canonical root e index. Olivo 76, pagina 2/7, Oleaceae 2 (Olea e Fraxinus, escluso Elaeagnus), Gv 15:5 1, H2132 1, ebraico 4, header 76, H7021 relazionale 2 schede con stato/evidenze; tutte 200 e noindex/follow HTML+header, no-store. Legacy 200; anteprima senza nonce e nonce fittizio 403, duplicati 400, nessun body candidato. Tempi singoli root 1.245 s, ricerche 1.307–1.997 s, non carico. Unici 8 FAIL canonical omessa su 8 ricerche noindex. Specifica ufficiale https://developer.yoast.com/features/seo-tags/canonical-urls/functional-specification/ e https://yoast.com/help/canonical-urls-in-yoast-seo/ confermano omissione intenzionale sulle pagine noindex. Corretto esclusivamente criterio workflow: root canonical unica, risultati noindex senza canonical; nessun cambio al plugin 0.1.6. Esito riesecuzione non ancora disponibile. Restano test mobile reale, filtri combinati ulteriori, autenticato non-admin/nonce, cache tra sessioni e rollback/restore. Nessuna chiusura formale senza riserve e approvazione. A1–A8 e B01 preservati.

### B03-L01 — ricognizione preliminare in sola lettura
In preparazione del modello #8773, hub-audit runtime: shortcode pdb_hub_index/pdb_hub_related/pdb_atlante presenti, template candidate true, manifest SHA256 40c85b2fc940eea365b77deaae8f7b952816db310719a2a50c974c45ea0f5e3d (JSON decodificato, non byte file). Otto hub pubblici/slug coerenti, membri risolti #778 15/15, #8770 15/15, #8771 26/26, #8772 33/33, #8773 25/25, #8774 26/26, #8775 32/32, #8776 17/17; non verifica scientifica o HTTP di ogni membro. Nessuna modifica WordPress, WPVibe, immagini, dati o tema. L01 modello e proposta da approfondire; non autorizza applicazione.


### B02-L05h — accettazione anonima 0.1.6 completata con riserve (04/12/2026)
Run 47329180293 job 145028090567 completed/success, 93 PASS e 0 FAIL, 13 GET. Root 200, canonical unica/index; query 200/noindex/follow/no-store/canonical omessa; legacy 200; preview 403/403, duplicati 400. Versione asset 0.1.6 confermata. Root 1.065 s, ricerca 0.934–1.735 s; misure singole. Suite live anonima chiusa positivamente, B02 operativa; non attestare chiusura senza riserve: mobile reale, autenticato non-admin/nonce, cache tra sessioni, filtri combinati ulteriori, carico e ripristino non verificati. Nessun aggiornamento plugin.

### B03-L01 — modello editoriale #8773 istruttoria completata
Lettura pagina via ewpa/get-page in sola lettura (atlas-get non supporta page #8773); HTTP 200, canonical unica/index, H1 unico, 71 link complessivi, manifest 25/25. Snapshot integrale corpo e metadati pubblici salvato (blob 62043ccb97ef216c28234d9f75fcebfc6918d3bf), modello in grilli-caiola-bibbia/FASE_B_B03_L01_MODELLO_EDITORIALE_2026-12-04.md. Tema già supporta schede tabellari mobile via CSS/JS, nessuna riscrittura proposta senza prova. Audit strutturale e proposta di collegamenti, non revisione completa delle fonti o test browser. Duke pp. 355–356 non individuato univocamente, nessun link inferito. Proposta richiede approvazione per applicazione; riserve A/B01/B02 preservate. Nessuna modifica WordPress, tema/core, immagini, WPVibe o dati scientifici.


### B03-L02 — istruttoria e proposte conservative #778/#8770 (04/12/2026)
Lette integralmente pagine e metadati, HTTP 200/H1 unico/canonical/index corretti. #778 sette voci, #8770 quattro voci; preservate tutte le distinzioni filologiche e tradizionali. Verificata #218 Dt 8:8 (start/end 8/8) e corretto in proposta il testo del link, mantenendo contesto 8:7–8; nota orzo coerente con #218; scope col, intro uniforme e sei link tematici con destinazioni HTTP 200. Lv 23:40 e Ne 8:15 HTTP 200. Baseline JSON e proposte HTML integrali per entrambe, verbale FASE_B_B03_L02_REVISIONE_2026-12-04.md. Titoli/URL/SEO/immagini immutati, nessuna modifica WordPress. Non ricollazionati tutti i riferimenti primari, non verificati tutti i link originali, mobile/browser e applicazione aperti. Lookup Tel Rehov e miele senza risultati, nessuna associazione inventata. Tutte le riserve precedenti preservate. Proposta da approvare; nessuna WPVibe o immagine, nessuna scrittura scientifica.


### B03-L03 — istruttoria e proposte #8771/#8772/#8773 (04/12/2026)
Lettura integrale e snapshot delle tre pagine pubbliche, HTTP 200/canonical/H1/index coerenti. Indici espliciti #8771/#8773 proposti (assenti in HTML HTTP), indice #8772 preservato e ampliato di un'ancora; 22 scope col, nove rimandi tra hub, cinque link puntuali verificati (#1035, #4035, #2324, #5456, #218 già verificata L02). Tutte le righe e i link originali conservati, ancore staticamente univoche e risolte; nessuna variazione scientifica/SEO/copertine. Tre baseline JSON, tre proposte HTML e verbale FASE_B_B03_L03_REVISIONE_2026-12-04.md. Non verificati tutti i link originali, fonti primarie, browser/mobile e rollback; riserva Duke L01 mantenuta. Uniformare indici L02 prima dell'applicazione coordinata. Nessuna modifica WordPress, WPVibe, tema o nuove immagini. B03-L04 successivo #8774/#8775/#8776; approvazione applicativa distinta.


### B03-L04 — istruttoria e proposte #8774/#8775/#8776 (04/12/2026)
Acquisite integralmente tre pagine e metadati; #8776 baseline 01/12 19:53:43, 16 righe e sei sottosezioni etnobotaniche. HTTP 200/canonical/H1/index coerenti. Conservati contenuti scientifici, grafie e codici, cautele tossicologiche; equivalenza corpo normalizzato verificata al netto dei soli interventi editoriali. Link puntuali #2315 Sorokin 2018 e #2069 Dafni–Böck 2019 (DOI e corpo scheda corrispondenti, HTTP 200), 34 scope col, dieci rimandi tematici verificati, indici #8774/#8775 preservati e ampliati, #8776 nuovo indice dopo avvertenza. Tutte le tabelle/righe e URL originali conservati; ancore univoche e risolte staticamente. Tre baseline JSON, tre proposte HTML e verbale FASE_B_B03_L04_REVISIONE_2026-12-04.md. Non ricertificati fonti primarie e attualità clinico-regolatoria, tutti i link originali, mobile/browser e rollback. Otto hub con proposte; B03-L05 #8767/#2035 e consolidamento, non applicazione. Nessuna modifica WP, tema/core, immagini, WPVibe o dati scientifici; riserve preservate.
