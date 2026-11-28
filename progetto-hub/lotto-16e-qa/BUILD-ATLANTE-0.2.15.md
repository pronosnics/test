# 16E.9b — PDB Atlante 0.2.15, catalogo paginato
Archivio 0.2.14 allegato direttamente, SHA256 f9f740f50ff2de112151e34b4e4af42bada0573de53b4571d86b8283496cb79f.
Output pdb-atlante-0.2.15-catalogo.zip, 3812164 byte, SHA256 1a35a157f9abcb0c1b744b4e3f2c9b1fede4ba8b32604c020e0e50713f3445b5.
43 file originali, 38 byte-identici; 5 modificati (assets/atlante.css, includes/frontend-layout.php, includes/frontend.php, includes/search-seo.php, pdb-atlante.php), README-0.2.15.md aggiunto. 44 file finali, CRC positivo. Patch locale SHA256 f833c160b94e4fcf59fd7616884bca3e9811e5be83f34ee44f8c33386fef3f1d.
- Catalogo per area: WP_Query paginata 12 schede, titolo/ID deterministico, found_posts, link atlas_page con area e query. Fuori intervallo ritorno alla prima pagina. Niente post__in vuoto.
- Ricerca: stessi campi/pesi SQL, rimosso limite 100 per ID del renderer, tie-break ID; caricati solo oggetti della pagina. Fallback normalizzato mantiene cap 100 ID e 10000 righe. Helper legacy mantiene cap 100/60.
- Renderer precedente nascondeva l'introduzione DB: aggiunti link pubblici verso indice e metodo e avvertenze medico-scientifiche/Diodati.
- Card catalogo: sizes mirati, decoding async, lazy invariato; anteprima carica sei post completi invece di 60, selezione storica conservata. Nessuna modifica alle tavole nelle monografie.
- Yoast wpseo_robots_array e wp_robots: noindex soltanto per ricerche testuali non vuote su /atlante/. Canonical e aree non modificati; verifica effettivo HTML pubblico dopo installazione.
- Nessun intervento su relazioni, MCP, media, schema DB o routine di attivazione. Stesso slug plugin. Backup e ZIP precedente prima della sostituzione.
## Test locali
PHP 8.4.24 lint 16/16, ZIP CRC OK. Fixture PHP con WP/database simulati 32/32: 8 input pagina, primo/ultimo/fuori intervallo, fonti oltre 60, ricerca oltre 100, SQL ordinamento stabile, fetch soli 12 oggetti, ultima pagina, post__in vuoto, helper legacy, zero risultati, tipo non valido, Unicode, navigazione centrale/prima/ultima/singola pagina, robots Yoast/core, isolamento area/array/query 0/monografia/admin.
Non è integrazione WordPress/MySQL né collaudo Lighthouse live. Dopo installazione: health/versione, conteggi CPT e relazioni, ricerca ebraico/greco/Olea, pagina 2 e ultima per ciascuna area, zero risultati, canonical/robots, link hub, immagini, prestazioni. Rollback con ZIP 0.2.14. Nessuna installazione remota effettuata.
