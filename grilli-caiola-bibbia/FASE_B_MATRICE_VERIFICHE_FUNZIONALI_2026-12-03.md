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
