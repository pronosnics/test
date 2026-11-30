# R06 — Verbale conclusivo, 30 novembre 2026

**Chiusura operativa con riserve, non certificazione scientifica incondizionata.** Controllo finale unico, in sola lettura WordPress, senza nuove rettifiche.

## Riconciliazione
- Piano originale: 8 lotti, 65 ID univoci, 133 campi originariamente vuoti; tutti gli interventi eseguiti secondo i checkpoint.
- Interrogazione SQL SELECT live su 199 record pdb_medicine publish/draft: 198 publish e 1 draft (#5599). Tutti i 597 campi di sicurezza non vuoti; nessuna duplicazione delle tre chiavi per record. Perimetro originale: 65/65 presenti e pubblicati, 195/195 campi valorizzati. Restanti 134: 402/402 campi valorizzati, nessuna nuova lacuna strutturale.
- [Riconciliazione live](APPARATI_A3_R06_RICONCILIAZIONE_LIVE_2026-11-30.json), commit 4b51f21b02b69cf1e2af9fadaeac08c600c530d3.
- [Confronto testuale decisioni/live](APPARATI_A3_R06_RICONCILIAZIONE_DECISIONI_2026-11-30.json), commit 72aede952b252e70405784dece8b20a735e74977: 123/123 valori identici per L01–L03 e L05–L08, 57 monografie; zero divergenze. L04: 8/8 pubblicate, 24/24 campi valorizzati; 10 integrazioni attestate dal readback precedente e checkpoint retrospettivo, non confronto testuale indipendente con decisioni pre-scrittura GitHub mancanti. Non sommare 123 e 10 come confronto testuale indipendente.
- La presenza dei campi non implica prova di sicurezza o assenza di interazioni. Nessuna nuova verifica integrale di testi/relazioni di tutte le 199 schede; controlli dei singoli lotti nei rispettivi journal.

## Riserve mantenute
Tutte le riserve R04/R05 e R06 restano valide, inclusi originali non acquisiti, voucher e supplementi non riesaminati, limiti dei trial e dei materiali sperimentali, ambiguità organo #9038, limiti tossicologici #2164/#9037, PMID40789388 non direttamente collegato, confronto EMA aloe non equivalente a prova specie-specifica e eventuale collegamento da autorizzare separatamente. La documentazione L04 resta incompleta rispetto al protocollo pre-scrittura; non ricostruire retroattivamente uno snapshot come se fosse originale. Backup UpdraftPlus delle 19:17:34 CET confermato dall'utente, ripristino non testato. Riserve HTTP/SEO, acquisizioni e altri apparati non risolte da R06.

## Criterio di arresto
R06 tecnicamente e operativamente conclusa con riserve, sottoposta ad approvazione editoriale. Nessun ulteriore ciclo di audit in assenza di nuove evidenze o anomalie sostanziali. R04/R05 non riaperte; R07/R08 non avviate. Prossimo passaggio soltanto secondo roadmap e approvazione dell'utente.

## Approvazione editoriale
30 novembre 2026: l'utente approva la chiusura operativa R06 con tutte le riserve documentate («Ok vai e dammi prompt per iniziare in nuova chat»). Autorizzato il passaggio a R07 secondo la roadmap, con preflight in sola lettura; R08 non avviata. Nessuna riapertura di R04–R06 senza nuove evidenze sostanziali.
