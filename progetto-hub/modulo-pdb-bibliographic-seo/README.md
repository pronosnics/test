# PDB Bibliographic SEO — candidato offline 0.1.0

Non è un plugin installabile: generator.php è deliberatamente privo di hook, query, output, registrazione o scritture. Nessuna attivazione. Dipendenza: sorgente effettivo del core pdb-atlante 0.2.15 e versione Yoast reale da confrontare prima dell'integrazione.

## Contratto di integrazione
- Solo singola scheda pdb_source pubblicata, non protetta da password, non preview; nessun archivio/ricerca/feed/REST. Il futuro adattatore deve validare contesto e ID, leggere i valori Yoast memorizzati (anche template manuali), distinguere assente da lettura fallita, respingere ambiguità/duplicati e non scrivere in postmeta/indexable.
- Il titolo automatico generico o assente può essere sostituito dal titolo editoriale già registrato, oppure dal titolo bibliografico completo se il primo non è utile. Nessun autore, anno, localizzatore, tipo o identificazione inferito. Il titolo >70 caratteri genera segnalazione; nessun taglio automatico.
- Descrizione: solo se mancante nel rendering e non personalizzata; titolo registrato, eventuale edizione/editore solo se entra nella soglia 160 caratteri, senza troncamenti. Una descrizione esistente, anche con ellissi, rimane immutata; revisione separata se troncata. Nessun nuovo claim terapeutico.
- Conservare esattamente canonical, robots, JSON-LD, URL, relazioni, metadati personalizzati, Open Graph e social già personalizzati. Il futuro adattatore dovrà esplicitare la politica dei valori social generati, verificare precedenze dei filtri core/Yoast e l'escaping nel renderer. Nessuna stampa HTML diretta.
- L'inventario statico non fornisce l'HTML pubblico di tutti i record. La simulazione massiva sostituisce deliberatamente i titoli non salvati con un segnaposto generico e le descrizioni non salvate con stringa vuota; i numeri ottenuti sono ipotesi, non conteggi di modifiche necessarie. I 18 campioni HTTP, invece, usano i valori effettivi riletto dal sito.
- Prima della proposta installabile: acquisire ZIP originale 0.2.15 (3.812.164 byte nella Libreria; materializzazione negata), confrontare file effettivi/versioni e hook, inventario/backup, implementare adattatore isolato, collaudare WP+Yoast effettivo, HTML/escaping, ordine hook, cache, assenza regressioni sui cinque CPT, canonical/robots, rollback, quindi approvazione amministrativa separata.

## Test
`php test.php` in directory modulo, con fixture e checkpoint JSON presenti nel repository. CI PHP 7.4/8.0/8.4 in contenitore senza rete e filesystem di sorgenti in sola lettura. Non è un collaudo WordPress/Yoast reale.
