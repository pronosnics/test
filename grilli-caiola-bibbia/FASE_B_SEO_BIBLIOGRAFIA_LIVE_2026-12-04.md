# 04/12/2026 — PDB Bibliographic SEO 0.1.0, collaudo dopo attivazione amministrativa

Utente conferma attivazione. Solo plugin proprietari in lettura e GitHub. Core live 0.2.15, Diagnostics 0.1.2, DOM/DNS disponibili, tema live pdb-erbario-biblico-1-1-2. Backup UpdraftPlus avviato 03/12 12:02:30 CET, 5/5 componenti, manifest coerente, flag successo; nessuna verifica fisica/ripristino, nuovo backup dopo attivazione non rilevato. Homepage HTTP 200.

## Confronto con fixture pubbliche pre-attivazione del ramo pdb-bibliographic-seo-candidate
Tutti i 18 URL: HTTP anonimo lato server 200, main Atlante, H1 singolo, una istanza JSON-LD, robots index/follow, descrizioni identiche alla baseline, canonical identici (normalizzazione Unicode § per #4429/#9533; warning letterale già noto).
| ID | Titolo live | Esito |
|---|---|---|
|4429|Zohary 1982 — Syrian Acanthus e Lettera di Aristea §70, p. 165|migliorato|
|9533|21 CFR § 189.110 — Calamo e derivati - Piante della Bibbia|invariato|
|6244|Miglio: domesticazione e diffusione (2023)|personalizzato preservato|
|6246|Miglio: domesticazione e diffusione (2023)|personalizzato preservato|
|1231|BDB H6498 e H6497 — Zucche selvatiche e ornamenti|migliorato|
|2635|BDB — qîqāyôn H7021: il nome controverso della pianta di Giona|migliorato|
|3090|Kew POWO 2026 \| Bibliografia biblica|rinviato|
|3465|LiverTox — Sicurezza clinica e interazioni del cardo mariano|migliorato|
|3886|Flora of North America — Taraxacum e apomissia|migliorato|
|4233|BrassiBase \| Bibliografia biblica|rinviato|
|4735|Duke 2008 — Mayweed Anthemis cotula, pp. 43–44|migliorato|
|5106|Zohary (1982), p. 71 — Gelso nero e identificazioni in Luca e Maccabei|migliorato|
|5685|Johnson (2021) — Liquidambar orientalis, morfologia e storace|migliorato|
|7727|Daniel Zohary (2002) — Domesticazione del carrubo|migliorato|
|9047|Szabó e Schmidt (2022) \| Bibliografia biblica|rinviato|
|9499|Chamoun et al. (2024) — Lenticchie in matrici alimentari e glicemia|migliorato|
|9865|Isoflavones and a Phenylethanoid from Verbascum sinaiticum|invariato|
|10307|Settanta (Swete) — Isaia 28:4, πρόδρομος σύκου|migliorato|

11 migliorati, 3 rinviati, 4 invariati: comportamento atteso. #6244/#6246 duplicazione manuale preesistente, non corretta. Ellissi preesistenti #3090/#4233 preservate. 4 controlli supplementari fonti #135/#136/#137/#138: HTTP 200, title salvati preservati, canonical/robots/H1 coerenti.
## Regressioni e cache
8 schede extra: piante #129/#143, passi #139/#144, lemmi #140/#145, medicina #141/#146. Tutte 200, title e description esattamente coerenti con inventario raw contemporaneo, canonical proprio, index/follow, H1 singolo, JSON-LD presente, nessun warning. Non equivale a confronto integrale con HTML pre-attivazione. Atlante base 200 index/follow canonical proprio; ricerca Olea area fonti 200 noindex/follow, nessun canonical (non modificato). Ripetizione #2635 con titolo identico; seconda ability HTTP #4735 conferma titolo nuovo. Query arbitraria cache-busting rifiutata da Diagnostics, cache CDN/browser e header non certificati, nessuna pulizia cache. Non verificati integralmente JSON-LD, social, metadati persistenti pre/post, rollback reale, browser indipendente o indicizzazione Google. Nessun aggiornamento o disattivazione eseguiti. 1382/2636 rimane stima teorica, non conteggio live.
## Decisione
Gate campionario HTML positivo (18 fonti baseline + 4 fonti extra + 8 altri CPT), chiusura solo campionaria proposta, non audit globale. Mantenere attivo il modulo, riserve BIB-SEO-R01/R02, SEO-R01, FIL-R01–03, BIB-R05, orfane #1056–1059, bozze, esclusione Capua e tutti i gate B precedenti. Nessuna modifica WordPress, WPVibe o immagine. Prossimo: ampliamento campione e verifica cache/HTML esterna; proposte editoriali distinte per titoli lunghi/duplicati senza scrivere automaticamente.
