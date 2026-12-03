# PDB Diagnostics 0.1.1 — candidato di rilascio
Modulo diagnostico proprietario separato da pdb-atlante 0.2.15. Non installare né attivare senza distinta approvazione amministrativa B01-L03b.

Sette abilità in sola lettura: health, theme-inventory, theme-read, navigation, hub-audit, http-audit, sitemap-audit (namespace pdbdiag/). Accesso autenticato manage_options; multisite richiede super-admin. Nessuna scrittura persistente esplicita, route REST diretta, cron, SQL o comando shell. Effetti indiretti di WordPress, cache e richieste GET non sono certificabili in assoluto.

Correzioni 0.1.1: parser HTML UTF-8 esplicito, distinzione XML leggibile / struttura sitemap valida, namespace e singolo loc assoluto non vuoto. Non è validazione XSD integrale.

Sorgente Git blob: 230d2cc1cfeee8eab88f4d9207368e8117f6f915.
Evidenze: PHP/DOM CI 47086365359 (115/115 in ciascuno di PHP 7.4.33, 8.0.30, 8.4.28); WordPress/MCP CI 47086678052 e 47086953041 (56/56 in WordPress 7.1.5, PHP 8.3.37, MCP Adapter 0.7.1); HTTP reale CI 47086953041 (12/12, homepage e sitemap HTTP 200 dall'ambiente GitHub). Le prove del registro adapter sono invocazioni PHP delle abilità reali, non un test completo del protocollo remoto. Multisite, versione effettiva del server, resolver/filtri/proxy dell'hosting, tema e loopback live rimangono da verificare. Test redirect e limiti avversi su fixture, non forzati sul sito.
PHP 7.4 è il minimo sintattico testato, non raccomandazione di usare runtime fuori supporto. Per il funzionamento servono DOM/libxml, Abilities API, adapter compatibile e DNS/HTTPS. WordPress core fornisce Abilities API da 6.9. Verificare che il sito soddisfi le dipendenze senza aggiornare automaticamente il core.

HTTP: solo HTTPS per host piantedellabibbia.altervista.org, allowlist route/query, TLS verificato, DNS pubblico, validazione WordPress, redirect manuale fino a 5, max 6 richieste, timeout 4 s ciascuna, max corpo 1 MiB. No IP pinning, nessun rate limiter persistente; usare sequenzialmente e senza crawl massivo. Un HTTP osservato non è verifica indipendente della visibilità browser, e non equivale automaticamente a 200. Hash del corpo non troncato. Non esegue JS. Lettura tema solo per slug esatto e dieci percorsi consentiti. Nessuna prova sulla causa delle vecchie anomalie 404/301.

Leggere INSTALLAZIONE.md e ROLLBACK.md prima di ogni intervento.
