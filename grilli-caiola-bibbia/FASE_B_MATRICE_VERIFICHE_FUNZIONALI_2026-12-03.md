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


## B02-L02 — candidato motore ricerca, 03/12/2026
| ID | Esito |
|---|---|
| B02-F08 | Campo/token esatto, menzione qualificata dei sinonimi, fold greco/ebraico/traslitterazione, token Strong solo titolo/lexicon_ref del lemma con pertinenza non verificata |
| B02-F09 | Intervalli primari riconciliati con metadata, discontinuità preservate, varianti canoniche non assimilate; copertura parser e alias da completare |
| B02-F10 | Provider SELECT preparate e limiti espliciti, post_status publish e password vuota, recheck, paginazione stabile; nessun hook/DDL/scrittura |
| B02-F11 | CI 47095820841: 55/55 per PHP 7.4.33, 8.0.30, 8.4.28; fixture G02 3758 record, password non esportata (assunta vuota solo fixture) |
| B02-F12 | CI 47095709205: 15/15 reali WP 7.1.5/PHP 8.3.37/MariaDB 10.11.20, 205 record bulk, 61 SELECT, zero fail; 180 asserzioni positive complessive finali, 70 controlli distinti |
| B02-F13 | Aperto: indici fisici, collation, EXPLAIN, costi scansione body, concorrenza oltre recheck, copertura versetti e Unicode, integrazione shortcode/SEO/UI; nessun rilascio |
L01 chiusa con riserve (commit d41b24f51b67c232f6e664a5fbfc4c85eb6862a5). Branch pdb-b02-l02-search-candidate, engine blob 9c63f50f29b43fbde247fd36bf037b4ca7b95091, provider 581db98dbfe1eef6987899d0286b01a4f9cd1cf0, README 2ee18562348c06b659b4ae9d41e3fb56889b5ec0. Originale ZIP verificato 44/44 file intatti, manifest GitHub b89961d59b53156f53b3dd75f4cb1457c51556cd; byte originali non caricati su GitHub, riserva di conservazione prima di rilascio. Errori fixture intermedi documentati, non conteggiati nei risultati finali. Journal 38a3c5b4c43147c3ffdb462cd15dcbf75cfce087 blob 6bed8af64656639a17023aeb8cd368203da8f430, rilettura identica. Nessun deploy, nessuna modifica WordPress/tema/core/dati, WPVibe, immagini. B02-L02 candidato in attesa approvazione, L03–L05 non avviati. B01-L03b aperta attesa conferma sblocco, B03–B08 non avviati. Tutte le riserve scientifiche precedenti conservate.


## B02-L03 — componente relazionale, 03/12/2026
| ID | Esito |
|---|---|
| B02-F14 | PASS: stessa riga identification per pianta/passo/lemma/fonte/certezza; null espliciti, tre famiglie di relazioni separate; nessuna inferenza tra tabelle |
| B02-F15 | PASS: endpoint pubblici del CPT corretto e non protetti; #1056–1059 bloccate; sei relazioni #4280–4285 di bozza #5599 escluse dalla visibilità, non cancellate; #1055/#4108 separate; #775 466/466 |
| B02-F16 | PASS: snapshot G02 3758 record, 8661 relazioni; 750 identificazioni, 500 passo–lemma, 7401/7411 citazioni ammissibili. Password vuota assunta solo nella fixture; non censimento live |
| B02-F17 | PASS: provider SELECT preparate, allowlist, cap espliciti, paginazione stabile e proiezioni dedup con relation_ids, ripetizione snapshot; non transazione, no claim/locator restituiti |
| B02-F18 | CI 47097810652: 55/55 L02 + 41/41 L03 ciascuno su PHP 7.4.33, 8.0.30, 8.4.28. CI 47097660137: 15/15 reali WP 7.1.5/PHP 8.3.37/MariaDB 10.11.20; 48 SELECT prima di fixture mutazione, cambiamento concorrente osservato rifiutato. 303 asserzioni finali, 138 nuove L03, 56 nuovi controlli distinti |
| B02-F19 | APERTO: faccette famiglia/Testamento/libro/tipologia/uso/evidence, composizione testo L02 e relazioni prima di paginazione, prestazioni/indici/collation live, renderer/URL/SEO L04. L03b proposto prima di L04. |
L02 approvato e chiuso con riserve, commit 04af21e211028bf187b5377c9a0f00364b6aa481. Branch pdb-b02-l03-relational-candidate, engine L02 e provider invariati; relational-filters blob 4b6bead61023ac83961281e335a624f401f68492, relational-provider 8f9877da3df0623f843bb7662f3eac20a2ee3059. Oracle iniziale 7407 corretto a 7401 dopo riconciliazione sei relazioni draft, codice immutato. Esempio #4 rettificato: Isaia 38:21, non Genesi 3:21. README L03 commit 76cb416425523e710c056025e79d18a5361740f9. Journal 87bce04dec989e24d0c4b9b06bb907c3abded0f8 blob c1fda6bdb7e58c1e440d8a48839a046e16769bbf, rilettura identica. Nessun deploy, zero scritture WP/core/tema/dati, WPVibe, immagini. B02-L03 aperto per completamento, L04/L05 e B03–B08 non avviati. B01-L03b attesa sblocco, nessun retest HTTP. Tutte le riserve precedenti preservate.


## B02-L03b — faccette e composizione ricerca, 03/12/2026
| ID | Esito |
|---|---|
| B02-F19a | PASS candidato: family_id dalla tassonomia pdb_family; libro raw/alias L02, Testamento raw/gruppi espliciti, tipo fonte raw, uso non medico e storico come menzioni, parte/evidenza raw. Nessuna inferenza clinica o canonica. |
| B02-F19b | PASS: faccette e testo sulla stessa riga e sull'estremo esplicito, prima di dedup/rank/paginazione; evidence_matches conserva relation_id e matched_endpoint_id, nessuna traversata inferenziale. |
| B02-F19c | PASS: snapshot G02 3758 record/8661 relazioni; gruppi etichette AT 328, NT 58, deuterocanonici espliciti 2, apocrifi 2. #152/#153/#155/#135/probabile restituisce #3; consolidata zero. Family/use/evidence su fixture dichiarate e WP effimero, non censimento live. |
| B02-F19d | PASS: CI 47100329912, 135/135 per PHP 7.4.33,8.0.30,8.4.28 (55+41+39); CI 47100370062, 15/15 WP 7.1.5/PHP 8.3.37/MariaDB 10.11.20; 112 SELECT prima di mutazione fixture, cambio snapshot osservato rifiutato. 420 asserzioni finali, 132 nuove, 54 nuovi controlli distinti. |
| B02-F19e | APERTO per rilascio: costo doppio snapshot/scansione body, indici fisici, collation, EXPLAIN e benchmark live, recheck non transazionale, renderer/escape, URL/UI/SEO e conteggi faccette non implementati. Originale ZIP non trasferito integralmente a GitHub. |
Branch pdb-b02-l03b-faceted-candidate; faceted-search blob ed91a18e9378b33c73e8e8d5ce942a8458fc6892, provider 42fb8c1cef28b928e72a3d2ec916725d66cb2ef9, README 3f946b70a32a082766c28e9958fdee225622361e. Journal L03 aggiornato 5d0349c1fdbdaeba7054ba4a34e9f39262b0c263; journal L03b 3d3da420f1c38b834a5a45af83babe24757c740c blob 6c808fa7d66884c5db095fbcc50b4d69fb4d8ea9, riletture identiche. Candidato L03b collaudato, chiusura complessiva L03 da approvare con riserve e autorizzazione distinta L04. Zero scritture WordPress/core/tema/dati scientifici, WPVibe, immagini. B01-L03b attesa conferma sblocco, nessun retest HTTP. A1–A8 chiuse, L04/L05 e B03–B08 non avviati. Tutte le riserve precedenti mantenute.


## B02-L03b — confronto candidati (03/12/2026)
Rilevata duplicazione di sviluppo rispetto al journal L03b già esistente (blob 6c808fa7d66884c5db095fbcc50b4d69fb4d8ea9). Nessuna sovrascrittura o fusione. Il branch preesistente pdb-b02-l03b-faceted-candidate rimane la baseline proposta per L04: sorgenti riletti, 420 asserzioni riconfermate da run 47100329912 e 47100370062. Supporta text_scope su estremo, evidence_matches, alias libro, gruppi espliciti etichette Testamento, parte medicinale, caricamento condizionale e cap dati serializzati 16 MiB. Il branch alternativo pdb-b02-l03b-facets-candidate ha 427 asserzioni positive (138/138 per PHP 7.4/8.0/8.4 +13/13 WP reale), run 47101062835 e 47101172773, 112 SELECT prima della fixture mutazione; non sommare i due totali. Alternativa con filtro medicine_plant_id e menzioni storiche più ampie, ma senza text_scope e cap aggregato, tutti i CPT caricati: non sostituisce la baseline. Conservare come confronto, valutare filtro pianta medicinale separatamente, nessun merge automatico. Verbale confronto 651e8d865bf18cc872a5f34aaddc3d9a3ab3bd72 blob dab64c588b7adbb39d379aac9e480b4941d865f3, rilettura identica. Chiusura L03 e scelta baseline da approvare; L04/L05 non avviati. Riserve performance, indici, collation, recheck, URL/renderer e conservazione ZIP integrale invariate. B01-L03b attesa conferma sblocco, nessun HTTP. Zero modifiche WP/core/tema/dati scientifici, WPVibe, immagini. Tutte le riserve precedenti preservate. Prima di ogni nuovo lotto rileggere journal e roadmap main.


## B02-L03b — riconciliazione candidati esistenti (03/12/2026)
Verificata presenza di due branch distinti derivati da L03, senza modifiche ai quattro componenti L02/L03 ereditati. Riferimento proposto: pdb-b02-l03b-faceted-candidate già documentato, con scope esplicito, gruppi etichette bibliche, evidence_matches e budget serializzato. Alternativo pdb-b02-l03b-facets-candidate preservato, non unito né cancellato; contratto diverso, include medicine_plant_id e menzioni su activity/indication, non attribuibili al riferimento. Run riferimento 47100329912 135/135 per tre PHP e 47100370062 15/15 reali, 420 positive (132 nuove L03b); alternativa 47101062835 138/138 per tre PHP e 47101172773 13/13 reali, 427 positive; conteggi separati, non sommare. Log riaperti, nessun nuovo run. Riconciliazione commit a24f8b6ecca98d2bbd1a485dadc962d9230b422a blob da3d3b9aa4a8f68f85e09fb9e911e7f95a9e4028; journal L03b commit 432a9c9852a5aa3f7f6d7a032f55538f2eeac28a blob b258cf7fb8c54c8a8e36c70a2be9159dbff963f5; riletture identiche. Chiusura complessiva L03 e scelta riferimento da approvare; L04 non avviato. Tutte le riserve precedenti preservate, nessuna modifica codice/WP/tema/dati scientifici, WPVibe, immagini o HTTP live.

 
## B02-L04 — interfaccia candidata e retest B01-L03b (03/12/2026)
Autorizzazione utente B02-L04 e controllo server-to-server. Branch isolato pdb-b02-l04-interface-candidate da pdb-b02-l03b-faceted-candidate, alternativo preservato senza merge. PHP/CSS/JS separati, nessun hook/endpoint/installazione; palette letta dal tema attivo pdb-erbario-biblico-1-1-2, GET namespaced, filtri contestuali progressivi, schede 1/2/3 colonne, paginazione, recheck stato/tipo/password/permalink. 46/46 nuovi controlli per PHP 7.4.33, 8.0.30, 8.4.28 (138 esecuzioni); run 47104402309 e retest 47104898681 success, regressioni precedenti superate, non sommare rerun. Chrome 158: 55/55 verifiche sintetiche, 320/360/390/768/1280 px senza overflow orizzontale, run 47104898312 success; primo run 47104767025 failure per misura viewport/clientWidth, rettifica ecaadde789a93b6ba550c63bee1ce50393bc6975. Non certifica tema reale, telefoni, Safari, accessibilità completa o prestazioni live. Restano recheck evidence, policy URL/SEO, URL percent-encoded, filtri/etichette, benchmark, integrazione WordPress; nessun deploy. README commit 6684f4379df8ac4c2b32a3cd73c79f74810734c1; journal commit 77451970451973c24418ea9b72d08f75850ef5d2 blob 1fd7ede73cde6b4a872547a315334a89e83b235f riletto integralmente. B01-L03b: Diagnostics 0.1.1 DOM/DNS attivi; homepage 302 verso / loop; sitemap http-audit 200 due volte hash identico ma sitemap-audit 302 verso sé stessa; robots non consentito; cURL 56/403 non osservato, sblocco generale non certificato, B01-L03b aperta. A1–A8 chiuse, riserve scientifiche/tecniche, BIB-R05, orfane bloccate, bozze, Capua preservate. B02-L04 candidato testato ma integrazione e rifiniture aperte; L05 e B03–B08 non avviati. Zero modifiche WP/core/tema/dati scientifici, WPVibe, immagini.


## B02-L04b — integrazione e rifinitura del candidato (03/12/2026)
Autorizzato con "Procedi" dopo L04. Branch isolato pdb-b02-l04b-integration-candidate da pdb-b02-l04-interface-candidate. Core e motori L02/L03/L03b invariati. Tavole featured image già associate (attachment pubblico compatibile, URL same-origin, lazy loading, alt registrato, no crop); metadati scientifici ammessi per CPT; dettagli delle singole identificazioni corrispondenti con stato, estremi pubblici e localizzatore. SELECT mirata cap 240 relazioni per pagina, doppia lettura, nuova esecuzione provider relazionale e confronto; non atomico, costo da misurare. Percorsi locali percent-encoded validati. WP reale effimero 7.1.5/PHP 8.3.37/MariaDB 10.11.20: run 47106552010, 24/24 nuove verifiche, 46/46 regressione L04, 88 SELECT prima della fixture mutazione, zero scritture osservate; due run 23/24 per aspettativa URL senza sottodirectory, corretto test non validatore. Chrome 158 run 47106466547: 84/84 (55 ereditate, 29 nuove), 320/360/390/768/1280 px senza overflow anche con evidenze aperte, focus link, no-JS enhancement a 390. Tre CSS effettivi del tema attivo acquisiti via pdbdiag e SHA256 verificati; fixture sintetica separata da WP reale, non tema completo. README commit 5d98138c8df6d697f8b8d856069ba7e8dabbb164; journal commit b2dcf9697740d8402ed0ed0d416678126480da9e blob 2cb2bfdc6521f46f043b7dd91aab90bdf7c577b7 riletto integralmente. B01 retest homepage e sitemap 302 redirect verso sé stesse, sblocco generale non certificato. Nessun deploy; L04c gate integrazione tema completo, prestazioni, URL/SEO, dettagli claim, audit immagini e accessibilità; riserve precedenti invariate, A1–A8 chiuse, BIB-R05, orfane bloccate, due bozze, Capua esclusa. L05/B03–B08 non avviati. Zero modifiche WP/tema/core/dati scientifici/immagini/WPVibe.


## B02-L04c — candidato installabile di anteprima privata (03/12/2026)
Autorizzato con "Procedi" dopo L04b. Branch isolato pdb-b02-l04c-preview-candidate. Tema padre rifiutato dal gestore pdbtheme, ZIP tema 1.1.2 presente in Libreria ma raw non materializzabile; scelta alternativa plugin separato PDB Atlante — Anteprima B02 0.1.0, utilizza header/footer del tema senza sostituirlo. Core 0.2.15 invariato, backup 12:02:30 CET 5/5 componenti nei metadati (non file/ripristino). Gate GET pagina #131 atlante, tema esatto, cinque CPT, manage_options e nonce, query raw allowlist e duplicati, preview privata noindex/no-store/no-referrer; canonical/redirect limitati alla preview; cache prima del bootstrap e Yoast reale non certificati. ZIP SHA256 3fe23c430f7976133318f4b2e687aa611bf3e67c781e935c3b32a2eeaf98ccd9; run 47108828839 artefatto 15720364569 scadenza 02/01/2027, archivio esterno con ZIP interno. Attivazione esclusivamente WP effimero: 25/25 query, 21/21 WP, 46/46 e 24/24 regressioni, totale 116/116. Motore 9 SELECT zero non-SELECT; shell 21 SELECT +2 INSERT wp_options tracciati a cache CSS personalizzato e stili blocchi core, nessuna scrittura scientifica, tre run precedenti falliti conservati; fixture usa header/footer/style.css reali con functions stub, non tema completo. Benchmark G02 sintetico 3758 CPT/3756 pubblicati, 750 identificazioni, 6825 meta, testo 2240 byte: run 47109394872 15/15, zero non-SELECT, mediana browse 262,57 ms/140 SELECT, pianta 20,06/38, relazione 338,17/369, fonte 269,26/110, nessun match 197,76/115, picco 61341696 byte; due run falliti per permalink fixture configurati dopo CPT, corretta fixture; costo relazionale da ottimizzare, no performance live. Tavole medium #129/#152/#143 verificate ID coincidenti e hash locali; #9870/#9851/#9831 assenti. HTTP home/atlante/sitemap 200, canonical corretto, sitemap XML struttura valida 12 voci, successivo audit offset10 302 loop; sblocco generale non certificato, B01 aperta. README 3147290007731777c8501fcfcab59612168620aa; journal a5ee74c71f02e0441658ddaa4d0ad4a568261f51 blob 4e8fd53296279c0a2a34792e2b2f8a0fb4565000 riletto integralmente. Necessaria approvazione distinta del pacchetto e scelta architettura, verifica backup/cache prima dell'eventuale installazione e prova privata, nessuna pubblicazione. Tutte le riserve precedenti, A1–A8 chiuse, orfane bloccate, due bozze, BIB-R05, Capua esclusa; L05/B03–B08 non avviati. Zero modifiche live WP/core/tema/dati/media/WPVibe.
