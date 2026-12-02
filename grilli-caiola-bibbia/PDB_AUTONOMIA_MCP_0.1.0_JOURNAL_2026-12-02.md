# PDB Atlante — Autonomia diagnostica 0.1.0 — 02/12/2026

## Contesto e stato
Utente conferma da pannello UpdraftPlus: «Il backup è riuscito e ora è completo (Dic 02 09:56:37)». Conferma manuale, non rilettura indipendente del log/file; non conservare wpnonce. Non accertato qui il manifest dei componenti o il ripristino. Lotto A5-P04-L01 già approvato (proposta 0705e96f, preflight 02a05948), nessuna nuova approvazione scientifica necessaria. Nessuna scrittura WP. WPVibe quota 103/100 precedente, reset conservato.

Archivio originale pdb-atlante-0.2.15-catalogo.zip presente in Libreria (3812164 byte, SHA256 documentato 1a35a157f9abcb0c1b744b4e3f2c9b1fede4ba8b32604c020e0e50713f3445b5 nel progetto-hub/lotto-16e-qa/BUILD-ATLANTE-0.2.15.md), ma materializzazione negata: nessun percorso autorizzato per byte originali. Non ricostruire o sovrascrivere plugin attivo. Preparata estensione separata installabile affiancata a pdb-atlante, senza dipendenza WPVibe per i quattro controlli.

## Build locale
- Pacchetto: pdb-atlante-autonomia-0.1.0.zip, 7559 byte, SHA256 cdcb341841abb41a96c3e6ff157fef0998ae9356a60f0d8a576e5445184e8e67.
- PHP: pdb-atlante-autonomia/pdb-atlante-autonomia.php, SHA256 5e5aaeb53a49a1bcf8ff8e608fd3748a62e3eca8d462024fb6ab6f2d57176342. README.txt incluso.
- PHP 8.4.24 lint OK, 36/36 test locali con WP/wpdb simulati; CRC ZIP OK. Non collaudo integrazione WordPress/MySQL/MCP live. Nessuna installazione remota.
- Codice consegnato come allegato ZIP della conversazione, non depositato come codice sorgente in GitHub; questo journal contiene hash e specifica, non i byte del pacchetto.

## Quattro abilità di sola lettura
Tutte registrate su wp_abilities_api_init e categoria propria su wp_abilities_api_categories_init, meta MCP public/REST e annotazioni readonly, con doppio controllo di utente autenticato e manage_options. Nessuna migrazione, scrittura o comando/SQL arbitrario; SQL fisso parametrizzato e tabelle consentite; nessun cron, nessun accesso esterno.
1. pdb/atlas-backup-status: opzioni UpdraftPlus last_backup e backup_history attraverso API dedicata quando disponibile; verifica flag successo, età, corrispondenza identità job e nomi dei componenti, database presente e messaggi assenti; restituisce solo indicatori/conteggi, non nomi file, percorsi o nonce. Non verifica esistenza fisica, checksum, ripristino o storage remoto. Tempo di inizio, non completamento. Formato sconosciuto o anomalie => manual_review_required.
2. pdb/atlas-source-search: fino a 40 DOI/ISBN/URL/titoli; ricerca su metadati e titolo in tutte le fonti e stati, cursore ID fino a 500 per pagina. Conserva path/query/fragment e differenze case-sensitive del path, non converte ISBN10/13, non risolve redirect. Risultato assente valido solo dopo tutte le pagine. Nessuna unione automatica; varianti bibliografiche restano da valutare.
3. pdb/atlas-schema: campi registrati, tipo/single/enum REST se dichiarato, valori osservati lingua/libro. Non prova validazione interna dei campi; non invoca sanitizer. Aramaico: se enum non dichiarato, verifica codice originale o bozza approvata con rilettura; fermarsi se valore alterato. Non inventare codici.
4. pdb/atlas-inventory: CPT e tre tabelle strutturate, paginazione keyset, all statuses, meta multipli e troncamenti segnalati. Non esporta corpo/log. Non snapshot transazionale globale; confrontare conteggi e modifiche prima/dopo.

Riferimenti tecnici consultati: https://developer.wordpress.org/reference/functions/wp_register_ability/ ; https://developer.wordpress.org/news/2026/02/from-abilities-to-ai-agents-introducing-the-wordpress-mcp-adapter/ ; https://github.com/WordPress/mcp-adapter/blob/trunk/docs/guides/creating-abilities.md ; https://github.com/wp-plugins/updraftplus/blob/master/class-updraftplus.php (forma storica di save_last_backup; da verificare live per versione installata).

## Prossimo gate
Installare ZIP manualmente come plugin aggiuntivo; non disattivare né sostituire pdb-atlante 0.2.15. Rollback disattivando solo estensione. Verificare discovery quattro ability, health versione originale, permission gate e backup concorde con pannello; ricerca bibliografica paginata per 17 candidati e inventario/schema; poi eventuale bozza aramaica con rilettura prima di pubblicare. Applicare solo A5-P04-L01 già approvato se gate soddisfatti. Non avviare A6–A8. Nessuna nuova immagine, A3/A4 chiuse, tutte le riserve precedenti mantenute. Non consumato reset WPVibe.
