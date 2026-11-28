# 16C.2 — Gate di rilascio, 28 novembre 2026

## Esiti acquisiti
- Preflight 9 pagine: stato, slug, media, excerpt, nessun H1 nel corpo (H1 nel template), 20 tabelle / 133 righe dati con colonne coerenti e wrapper, tag controllati bilanciati, 0 collegamenti diretti alle 8 bozze. Indice con uno shortcode [pdb_hub_index]. 18 span he RTL e 14 grc LTR nel lessico.
- 8/8 copertine WebP, ALT presente, 1024×1536, varianti 320×480, 768×1152, 960×1440 registrate in metadata. Non verifica dei byte remoti o di srcset effettivo; didascalia WordPress delle prime due ancora da rileggere.
- Audit libreria 289 immagini, tre ALT mancanti #522/#69/#27, nessuna copertina; lasciare fuori lotto.
- front-page-accessibilita.php: due righe modificate, reversibilità esatta e rilettura Git verificate; blob base 6725d80244fd9d677b5a6368ebf35e5620645e60, candidato 14b534e8ee3171c3da99b60fd5009c3c6c1d56f4. Test PHP CLI 8.4.24 delle due espressioni isolate, 7/7 fixture (cinque contatori, famiglia, fallback zero), lint fixture OK; non lint integrale del candidato né test tema live. Non distribuito. ZIP originale individuato in Libreria ma bytes non materializzabili con autorizzazione disponibile. Non aggirare i controlli del Theme Manager.

## Gate ancora aperti
1. Da amministrazione WordPress, UpdraftPlus > Backup adesso, includere database e file (plugin, temi, upload, altri). Verificare esito e disponibilità del backup; conservare tema precedente. Non confondere questo con il backup pre-installazione già confermato.
2. In sessione amministrativa: anteprime delle bozze #8770–8776 e #8767; verificare copertine, didascalie, un H1, colonne e scorrimento tabelle, ebraico/greco, ritorno all'Atlante, zoom e tastiera. L'indice in anteprima deve mostrare solo #778 finché gli altri sono draft. Non rendere pubbliche bozze per testare.
3. Per la patch contatori, confrontare file attivo con blob base e predisporre copia/rollback; distribuire esclusivamente tramite normale gestione tema autorizzata dopo lint integrale e backup. Non attivare codice o plugin alternativi per aggirare i limiti MCP. Correzione del banner Iubenda separata.
4. Sbloccare il rilascio dopo esito positivo dei controlli e autorizzazione operativa; nessuna modifica alle monografie/relazioni.

## Sequenza proposta (16D)
- Pilota #8770 Sukkot, verifica stato/permalink, HTTP, immagine, H1, meta/canonical/robots, backlink (es. mirto e palma), card homepage. Rollback: riporta a draft con controllo versione se errore bloccante; nessuna cancellazione.
- Lotti: #8771/#8772/#8773; #8774/#8775/#8776; dopo ciascuno, verifica corpi/stati/URL/backlink e assenza di collegamenti a bozze.
- Indice #8767 per ultimo: 8 card, header/footer/return link, verifica URL e shortcode. Il codice li integra automaticamente; non duplicare il menu #3.
- Post-rilascio: verifica sitemap pubblica, meta e dati strutturati, Search Console, link HTTP campione esteso, test mobile, ricerca e filtri. Non dichiarare indicizzati URL non confermati.

Nessuna nuova pagina pubblicata nel preflight. Stato corrente: #778 publish, 8 draft.
