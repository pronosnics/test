# B01-L03b — piano retest condizionato allo sblocco Altervista
Data 03/12/2026. Non eseguito. Utente conferma identificazione completata e pannello "In attesa sblocco connessioni verso l'esterno"; provider indica fino a due ore. Screenshot precedente: whitelist limitata. Non certifica ancora accesso sbloccato. Nessun numero o codice conservato.
## Gate
- Solo dopo conferma utente dello sblocco: health, backup (metadati entro 24h; archivi fisici e restore restano da confermare), schema e stato piano. Core 0.2.15, Diagnostics 0.1.1, tema 1.1.2; nessuna modifica o aggiornamento.
- Una richiesta alla volta; nessuna retry automatica. Prima coppia soltanto: homepage e sitemap_index.xml, con pdbdiag/http-audit e pdbdiag/sitemap-audit. Limit 5 e 20 rispettivamente; verificare verified, status, chain, truncated, hash, HTML parsed e sitemap_structure_valid, distinguere status origin e trasporto.
- Se proxy_connect, dns_or_wp_validation o altro trasporto: STOP, registrare e rivolgersi al provider. Non disabilitare TLS, cambiare proxy, allargare allowlist o usare IP/host alternativi. Se HTTP osservato ma non 200, registrare senza correzioni; nessun gate positivo inventato.
## Gruppi candidati successivi (richiedono esito gate positivo e perimetro autorizzato; non avviare L04/L05)
| Gruppo | URL / identificatore | Evidenza attesa |
|---|---|---|
| G0 | / ; /sitemap_index.xml | due risposte origin, catene, hash; sitemap struttura valida e conteggio osservato |
| G1 | /identificazioni-botaniche-controverse-bibbia/ (#8774); /sette-piante-terra-promessa-bibbia/ (#778); /quattro-specie-sukkot-piante-festa-capanne/ (#8770) | status, Location, catene, URL finale, head canonical/robots, H1, soft404 candidato; non attribuire vecchi 404/301 senza prova |
| G2 | /percorsi-tematici/ (#8767); /atlante/ (#131); /fonti-e-metodologia-dellatlante-delle-piante-della-bibbia/ (#2035) | link generati e destinazioni, head e H1; HTML non certifica JS o browser |
| G3 | /atlante/?atlas_area=pdb_plant, pdb_quote, pdb_term, pdb_medicine, pdb_source (cinque richieste distinte) | status e canonical osservati; non imporre a priori canonical identica alla query; verifica funzionale filtri B02 separata |
| G4 | /cereali-legumi-bibbia/; /spezie-aromi-resine-bibbia/; /alberi-da-frutto-bibbia/; /nomi-lingue-antiche-piante-bibbia/; /medicina-storica-piante-bibbia/ | cinque hub residui, link e head osservati, nessuna correzione |
| G5 | /fonti-bibliografiche/grilli-caiola-guarrera-travaglini-le-piante-nella-bibbia/ (#775); /fonti-bibliografiche/ | fonte e archivio, catena, head, H1, esito effettivo |
| G6 | sitemap figli ricavati ESCLUSIVAMENTE dal risultato G0 e marcati allowed=true | inventario paginato, nessun URL inventato, struttura non XSD, confronto inclusione 11 pagine; niente crawl massivo |
Gruppi G1-G6 sono piano candidato per audit pubblico successivo, non autorizzazione né esecuzione. Rispettare route allowlist e limiti del modulo, fermarsi su percorso rifiutato. Nessun presupposto che un URL storico sia attualmente pubblico.
## Registrazione e chiusura
Per ciascuna risposta registrare data, input, status/errore, chain, final_url, hash, truncated, parsed, canonical/robots, eventuale soft404 candidato e limiti. Niente dati privati, header di autenticazione o raw error con credenziali. Separare metadati locali, renderer autenticato, risposta HTTP pubblica e browser. Non forzare prova permessi anonimi/nonadmin live senza account/test autorizzato. Backup fisico e prova restore non certificati. Confronto finale con invarianti G02 e baseline tema/hub. B01-L03b resta aperta fino ad approvazione dei risultati e delle riserve. A1–A8 chiuse, tutte le riserve precedenti preservate, L04/L05 e B02–B08 non avviati. Zero modifiche WP/core/tema, WPVibe, immagini.
