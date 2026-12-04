# Fase B — SEO bibliografico L03: preflight (04/12/2026)

Sola lettura WordPress tramite plugin proprietario. Nessuna modifica applicata. Core 0.2.15, Diagnostics 0.1.2, DOM/DNS attivi, Yoast attivo da 13 letture SEO; versione/attivazione esatta del modulo bibliografico non enumerata direttamente in questa sessione. Backup UpdraftPlus 03/12 12:02:30 CET, età 77452 s, 5/5 componenti registrati, manifest coerente, nessuna verifica fisica/ripristino. Nuovo backup richiesto prima di scrittura.

## Preflight
11/11 fingerprint dei tre valori SEO L02 coincidono. Aggiunti #3090/#4233 (valori SEO vuoti e medesima impronta dei tre valori); 13/13 HTTP 200 anonimo lato server, main Atlante, canonical proprio, H1 singolo, index/follow, JSON-LD presente. Non è verifica integrale di schema/social o cache CDN. L'ability atlas-seo-update è di scrittura e non offre modalità preview; nessun tentativo di scrittura o simulazione dichiarato come rendering reale.

## Collisioni
Inventari congelati 03/12: 3756 record, 1692 chiavi SEO confrontabili, 2064 mancanti; 2636 titoli editoriali e bibliografici completi delle fonti. 11 titoli proposti distinti; confronto esatto normalizzato per chiave SHA256 e titolo editoriale/full_title, escludendo stesso ID, zero corrispondenze. Algoritmo normalizzazione e hash confrontato con sorgente Diagnostics e vettori abc e #135 (entrambi positivi). Non audit integrale HTML, non certificazione di assenza assoluta duplicati o cambiamenti successivi all'inventario.

## Fonti residue
#3090 Kew https://powo.science.kew.org/taxon/77089155-1 conferma Caroxylon inerme accettato, Salsola inermis omotipico, Bassia pulverulenta eterotipico, Palestina nell'areale nativo. #4233 BrassiBase https://brassibase.cos.uni-heidelberg.de/bb2/names/get/id/bb-gen-121 confrontato con Kew https://powo.science.kew.org/taxon/urn:lsid:ipni.org:names:77225778-1 e WFO https://www.worldfloraonline.org/taxon/wfo-0001037297; mantenere rango e status distinti, non inferire sinonimia universale. Due nuovi titoli (51/62 caratteri) e due descrizioni (146/146), nessun claim nuovo.

## Lotti proposti, non autorizzati
A: 10 schede #3063,#3429,#4334,#6203,#7488,#9113,#4079,#9927,#3090,#4233; 8 titoli e 6 descrizioni (14 campi). Tutti valori SEO salvati vuoti, solo campi specificati da scrivere. B: #6244/#6246, due titoli manuali duplicati ma fonti distinte; autorizzazione esplicita separata per override, preservare focus e descrizioni. #8995 resta in riserva (71 caratteri). Restano tutte altre riserve L01/L02 e A/B. 
[Checkpoint preflight](FASE_B_SEO_BIBLIOGRAFIA_REVISIONE_L03_PREFLIGHT_2026-12-04.json), commit b1547b354dd77dd381e18c4ed49cd0e3360ba303, blob fa82232fccaccb8882ca68bea7b37a084b0ee766, rilettura identica. Prima di ogni scrittura: nuovo backup e verifica metadati, approvazione separata A/B, rilettura fingerprint e HTML, solo campi autorizzati, dopo ogni scrittura rilettura e audit HTTP, fermarsi su divergenza; rollback non automatico senza approvazione. Nessuna modifica di URL/canonical/robots/focus/contenuto/relazioni; nessuna chiamata WPVibe, immagine o purga. Audit globale, cache/browser, schema/social e ripristino fisico aperti.
