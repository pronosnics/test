# B02-L01 — preistruttoria documentale parallela, 03/12/2026
Utente: "ok riprendiamo fase B atlante? tanto in 2 ore ci sbloccano". Interpretazione conservativa: preparazione documentale B02-L01, nessuna implementazione, nessun cambio della sequenza operativa approvata. B01-L03b resta aperta, attesa rimozione whitelist; L04/L05 e B02–B08 operativamente non avviati. Richiedere approvazione distinta per avviare B02-L01 in parallelo o modificare la sequenza.
## Riferimenti riletti
- FASE_B_PIANO_OPERATIVO_2026-12-03.md blob 49dbe15d42374feab0f2046aa869d10f5ecce135: B02 L01 requisiti/schema/indici, L02 ricerca, L03 combinazioni, L04 UI/paginazione/URL, L05 collaudo.
- progetto-hub/lotto-16e-qa/post-attivazione-atlante-0.2.15.json blob a952018840d86e3ada125ec4671ce8f0f94c3566; catalogo-test-2026-11-28.json blob 85667e4d235bc14e6696737e6cb4deb93059e121: storico HTTP 200 per area, atlas_q=Olea, atlas_page; non correttezza semantica dei risultati e non osservazione corrente.
- progetto-hub/registri/architettura.md blob 26a202ecb69124682779e4820f23a98f937e3a66: preservare cinque accessi CPT, shortcode e URL esistenti.
- G02 snapshot completi riletti: pdb_plant 7cac801fd04422f70e4d09ed1971cda1f95d343e; pdb_quote 87b7d1e9569b51df2705aedf040235d356ea002a; pdb_term 3c5012d1c1211080dde48090d736d72d2907ec52; pdb_medicine 6bcb62123cbb5c7ede4f4589fa6dfd67656739b4; identifications 20ec4e69b545d370d6755111c73238779be0fc0c; passage_terms 0e16b1126a831818b2b8bb9211bfe91b8457e0ca. Non nuovo censimento live né modifica dati.
## Requisiti candidati
| Area | Campi e semantica | Limite/gate |
|---|---|---|
| Piante | pdb_scientific_name, pdb_vernacular_names, titolo; autorialità separata; sinonimi e famiglia solo se relazioni/campi documentati | Inventario G02 non esporta sinonimi strutturati o tassonomia completa; verificare sorgente e family-list prima di implementare |
| Passi | pdb_bible_book, chapter, verse_start/end, reference_label, testament; ricerca per intervallo inclusivo | Alias librari conservativi, distinguere canoni/varianti e non rettificare metadata |
| Lemmi | pdb_language, original_script, transliteration, gloss, lexicon_ref; normalizzazione di query non distruttiva | Varianti linguistiche raw conservate; Strong in testo libero non equivale a equivalenza del lemma; distinguere riferimenti pertinenti e correlati; non inferire codici mancanti |
| Identificazioni | status, quote_id, term_id, plant_id, source_id della STESSA relazione | Nessuna certezza globale della pianta; null espliciti, nessuna relazione inventata; non trattare passage_terms come identificazioni botaniche |
| Medicina | titolo e campi strutturati solo quando accertati; uso storico != indicazione clinica | Whitelist G02 esporta solo editorial_status, richiede schema/sorgente e campioni mirati, non inferire campi dal titolo |
| Fonti | autori/titolo/anno/tipo/DOI/ISBN/URL secondo schema; associazioni source_citations | Escludere orfani e bozze dai risultati pubblici; preservare localizzatori e claim distinti |
| UI e query | mantenere atlas_area/atlas_q/atlas_page, paginazione stabile con tie-break ID, reset, stato URL, filtri mobile, query preparate; dedup per ID senza perdere evidenze | Parametri nuovi, indici SQL, cache e policy SEO da approvare dopo sorgente reale; non eseguiti |
## Calcoli di riferimento (snapshot G02, non test del motore WP)
261 piante, 390 passi, 251 lemmi, 750 identificazioni (118 consolidate,117 probabili,515 controverse), 500 passage_terms. 131 term_id null, 1 quote_id null. Valori lingua raw: he 108, grc 70, el 6, hebrew 2, ebraico 7, heb 4, greco antico 1, ebraico biblico 4, Ebraico biblico 6, greco biblico 1, hbo 39, arc 3. Non normalizzare definitivamente senza verifica filologica, in particolare el.
| Caso | Atteso derivato dallo snapshot |
|---|---|
| ricerca esatta token vernacolare ulivo | #129 (un solo record in tokenizzazione ; o ,) |
| original_script esatto זַיִת | #140 |
| original_script esatto ἄμπελος | #145 |
| JHN 15:5 dentro intervallo | #144 (Giovanni 15:1–6) |
| quote 139 + term 140 + plant 129 + consolidata | relazione #1 |
| quote 153 + term 155 + plant 152 + probabile | #3 |
| quote 153 + term 155 + plant 152 + consolidata | ZERO: #3 probabile; #4 consolidata riguarda quote 154 |
| quote 154 + term 155 + plant 152 + consolidata | #4 |
| quote 194 + plant 143 + probabile + term non specificato | includere #5 nella ricerca pertinente; term_id null, non attribuire lemma |
| term #145, Strong assente nel campo G02 | non assegnare codice automaticamente |
| term #140, lexicon_ref con H2132 e altri H/G | non trattare tutti i codici testuali come equivalenze; definire mappa di pertinenza con evidenza |
Questi sono candidati all'oracolo di test, non esecuzioni del motore. Normalizzazione Unicode/accents/niqqud, confusione fra script, token H2132 vs H21320, alias book, range null, combinazioni negative, bozze, orfani, SQL injection, encoding URL, paginazione e conteggi dovranno avere fixture distinte.
## Blocchi e prossime decisioni
Sorgente completo pdb-atlante.php 0.2.15 non trovato con ricerca filename nel repo; non certificare implementazione interna, query o indici. Individuare archivio sorgente esatto autorizzato (GitHub o file utente) prima di B02-L01 operativo. Nessuna nuova query SQL arbitraria, no schema migration, no modifica WP/core/tema, no WPVibe, no immagini. Conservare A1–A8 chiuse, #1056–1059 bloccate, #1055/#4108 separate, #5599/#3415 bozze, BIB-R05 non avviato, Capua esclusa, tutte le riserve. B01 retest G0 dopo conferma sblocco. Pianificazione parallela non sostituisce approvazioni distinte.
