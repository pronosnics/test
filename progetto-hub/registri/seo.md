# SEO e dati strutturati

Esaminare sitemap, canonical, breadcrumb e dati Search Console.

## Lotto 3
Letto search-seo.php attivo: ricerca con ranking per titolo/metadati e normalizzazione di traslitterazioni; limite 100 risultati, fallback su max 10000 righe. Redirect ricerca WP nativa verso /atlante/; mantenere unico ingresso atlas_q/atlas_area. Head anteprima mostra canonical homepage. Hook Yoast archivi in tema da conservare. Non sono stati verificati sitemap pubblica, Search Console o indicizzazione. Non introdurre nuovi URL prima della matrice intenti.

## Lotto 6 — 28 novembre 2026
Configurati su #8767 titolo Percorsi tematici | Piante della Bibbia, descrizione originale, schema CollectionPage; canonical predefinito, nessuna modifica a URL esistenti. Verifica SEO pubblica rinviata alla pubblicazione.

## Lotto 8 — 28 novembre 2026
#8770: title e description Yoast confermati dalla lettura dedicata, schema WebPage, canonical personalizzato non impostato, focus non impostato; permalink temporaneo ?page_id=8770 finché bozza. Canonical e indicizzazione da verificare dopo pubblicazione.

## Lotto 9 — 28 novembre 2026
#8771 Yoast title/description e WebPage impostati, verificata lettura dedicata; canonical personalizzato non impostato, focus non impostato; verificare permalink/canonical dopo pubblicazione.

## Lotto 10 — 28 novembre 2026
#8772 title/description Yoast e schema WebPage impostati, title e description verificati tramite lettura dedicata. Canonical personalizzato non impostato; verifica pubblica futura.

## Lotto 11 — 28 novembre 2026
#8773 title/description Yoast e schema WebPage impostati, title e description verificati tramite lettura dedicata. Canonical personalizzato non impostato; verifica pubblica futura.

## Lotto 12 — 28 novembre 2026
#8774 title/description Yoast e schema WebPage impostati, title e description verificati tramite lettura dedicata; canonical personalizzato non impostato.

## Lotto 13 — 28 novembre 2026
#8775 title/description Yoast e schema WebPage impostati, title e description verificati tramite lettura dedicata; canonical personalizzato non impostato.

## Lotto 14 — 28 novembre 2026
#8776 title/description Yoast e schema WebPage impostati, title e description verificati tramite lettura dedicata; canonical personalizzato non impostato.

## 16B.1 — Audit SEO delle nove pagine (28/11/2026)

Yoast dedicato 9/9 verificato. Il get-content generico restituisce SEO vuoto sulle bozze e valori discordanti per #778: non usare tale campo come prova dei valori Yoast. Tutti i titoli e le descrizioni dedicati presenti dopo l'intervento; 8 focus nuovi via ewpa/update-post-meta (_yoast_wpseo_focuskw), uno preesistente conservato, 9/9 riletture Yoast positive. Intenti editoriali:
| ID | Focus | Intento |
|---|---|---|
| 778 | sette piante della Terra Promessa | elenco Dt8:8 e tradizione |
| 8770 | quattro specie di Sukkot | rituale e testo Lv23:40 |
| 8771 | cereali e legumi nella Bibbia | colture alimentari |
| 8772 | spezie e resine nella Bibbia | aromi, merci, culto |
| 8773 | alberi da frutto nella Bibbia | frutteti e prodotti |
| 8774 | identificazioni botaniche controverse nella Bibbia | alternative e criteri |
| 8775 | nomi delle piante nella Bibbia | lessico e forme antiche |
| 8776 | medicina storica delle piante della Bibbia | storia, evidenze, sicurezza |
| 8767 | percorsi tematici delle piante della Bibbia | indice di navigazione |

Meta description #778 esplicita interpretazione tradizionale del miele; titolo/description #8774 precisati (dicocco/spelta); titolo/description #8767 aggiornati. Rilettura 9/9 verificata; canonical personalizzati null, noindex null (default), nofollow false, stati e permalink invariati; bozze non pubblicate e nessun cambio indicizzazione. Open Graph title/description renderizzati via Yoast per 9/9, valori custom null; X renderizzato null, output pubblico non verificato. Schema WebPage per 7 hub draft, default per #778, CollectionPage per indice. Non introdotto markup duplicato. Nessuna certificazione di score: Yoast restituisce na. HTTP web home/sitemap/#778 non accessibili; sitemap MCP cURL tunnel 403; atlas-public-audit #778 non supporta pagina. Non verificati HTML meta, OG image, JSON-LD attuale, sitemap effettiva. Search Console collegato via OpenSEO, proprietà selezionata e siteOwner; ispezione 3/3 URL indicizzati e canonical Google=utente: home crawl 24/11 16:32:37 UTC, Atlante 22/11 04:42:58 UTC, #778 28/11 19:16:07 UTC. Home rich results Breadcrumb FAIL: itemListElement mancante, crawl precedente all'attivazione nuovo tema; da verificare output attuale, non attribuire automaticamente al nuovo tema. Nessun test live GSC né richiesta indicizzazione effettuata. Mobile verdict non specificato. Prossimo: QA sorgenti e live 16C, verifica post-pubblicazione 16D.

## 16C.1 — integrazione audit pubblico
OpenSEO crawl home f5f397d9-ac25-450c-81d5-d9dc1a6e4e87 e #778 c8f8c22d-3b33-4701-9c27-b1b120bfcb94: campioni 10/10 HTTP 200, H1 singolo, ALT presenti, indexable e inSitemap per pagine campionate; #778 meta description pubblica corrispondente al valore aggiornato. Accesso pubblico disponibile tramite questo crawler autorizzato, non via precedente MCP HTTP. Sitemap integrale, canonical/robots/schema nel DOM corrente e URL futuri delle bozze non verificati. GSC breadcrumb storico da riverificare dopo crawl nuovo tema.

## 16D.1 — SEO pilota #8770 (28/11/2026)
Yoast post_status publish, titolo, descrizione e focus preservati, canonical_rendered identico al permalink, noindex null/nofollow false, WebPage. Crawl pubblico OpenSEO bd9913d8-9878-4e4a-aa9a-1443f0366ec6: 10/10 HTTP 200, #8770 H1 1, indexable, inSitemap, 1 immagine con ALT, 29 link interni. Info titolo 61 caratteri vs soglia indicativa 60; mantenuto per chiarezza. Crawl limitato 10 URL, 622 non visitati. Non certifica indicizzazione Google né schema completo.

## 16D.2 — crawl pubblico dei tre nuovi hub (28/11/2026)
Audit OpenSEO cereali 13ea1a01-06e0-4890-969a-f57874642f43, spezie 01b0aa4e-add6-447e-89aa-2d6ab4a6b4ef, fruttiferi 88831d72-db5e-4c06-9230-1e2d5b1c3c3d: completati, 10/10 HTTP 200 ciascuno (campioni potenzialmente sovrapposti). Tutti e tre gli hub HTTP 200, H1 unico, 1 immagine e 0 ALT mancanti, isIndexable/inSitemap true, title/meta presenti, link interni 37/44/39. Canonical Yoast renderizzato corrispondente; non prova indicizzazione Google o schema completo. #8771/#8772 confronto pre/post SEO esatto; #8773 metadati riletti corretti ma confronto esatto non conservato per limite chiamate.

## 16D.3 — crawl pubblico ultimi tre hub (28/11/2026)
Audit OpenSEO #8774 74c004b4-a296-4acc-90a5-52281d4dbeb9, #8775 770bb613-b48d-4f98-970f-bdff88cbc490, #8776 20943cf8-7ccb-4958-899b-1bd31a9fd7e3. Tre URL HTTP 200, H1 1, ALT presente, indicizzabili, title/meta presenti; link interni 39/45/30. Sitemap true per #8774/#8775, false per #8776 al primo crawl. Ability sitemap diretta bloccata 403 tunnel; da ricontrollare dopo indice, nessuna conclusione sull'indicizzazione Google. Canonical Yoast coerente, metadati preservati.

## 16D.4 — collaudo indice e sitemap (28/11/2026)
Audit pubblico 3633ab2d-dba0-4086-8640-a296b7190d20 completato 20/20 HTTP 200: tutti gli 8 hub + indice e homepage inclusi, H1 unico, nessun ALT mancante, isIndexable/inSitemap true. Indice 8 immagini e 17 link interni. Nuovo crawl medicina 1d7a770d-1a3c-4a63-9917-e30c3cd05801 completato 10/10 HTTP 200: #8776 sitemap true, riserva precedente risolta. Canonical indice Yoast coerente, CollectionPage configurato, non verifica del JSON-LD completo. Indicizzabilità non equivale a indicizzazione Google.

## 16E.5 — baseline Search Console (28/11/2026)
Ispezione 9 URL tramite proprietà Search Console collegata: #778 PASS, «Inviata e indicizzata», crawl mobile 28/11/2026 19:16:07 UTC, canonical Google e dichiarato identici. #8770–8776 e #8767: NEUTRAL, URL sconosciuto a Google, nessun crawl registrato. È una lettura dello stato storico, non test live o richiesta di indicizzazione. Le otto pagine appena pubblicate risultavano tutte in sitemap e indicizzabili nel crawl precedente. Ricontrollare dopo acquisizione Google.

## 16E.8 — catalogo Atlante e parametri (28/11/2026)
#131 introduzione aggiornata, meta description attuale (schede botaniche, passi, nomi, fonti, usi storici e percorsi); title/focus/canonical/robots/schema invariati, shortcode unico. Snapshot prima/dopo in lotto-16e-qa. Crawl 222a28c0-8967-4d80-bf7e-e0b1042f38a9 conferma nuova description pubblica, HTTP200/H1 unico/indicizzabilità/sitemap. Varianti ?atlas_area=pdb_plant&atlas_q=Olea e ?atlas_area=pdb_quote rispondono 200 con contenuti aggregati differenti, indicate come indicizzabili ma non in sitemap. Da verificare canonical/noindex effettivi nel DOM e strategia faceted search; nessuna modifica robots o canonical applicata.

## 16E.9a — ulteriori filtri
Nomi antichi, medicina e fonti HTTP200, H1 unico, meta description catalogo corretta, non in sitemap ma isIndexable true nel crawler. Rimane verifica canonical/robots effettivi e politica URL parametrici distinta dalle schede canoniche. Non modificato SEO o robots.

## 16E.9b — candidato SEO ricerca
Noindex circoscritto alle ricerche testuali non vuote /atlante/ tramite Yoast/core; canonical e aree invariati. Da verificare HTML pubblico post-installazione, evitare noindex generalizzato del catalogo.

## 16E.9c — verifica ricerca post-rilascio
Crawler conferma ricerca testuale Olea isIndexable=false, non in sitemap; catalogo base isIndexable=true/inSitemap=true; piante pagina 2 e fonti pagina 172 indicizzabili ma non in sitemap. Non certifica canonical effettivo o direttiva robots precisa; verificare HTML e strategia pagine faceted. SEO Lighthouse 100 su home, catalogo, indice e fruttiferi (desktop/mobile).

## 16E.10a — parametri e ricerca
Le ultime pagine delle cinque aree risultano indicizzabili secondo crawler e non in sitemap. Query sintetica isIndexable false, come Olea. Non prova canonical e robots effettivi nel DOM: accesso web diretto non disponibile. Nessuna modifica SEO.

## 16E.11 — nuova ispezione Search Console e schema
2/9 indicizzate: #778 e indice #8767, acquisito 28/11 21:22:32 UTC; 7 nuove ancora sconosciute. Canonical dichiarati e Google coincidenti per le due. Home, Atlante e mirto indicizzati con crawl storici. Home Breadcrumb FAIL itemListElement del 24/11 prima del tema attuale; nessuna prova di persistenza. Yoast 9/9 canonical_rendered corretti, noindex default, nofollow false, descrizioni presenti, indice CollectionPage, sette WebPage, #778 default. JSON-LD live non acquisito; nessuna modifica. Report search-console-finale-2026-11-28.json e COLLAUDO-16E11-2026-11-28.md.
