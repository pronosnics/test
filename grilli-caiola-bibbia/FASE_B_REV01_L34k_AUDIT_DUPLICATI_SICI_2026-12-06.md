# REV-01-L34k — Audit duplicati e DOI SICI, 06/12/2026
Modalità sola lettura WordPress; nessuna modifica a contenuti, relazioni, SEO, plugin, tema o immagini. Nessuna chiamata WPVibe.
## Inventario e gruppi
2637 fonti, ultimo ID 10531; 973 con DOI compilato; 5 senza DOI ma URL doi.org. Sei gruppi DOI esatti: 14 schede, 191 relazioni integralmente lette (2069 paginato 100+56), cinque schede senza relazioni. Estensione tramite normalizzazione DOI/URL: aggiunti #4814 e #4951, 16 schede, 199 relazioni. Conteggi limitati alle relazioni source_citations, non a tutti i riferimenti HTML o SEO.
|Gruppo|Principale candidata|Altre (numero relazioni)|Totale|
|---|---:|---|---:|
|Hansen|2424 (15)|4035 (0)|15|
|Pérez-Escobar|1263 (2)|7098 (0)|2|
|Sherwin|5170 (4)|4061 (0)|4|
|Dafni-Böck|2069 (156)|4335 (0), 4711 (0), 4740 (3), 4814 (6), 4951 (2)|167|
|EFSA 2018|8536 (3)|3429 (2)|5|
|EFSA 2019|9037 (4)|6319 (2)|6|
Candidati senza relazioni: #4035 #7098 #4061 #4335 #4711. Non equivalgono a schede inutilizzate: verificare link interni, indicizzazione, slug, contenuti esclusivi, SEO prima di qualsiasi intervento. I record con relazioni richiedono piano di migrazione con conservazione dei localizzatori/claim. #4814 relazioni 3789/3808 verso #4832 candidate a confronto semantico, nessuna cancellazione. EFSA 2018 e 2019: contenuti tematici complementari, da conservare. #6319 meta robots-noindex valore 2 osservato, verificare significato effettivo con Yoast e HTML prima di alterare. Principali candidate non approvate, nessun accorpamento.
## DOI espliciti solo nell'URL
#2825 10.2903/j.efsa.2026.9824: originale EFSA/Wiley conferma aggiornamento QPS n.23, volume 24 (2026), PMID 41583339; titolo sito QPS 24 ambiguo tra numero aggiornamento e volume, normalizzare con intervento editoriale coordinato. https://pubmed.ncbi.nlm.nih.gov/41583339/
#3415 10.3390/foods15060988: titolo e DOI confermati editore e PubMed 41897716, candidato integrazione. https://www.mdpi.com/2304-8158/15/6/988
#4814/#4951 stessa opera Dafni–Böck, non aggiungere DOI senza scelta bibliografica.
#9653 DOI storico SICI: campo vuoto, URL originale percent-encoded conservato, audit HTTP 200 e SHA256 e7a4919c994d6043dca4ec71bf5bbe0e14c49da36668c10d36503fb3e62fd1e2; risoluzione esterna non certificata (errore apertura web). 
## Riproduzione tecnica isolata
PHP CLI 8.4.24: strip_tags() applicata al DOI letterale riproduce esattamente il valore mutilato osservato in L34j. 4/4 verifiche locali: riproduzione, URL reversibile mediante rawurlencode sul suffisso, testo HTML escapato reversibile, assenza di parentesi angolari letterali nell'URL. Fixture privata commit cb1c8c76de79765005f58d6a4f49e65079a67f48. Non patch, non test WordPress reale. Documentazione https://developer.wordpress.org/reference/functions/_sanitize_text_fields/ e https://developer.wordpress.org/reference/functions/sanitize_meta/. Possibili strati di sanitizzazione: ability di scrittura, registrazione meta, renderer; sorgente esatto del plugin attivo non acquisito (repository laboratorio privo dei sorgenti del core Atlante, ZIP non disponibile nel runtime). Nessuna elusione della sanitizzazione. Prossimo candidato tecnico: validazione DOI specifica, separazione valore persistito da escaping HTML e URL, controlli accessi, rollback, roundtrip e test XSS isolati, previa approvazione separata; niente installazione.
## Stato e prossimi passi
Totale storico 62/60 provvisorio invariato; non certificato cumulativamente. L34l: verifica riferimenti HTML/SEO dei cinque candidati senza relazioni, piano di consolidamento non distruttivo e revisione #2825/#3415; acquisire sorgente esatto del plugin e verificare strati scrittura/renderer prima di patch. Conservare riserve L18–L34j e backup fisico non verificato.
