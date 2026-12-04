# Fase B — consolidamento L06 e ritorno roadmap generale (04/12/2026)

Sola lettura WordPress, GitHub. Roadmap e matrice rilette, fasi A1–A8 chiuse con riserve. Non confondere L05 SEO con B02-L05. L04–L05 SEO: 12 fonti, 16 campi (10 titoli, 6 descrizioni), 74 occorrenze link preservate, nessun intervento scientifico. PDB Bibliographic SEO 0.1.0 collaudo campionario precedente; non trasformare stima 1382 o registro 629 in correzioni effettive. #6244/#6246 duplicazione specifica risolta; sei ellissi specifiche corrette; #8995 e riserve globali aperte.

## Ricognizione live
Diagnostics 0.1.2, DOM/DNS, tema 1.1.2, pending null. Menu primary 7 voci e 11 pagine candidate pubbliche, 3 shortcode, 8 hub con 189/189 associazioni risolte (non 189 destinazioni HTTP certificate); manifest runtime SHA256 40c85b2fc940eea365b77deaae8f7b952816db310719a2a50c974c45ea0f5e3d invariato. 13 URL HTML base/hub/metodo/archivio + 5 aree Atlante + fonte #775 = 19/19 HTTP200, H1 singolo, canonical unico, index/follow. Aree canonical verso /atlante/ (non self); le cinque aree non equivalgono a filtri di ricerca combinati. #775 469 occorrenze link nel main, non numero relazioni scientifiche. Homepage contiene link ai tre hub storicamente segnalati; indice percorsi contiene link 8/8 hub, tutti 200 senza redirect nella sessione. Sitemap index 200, XML struttura valida secondo parser (non XSD), 12 sitemap figlie dichiarate, non tutte nuovamente rilette. Nessun redirect o correzione giustificati in questo campione. Intermittenza storica 302/404, SEO-R01 #2094, audit globale link e sitemap figli aperti. Web esterno per /atlante/ e /percorsi-tematici/ non accessibile; nessuna inferenza HTTP esterna. Non collaudo browser/JS/CSS, link figli non tutti visitati.

Evidenze integrali rilettura identica:
- FASE_B_L06_HTTP_BASE_2026-12-04.json commit 22ce3f754c40597da83da7aa701ca9f48bd95e14 blob 0f84f294383a89cdd0906324d50a1fc66fbe9e1a.
- FASE_B_L06_HTTP_HUB_2026-12-04.json commit 4d2459721d75c971f307278e79335aed2304f0e0 blob e9e909600814c895db375c1fbec03e8355b5c4c5.
- FASE_B_L06_HTTP_AREE_2026-12-04.json commit 4f8f0b803b93f44aa995c4b04b5c1d13fcd2c5f0 blob 83fcd38a8936bbbf6331b7eb9f18fa827502e9c3.

## Roadmap consolidata (proposta di priorità, non nuova autorizzazione)
| Fase | Stato | Residuo |
|---|---|---|
| B01 | diagnostica live; campione principale positivo | chiudere perimetro B01-L03b/L04 dopo ricognizione redirect intermittenti, link destinazioni, sitemap figli; non inventare 404 |
| B02 | anteprima privata 0.1.2, screenshot utente 03/12 e CI isolata | B02-L05 collaudo funzionale/sicurezza/cache e performance prima di rollout |
| B03 | otto copertine esistenti nell'anteprima, hub raggiungibili | standard editoriale e mobile su pagine tematiche effettive, no nuove immagini |
| B04 | homepage esistente raggiungibile, 174 occorrenze href nel DOM | gerarchia e alleggerimento dopo definizione pubblica ricerca |
| B05 | #775 raggiungibile, BIB-R05 mantenuta | progettare hub bibliografico e localizzatori senza duplicare A8 |
| B06 | manifest e collegamenti campione positivi | navigazione reciproca con alternative e grado certezza, non creare relazioni nuove |
| B07 | SEO bibliografico e inventario massivo, miglioramenti mirati | audit HTML, schema/social, accessibilità, cache, prestazioni, Search Console se accessibile |
| B08 | non concluso | collaudo complessivo e approvazione formale |

## B02-L05 — piano di accettazione prioritario
Ramo pdb-b02-l04f-illustrated-pathways, pdb-atlas-preview.php blob 629f1e57e672e2e95092ccffa27082030b38abf0; sorgente candidato versione 0.1.2, gate GET /atlante/ ID131, manage_options + nonce, allowlist campi, no-store/noindex/no-referrer, DONOTCACHEPAGE e template privato. Queste sono proprietà del sorgente e fixture, non prova dei byte/versione runtime oggi. Stato attivo documentato 03/12; non rieseguito accesso autenticato. Nessun nonce acquisito o pubblicato; non aggirare allowlist del diagnostico. Anteprima privata non è catalogo pubblico. Test da eseguire in sessione amministrativa autorizzata o fixture isolata; verificare risultati rispetto a relazioni reali, non inferire da titoli.
| Test | Input/caso | Atteso |
|---|---|---|
| T01 | landing senza ricerca | cinque accessi, conteggi coerenti inventario aggiornato, sei schede e otto copertine esistenti |
| T02 | olivo / Olea europaea | risultati botanici coerenti, nome e sinonimi non confusi |
| T03 | H7021 e qîqāyôn | lemma e interpretazioni alternative, non scelta arbitraria |
| T04 | Genesi 12:6, riferimento ambiguo | comportamento conforme a regole di parsing, riserve preservate |
| T05 | lemma ebraico/greco con e senza diacritici | folding come ausilio ricerca, non equivalenza filologica |
| T06 | famiglia + libro + certezza | filtri sulla stessa relazione, nessun falso match per join indipendenti |
| T07 | due alternative controverse e lemma assente | qualificatori e localizzatori corretti |
| T08 | pagina 1/2, reset, nessun match | conteggi stabili, niente duplicati, reset coerente |
| T09 | link, tavole e copertine | destinazioni valide, nessun attachment privato, ALT pertinente |
| T10 | anonimo/non-admin, nonce assente/errato | negazione 403 lato app, nessuna preview; verificare cache/headers con due sessioni distinte |
| T11 | desktop/mobile, tastiera, focus, no-JS | layout 320–1280 px senza overflow, etichette/focus e funzionalità |
| T12 | tempi e SELECT | misurare su stesso ambiente, carico e costo relazionale; soglie da approvare prima di rilascio |
| T13 | SEO preview/pubblico | preview noindex/no-store, canonical assente; pubblico invariato e policy filtri coerente |
| T14 | invalid input/duplicati/POST | rifiuto fail-closed, nessuna fuga dati o modifica scientifica |

Gate di rilascio: nessuna pubblicazione prima di test funzionali, separazione anonimo/admin e cache, prestazioni, backup e approvazione distinta del pacchetto pubblico. Sorgente privato non mutato. B02-L05 non avviato qui; proposta successivo gate. Nessuna modifica WordPress, core, tema, immagini, WPVibe. Tutte le riserve precedenti, BIB-R05, orfane #1056–1059, bozze, Capua e FIL-R01–03 conservate.
