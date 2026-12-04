# B05-L03 — Navigazione delle relazioni già esistenti
Data 04/12/2026. Solo proposta, non pubblicata.

## Verifica
466 righe A8-G03 corrispondenti a 451 oggetti distinti. Tutti gli oggetti risultano pubblicati nell'inventario A8-G02 (03/12). Il main generato localmente in contesto autenticato espone quattro sezioni dinamiche; nessun warning rilevato. Le risposte HTTP anonime della fonte espongono 506 collegamenti complessivi, con quattro etichette dinamiche 171/130/83/67. Confronto di tutte le destinazioni tramite sei intervalli di diagnostica e gli slug dell'inventario: 451/451 corrispondenze univoche, 451 URL unici, nessun mancante o ambiguo. Ancore schede e quattro sezioni presenti. Risposte distinte con hash HTML differenti, non snapshot atomico; nessuna richiesta ai singoli 451 URL, né prova browser o ricollazione primaria. Vedere FASE_B_B05_L03_AUDIT_LINK_775_2026-12-04.json.

## Scelta progettuale
Non ricostruire né sostituire un renderer funzionante. Aggiungere solo un accesso anticipato, in testo HTML, ai quattro raggruppamenti esistenti. Nessun conteggio fisso pubblico, nessuna duplicazione di tutte le schede, no JavaScript/CSS aggiuntivi. I riferimenti multipli rimangono distinti, senza inferenze su identità di claim o pagine. Nessuna classificazione automatica diretta/indiretta; conservare riserve LOC e precedenti. L02 ha già chiarito lettura dei localizzatori.

## Candidato consolidato
FASE_B_B05_L03_PROPOSTA_775_2026-12-04.html (b71d7f3b48d839fc1e8dabb508a4e32263c4d55b), derivato esclusivamente da L02 (2af8a9b5ff50bba05c7c95ecbb336c5de678b8be) mediante inserimento unico prima del secondo H2. Rimozione del paragrafo restituisce esattamente L02; rimozione anche dell'inserto L02 restituisce la baseline originale d4c9fcc5fad9deb1e4b49a210194592abb73e61a. Quattro link hash nativi, nessun conteggio fisso. Non applicato.

## Gate successivi
L04 confronto fonti principali, preservare identità e riserve; L05 verifica applicabilità del contratto CPT, approvazione distinta, backup aggiornato, confronto del corpo con baseline, rollback puntuale, test renderer pubblico con ancore e TOC, tastiera/mobile, SEO, assenza di variazioni di relazioni. Non avviare BIB-R05 implementativo. Nessuna modifica WordPress, WPVibe, immagini o dati scientifici.
