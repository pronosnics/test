# A.3 — Audit trasversale medicinali (28/11/2026)
Fonte: registro 110 voci illustrate A.3, inventario live WordPress. Non equivalenza fra pianta biblica, identificazione botanica, impiego storico e terapia dimostrata.

## Inventario iniziale
atlas-list type=pdb_medicine status=any pagine 1–3: 100+99+0, 199 ID distinti. atlas-coverage: 198 pubblicate, tutte con fonti; 1 non pubblicata (inventario precedente: draft). Il registro tab.4–5 contiene 105 candidature medicinali, 105 ID distinti; 9 voci prive di candidato da titolo. Titoli dell'intero inventario filtrati per nomi scientifici/comuni delle 9: nessuna corrispondenza pertinente, non prova dell'assenza del metadato plant_id in altri titoli. Censimento completo dei metadati dei medicinali ancora da svolgere.

## Nove voci senza candidato per titolo: screening dei contenuti botanici live
Letti contenuti di nove schede botaniche tramite atlas-get content; analisi mirata degli estratti riguardanti usi, evidenza e sicurezza. Fonti citate nel testo, non nuovamente collazionate in originale in questo lotto.
| Pianta WP | Decisione preliminare | Motivazione |
|---|---|---|
| 6177 dicocco | mantenere in botanica | Duke 468–470 confronto, non monografia autonoma; Dafni–Böck p9 Triticum sp., distinzione da attestazione biblica; glutine e celiachia già trattati |
| 3953 frumento tenero | candidato dossier nutrizionale/etnomedicinale, priorità P2 | Duke 468–472 Wheat, crusca/germe e usi tradizionali; sicurezza glutine/allergia presente; verificare fonti primarie e evitare duplicazioni dei frumenti |
| 2011 gelso nero | candidato monografia critica P2 | Duke 276–278 Black Mulberry, tradizioni foglie/frutti/corteccia, cautele; assente da elenco ristretto Dafni–Böck secondo scheda; separare M. alba e dati preclinici |
| 5747 grano duro | mantenere in botanica | Duke non monografia autonoma, non trasferire attività del tenero, glutine già trattato |
| 1961 lenticchia | candidato monografia critica P2 | Duke 245–247, tradizioni topiche e alimentari, allergologia; no ricette/dosi né indicazioni cliniche |
| 6332 melo selvatico | mantenere in botanica, riserva P2 | Duke p262 congettura sui frutti selvatici, non prova clinica; non trasferire dati M. domestica; assenza di attestazione medicinale biblica nel testo |
| 6254 spelta | mantenere in botanica | Duke 468–472 confronto Wheat, glutine e allergia, nessuna monografia autonoma |
| 3962 tulipano di Saron | mantenere sicurezza in botanica, riserva P2 | Duke Tulipa spp. 472–474, allergeni tuliposidi/tulipalina, non dati specifici della specie; no ingestione dei bulbi |
| 1981 zizzania/loglio | candidato dossier tossicologico P1/P2 | Duke 259–260 Darnel, avvertenza negativa; Dafni–Böck esclusione secondo scheda; tossicità/funghi da collazionare 2026, no uso terapeutico |
Nessuna nuova scheda creata: prima verificare tutti i metadati e fonti specifiche. Priorità di revisione non indica efficacia clinica.

## Primo gruppo metadati (15 candidati + due senape)
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti |
|---|---|---|---|---|---|---|
| 4329 | 4328 | 4328 | publish | preclinical | nessuno |
| 4418 | 4409 | 4409 | publish | traditional | nessuno |
| 640 | 628 | 628 | publish | traditional | nessuno |
| 7680 | 1949 | 1949 | publish | non valorizzato | nessuno |
| 670 | 666 | 666 | publish | traditional | nessuno |
| 711 | 700 | 700 | publish | traditional | pdb_contraindications, pdb_interactions |
| 7002 | 6979 | 6979 | publish | preclinical | pdb_contraindications |
| 710 | 699 | 699 | publish | traditional | pdb_interactions |
| 4728 | 4727 | 4727 | publish | non valorizzato | nessuno |
| 4775 | 4774 | 4774 | publish | non valorizzato | nessuno |
| 4837 | 4836 | 4836 | publish | non valorizzato | nessuno |
| 4916 | 4914 | 4914 | publish | non valorizzato | nessuno |
| 4941 | 4940 | 4940 | publish | non valorizzato | nessuno |
| 1313 | 1307 | 1307 | publish | non valorizzato | pdb_contraindications |
| 4881 | 4880 | 4880 | publish | non valorizzato | nessuno |
| 812 | 807 | 807 | publish | traditional | pdb_interactions |
| 4986 | 807 | 807 | publish | non valorizzato | nessuno |
Controllo strutturale, non certificazione scientifica del livello di evidenza. Nessuna modifica WordPress. Prossimo gruppo: candidati successivi e riconciliazione di eventuali duplicati.

## Riscontro primo gruppo e doppia scheda senape
17/17 pubblicate, plant_id effettivi conformi al candidato; 9 livelli evidenza vuoti (#7680,4728,4775,4837,4916,4941,1313,4881,4986). 5 schede con campi di sicurezza vuoti: #711 controindicazioni/interazioni, #7002 controindicazioni, #710 interazioni, #1313 controindicazioni, #812 interazioni. Non equiparare metadato vuoto ad assenza nel testo né riempire senza fonte.
Senape #812 e #4986 entrambe pubblicate, plant_id=807. Riletti i due testi e tutte le relazioni: #812 3 relazioni (#450 Duke, #456 Kew, #5515 caso clinico), #4986 9 relazioni (#3927–3931, #5511–5514), 2 fonti identiche (#808 Kew, #4979 caso clinico) e due record Duke distinti (#136/#4976 da riconciliare in audit fonti). #812 è approfondimento circoscritto alle ustioni, #4986 monografia generale con sezione ustioni e collegamenti reciproci nel testo. Sovrapposizione tematica, non doppione automaticamente eliminabile; conservare entrambe per ora, valutare differenziazione esplicita e canonical/SEO. Nessun trasferimento o cancellazione. Fonti citate rilette dai record, non ricollazionate integralmente in originale in questo lotto.
Prossimo: restanti 88 candidati, quindi metadati dei 94 medicinali non candidati per escludere collegamenti non emersi da titolo; fonti e sicurezza P1/P2, riserve iconografiche ancora aperte.


## Secondo gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1589 | 1583 | 1583 | publish | non valorizzato | pdb_contraindications | 9 | 9 |
| 2251 | 2243 | 2243 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 2 | 2 |
| 1147 | 1133 | 1133 | publish | non valorizzato | nessuno | 11 | 11 |
| 895 | 889 | 889 | publish | non valorizzato | nessuno | 14 | 14 |
| 8583 | 3937 | 3937 | publish | traditional | nessuno | 4 | 4 |
Livelli vuoti: #1589, #2251, #1147, #895. Campi essenziali vuoti: #1589 pdb_contraindications; #2251 pdb_contraindications, pdb_interactions. Relazioni complessive: 40; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 22/105.


## Secondo gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 3483 | 3482 | 3482 | publish | insufficient | nessuno | 19 | 16 |
| 2095 | 2080 | 2080 | publish | non valorizzato | nessuno | 5 | 5 |
| 998 | 992 | 992 | publish | non valorizzato | pdb_side_effects, pdb_contraindications, pdb_interactions | 10 | 10 |
| 1116 | 1104 | 1104 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 9 | 9 |
| 1040 | 1031 | 1031 | publish | non valorizzato | pdb_interactions | 4 | 4 |
Livelli vuoti: #2095, #998, #1116, #1040. Campi essenziali vuoti: #998 pdb_side_effects, pdb_contraindications, pdb_interactions; #1116 pdb_contraindications, pdb_interactions; #1040 pdb_interactions. Relazioni complessive: 47; possibili duplicati API: #3483 (3). Nessuna modifica WordPress. Cumulativo 27/105.


**A.3 — medicinali, secondo gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 27/105. 87 relazioni bibliografiche, 84 coppie scheda–fonte distinte; 8 livelli evidenza vuoti (#1589,2251,1147,895,2095,998,1116,1040), 5 schede con campi sicurezza vuoti (#1589,2251,998,1116,1040). Cardo mariano #3483: 19 relazioni/16 fonti; tre gruppi candidati duplicati #3459 (2662/6215), #3461 (2663/6210), #3462 (2664/6211), riletti localizzatori e claim: generali vs approfondimenti specifici OMS, Cochrane e Nutrients, non cancellare. Cassia #1116: testo live contiene già avvertenze cumarina/BfR, gravidanza, fegato e farmaci, mentre metadati controindicazioni/interazioni vuoti: riserva di allineamento, non assenza di cautele; priorità successiva verifica originale. Nessuna modifica WP né nuova collazione integrale fonti. Tentativi di gruppo più ampio superavano limite chiamate, ripetuti in due sottogruppi da cinque con salvataggio separato; nessun risultato non registrato conteggiato. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo da #1279, 78 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Terzo gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1279 | 1271 | 1271 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 5 | 5 |
| 268 | 266 | 266 | publish | traditional | nessuno | 10 | 10 |
| 946 | 942 | 942 | publish | insufficient | nessuno | 13 | 13 |
| 1480 | 1477 | 1477 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 3 | 3 |
| 1068 | 1057, 6551 | 1057 | publish | non valorizzato | pdb_side_effects, pdb_contraindications, pdb_interactions | 6 | 6 |
Livelli vuoti: #1279, #1480, #1068. Campi essenziali vuoti: #1279 pdb_contraindications, pdb_interactions; #1480 pdb_contraindications, pdb_interactions; #1068 pdb_side_effects, pdb_contraindications, pdb_interactions. Relazioni complessive: 37; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 32/105.


## Terzo gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 6562 | 1057, 6551 | 6551 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 5 | 5 |
| 1369 | 1358 | 1358 | publish | non valorizzato | pdb_interactions | 7 | 7 |
| 639 | 627 | 627 | publish | traditional | pdb_interactions | 6 | 6 |
| 1555 | 1551 | 1551 | publish | traditional | nessuno | 6 | 6 |
| 7808 | 1955 | 1955 | publish | traditional | nessuno | 10 | 10 |
Livelli vuoti: #6562, #1369. Campi essenziali vuoti: #6562 pdb_contraindications, pdb_interactions; #1369 pdb_interactions; #639 pdb_interactions. Relazioni complessive: 34; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 37/105.


**A.3 — medicinali, terzo gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 37/105. 71 relazioni bibliografiche, 71 coppie scheda–fonte distinte; nessun gruppo duplicato segnalato. 5 livelli evidenza vuoti (#1279,1480,1068,6562,1369); 6 schede con campi sicurezza vuoti (#1279,1480,1068,6562,1369,639). Cichorium endivia #1057→medicina #1068 e C. pumilum #6551→#6562 distinti, associazione uno-a-uno confermata. Cicuta #1369: riletto testo e 7 relazioni, avvertenze esplicite su tossicità potenzialmente fatale, urgenza, nessun uso domestico o indicazione terapeutica dimostrata; fonte #7553 Ucar 2026 con limite conferma analitica assente, come da relazione. Metadati evidence_level e interactions vuoti: riserva di allineamento, non assenza di cautele. Henné #7808: testo e 10 relazioni riletti, metadati essenziali completi; G6PD/emolisi, PPD, limiti clinici, sicurezza gravidanza/allattamento e interazioni non definite documentati; fonti #7794,7796,7798,7800,7802,5166 pertinenti secondo localizzatori registrati. Nessuna nuova collazione integrale delle fonti originali, nessuna modifica WP. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo quarto gruppo, 68 candidati residui e 94 non candidati; riserve precedenti mantenute.


## Quarto gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1264 | 1257 | 1257 | publish | non valorizzato | pdb_side_effects, pdb_contraindications, pdb_interactions | 3 | 3 |
| 1241 | 1227 | 1227 | publish | non valorizzato | pdb_interactions | 7 | 7 |
| 1391 | 1383 | 1383 | publish | non valorizzato | pdb_contraindications | 7 | 7 |
| 1795 | 1791 | 1791 | publish | non valorizzato | pdb_tradition, pdb_interactions | 4 | 4 |
| 1493 | 1485 | 1485 | publish | non valorizzato | pdb_contraindications | 5 | 5 |
Livelli vuoti: #1264, #1241, #1391, #1795, #1493. Campi essenziali vuoti: #1264 pdb_side_effects, pdb_contraindications, pdb_interactions; #1241 pdb_interactions; #1391 pdb_contraindications; #1795 pdb_tradition, pdb_interactions; #1493 pdb_contraindications. Relazioni complessive: 26; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 42/105.


## Quarto gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1709 | 1704 | 1704 | publish | traditional | nessuno | 4 | 4 |
| 1823 | 1819 | 1819 | publish | non valorizzato | nessuno | 6 | 6 |
| 4118 | 4117 | 4117 | publish | traditional | nessuno | 11 | 11 |
| 156 | 152 | 152 | publish | traditional | nessuno | 5 | 4 |
| 1759 | 1756 | 1756 | publish | non valorizzato | nessuno | 8 | 8 |
Livelli vuoti: #1823, #1759. Campi essenziali vuoti: nessuno. Relazioni complessive: 34; possibili duplicati API: #156 (1). Nessuna modifica WordPress. Cumulativo 47/105.


**A.3 — medicinali, quarto gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 47/105. 60 relazioni bibliografiche, 59 coppie scheda–fonte distinte; un gruppo candidato duplicato fico #156, fonte Duke #136 relazioni #18 pp.187–190 (usi/rischi) e #27 p.191 (ricerca preliminare), localizzatori e claim differenti: conservare. 7 livelli evidenza vuoti (#1264,1241,1391,1795,1493,1823,1759); 5 schede con campi sicurezza vuoti (#1264,1241,1391,1795,1493), inoltre #1795 tradizione vuota. Riletti estratti dei testi live: coloquintide #1241 tossicità grave e divieto automedicazione, metanalisi 2022 e rassegna 2026 riportate con limiti; cotone #1795 gossipolo, ipokaliemia, rischi riproduttivi, distinzione olio raffinato/semi e dati LactMed/EFSA con ambito distinto; edera #1823 EMA/HMPC/325716/2017 rev.2, preparazioni definite e cautele, livello evidenza da allineare dopo ricollazione; fava #4118 G6PD/favismo, allattamento e levodopa, campi essenziali presenti. Galbano #1759 metadati sicurezza presenti, evidenza non valorizzata; studio combinato non prova del solo galbano secondo meta. Nessuna modifica WordPress, nessuna nuova collazione integrale fonti originali. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo quinto gruppo, 58 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Quinto gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1810 | 1807 | 1807 | publish | traditional | nessuno | 11 | 11 |
| 6583 | 1966 | 1966 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 7 | 7 |
| 2612 | 2610 | 2610 | publish | traditional | nessuno | 13 | 13 |
| 3330 | 3329 | 3329 | publish | insufficient | nessuno | 9 | 9 |
| 767 | 760 | 760 | publish | traditional | nessuno | 7 | 7 |
Livelli vuoti: #6583. Campi essenziali vuoti: #6583 pdb_contraindications, pdb_interactions. Relazioni complessive: 47; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 52/105.


## Quinto gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 2152 | 2140 | 2140 | publish | non valorizzato | nessuno | 6 | 6 |
| 1177 | 1167 | 1167 | publish | non valorizzato | nessuno | 9 | 9 |
| 2529 | 2525 | 2525 | publish | traditional | nessuno | 8 | 8 |
| 604 | 597 | 597 | publish | traditional | pdb_interactions | 9 | 9 |
| 8670 | 1976 | 1976 | publish | non valorizzato | nessuno | 3 | 3 |
Livelli vuoti: #2152, #1177, #8670. Campi essenziali vuoti: #604 pdb_interactions. Relazioni complessive: 35; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 57/105.


**A.3 — medicinali, quinto gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 57/105. 82 relazioni bibliografiche, 82 coppie scheda–fonte distinte; nessun gruppo duplicato segnalato. 4 livelli evidenza vuoti (#6583,2152,1177,8670); 2 schede con campi sicurezza vuoti (#6583 controindicazioni/interazioni, #604 interazioni). Riletti estratti live Retama #2612 (caso Schmid 2006 di intossicazione neonatale, distinzione tossicità/efficacia), Boswellia #767 (non trasferire prove B. serrata), Cistus #1177 (EMA 2025 uso tradizionale delle parti aeree, non resina; dissenso e limiti tossicologici documentati), Pistacia lentiscus #604 (EMA 2016/addendum 2024, distinzione uso tradizionale e consolidato), Linum #8670 (metadati distinguono uso consolidato per stitichezza e tradizionale per lievi disturbi gastrointestinali, rischio ostruzione e ritardo assorbimento; livello da valutare per indicazione). Nessuna nuova collazione integrale delle fonti originali, nessuna modifica WordPress. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo sesto gruppo da #8332, 48 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Sesto gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 8332 | 8330 | 8330 | publish | non valorizzato | pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions | 2 | 2 |
| 2125 | 2114, 2129, 2134 | 2114 | publish | non valorizzato | nessuno | 1 | 1 |
| 8342 | 2114, 2129, 2134 | 2129 | publish | non valorizzato | pdb_part, pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions | 1 | 1 |
| 8338 | 2114, 2129, 2134 | 2134 | publish | non valorizzato | pdb_part, pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions | 2 | 2 |
| 7188 | 2000 | 2000 | publish | non valorizzato | pdb_side_effects, pdb_interactions | 5 | 5 |
Livelli vuoti: #8332, #2125, #8342, #8338, #7188. Campi essenziali vuoti: #8332 pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions; #8342 pdb_part, pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions; #8338 pdb_part, pdb_tradition, pdb_side_effects, pdb_contraindications, pdb_interactions; #7188 pdb_side_effects, pdb_interactions. Relazioni complessive: 11; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 62/105.


## Sesto gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 469 | 467 | 467 | publish | traditional | nessuno | 4 | 4 |
| 6600 | 6599 | 6599 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 12 | 12 |
| 213 | 212 | 212 | publish | traditional | nessuno | 9 | 9 |
| 7199 | 2006 | 2006 | publish | non valorizzato | nessuno | 6 | 6 |
| 2220 | 2206 | 2206 | publish | non valorizzato | pdb_side_effects, pdb_contraindications, pdb_interactions | 3 | 3 |
Livelli vuoti: #6600, #7199, #2220. Campi essenziali vuoti: #6600 pdb_contraindications, pdb_interactions; #2220 pdb_side_effects, pdb_contraindications, pdb_interactions. Relazioni complessive: 34; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 67/105.


**A.3 — medicinali, sesto gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 67/105. 45 relazioni bibliografiche, 45 coppie scheda–fonte distinte; nessun gruppo duplicato segnalato. 8 livelli evidenza vuoti (#8332,2125,8342,8338,7188,6600,7199,2220); 6 schede con campi sicurezza vuoti (#8332,8342,8338,7188,6600,2220). #8332 tradizione vuota; #8342 e #8338 parte e tradizione vuote; #2125 data revisione vuota. Ninfee: #2114→#2125, #2129→#8342, #2134→#8338, tre associazioni distinte; riletti testi live, Duke White Waterlily pp.303–306 non trasferibile indiscriminatamente, serie clinica di 5 casi su prodotti commerciali blue lotus non certifica taxon, studio animale N. lotus non dimostra sicurezza umana; 1/1/2 relazioni rispettivamente, priorità approfondimento bibliografico e allineamento metadati. Mandragora #6600: testo live con intossicazioni Piccillo 2002, alcaloidi tropanici, assenza prove fertilità e divieto rimedi domestici; controindicazioni/interazioni e livello da allineare. Mentha #7199: testo live distingue trial limitati, rischi pulegone/mentofurano e oli concentrati; mandorlo #469 metadati distinguono semi dolci/amari, cianogenicità, allergenicità e limiti terapeutici. Nessuna modifica WordPress, nessuna nuova collazione integrale fonti originali. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo settimo gruppo da #1338, 38 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Settimo gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 1338 | 1326 | 1326 | publish | non valorizzato | pdb_interactions | 5 | 5 |
| 530 | 525 | 525 | publish | traditional | pdb_interactions | 6 | 5 |
| 6642 | 2016 | 2016 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 6 | 6 |
| 7225 | 2022 | 2022 | publish | non valorizzato | nessuno | 6 | 6 |
| 6365 | 1901 | 1901 | publish | traditional | pdb_contraindications, pdb_interactions | 6 | 6 |
Livelli vuoti: #1338, #6642, #7225. Campi essenziali vuoti: #1338 pdb_interactions; #530 pdb_interactions; #6642 pdb_contraindications, pdb_interactions; #6365 pdb_contraindications, pdb_interactions. Relazioni complessive: 29; possibili duplicati API: #530 (1). Nessuna modifica WordPress. Cumulativo 72/105.


## Settimo gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 2055 | 2038 | 2038 | publish | non valorizzato | nessuno | 2 | 2 |
| 141 | 129 | 129 | publish | traditional | nessuno | 7 | 7 |
| 7984 | 3984 | 3984 | publish | traditional | pdb_interactions | 4 | 4 |
| 6659 | 3996 | 3996 | publish | non valorizzato | pdb_contraindications, pdb_interactions | 5 | 5 |
| 1840 | 1834 | 1834 | publish | non valorizzato | pdb_side_effects, pdb_interactions | 4 | 4 |
Livelli vuoti: #2055, #6659, #1840. Campi essenziali vuoti: #7984 pdb_interactions; #6659 pdb_contraindications, pdb_interactions; #1840 pdb_side_effects, pdb_interactions. Relazioni complessive: 22; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 77/105.


**A.3 — medicinali, settimo gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 77/105. 51 relazioni bibliografiche, 50 coppie scheda–fonte distinte; un gruppo candidato duplicato mirto #530, Duke #136, relazioni #254/#274 entrambe pp.281–283 con claim sostanzialmente equivalenti: proposta di riconciliazione da verificare, conservare #254 come candidato canonico previa verifica e approvazione del piano; nessuna cancellazione. 6 livelli evidenza vuoti (#1338,6642,7225,2055,6659,1840); 7 schede con campi sicurezza vuoti (#1338,530,6642,6365,7984,6659,1840); #2055 data revisione vuota. Riletti estratti live oleandro #2055 (tossicità cardiaca grave e divieto rimedi domestici, soltanto 2 relazioni: approfondimento bibliografico prioritario), narciso #6642 (galantamina purificata distinta dalla pianta, casi di intossicazione, controindicazioni/interazioni da allineare), nardo #7225 (pubblicazioni 2025/2026 dello stesso trial, non campioni indipendenti, limiti sicurezza e conservazione), olivo #141 (uso tradizionale EMA distinto da studi clinici discordanti), ortica romana #6659 (non trasferire monografie EMA di U. dioica/U. urens). Nessuna nuova collazione integrale fonti originali, nessuna modifica WordPress. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo ottavo gruppo da #309, 28 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Ottavo gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 309 | 308 | 308 | publish | traditional | nessuno | 5 | 4 |
| 432 | 427 | 427 | publish | traditional | nessuno | 3 | 3 |
| 2396 | 2391 | 2391 | publish | Etnobotanica e descrizione fitochimica; nessuna prova clinica umana specifica verificata per questa specie. | nessuno | 6 | 6 |
| 2327 | 2312 | 2312 | publish | Usi etnobotanici + dati fitochimici e in vitro + studi nutrizionali clinici limitati; non prova clinica di trattamenti per patologie specifiche. | nessuno | 7 | 7 |
| 2357 | 2336 | 2336 | publish | Etnobotanica + in vitro/in vivo preclinici + un trial pilota umano (30 partecipanti, doppio cieco, placebo con miglioramento simile): evidenza clinica debole/insufficiente per terapia consolidata. | nessuno | 5 | 5 |
Livelli vuoti: nessuno. Campi essenziali vuoti: nessuno. Relazioni complessive: 26; possibili duplicati API: #309 (1). Nessuna modifica WordPress. Cumulativo 82/105.


## Ottavo gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 4633 | 4632 | 4632 | publish | non valorizzato | nessuno | 7 | 7 |
| 2548 | 2540 | 2540 | publish | traditional | nessuno | 7 | 7 |
| 2476 | 2464 | 2464 | publish | traditional | nessuno | 8 | 8 |
| 2620 | 2619 | 2619 | publish | non dimostrato per taxon specifico | nessuno | 6 | 6 |
| 2587 | 2585 | 2585 | publish | traditional | nessuno | 12 | 10 |
Livelli vuoti: #4633. Campi essenziali vuoti: nessuno. Relazioni complessive: 40; possibili duplicati API: #2587 (2). Nessuna modifica WordPress. Cumulativo 87/105.


**A.3 — medicinali, ottavo gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 87/105. 66 relazioni bibliografiche, 63 coppie scheda–fonte distinte; tre gruppi di ripetizioni esaminati. Palma #309 Duke #136, relazioni #112 pp.325–329 e #144 pp.327–329: sovrapposizione parziale con dettaglio allergenicità e confronto in vitro distinto; eventuale consolidamento conservativo da valutare, non cancellare. Ranuncolo #2587: Duke #136 relazioni #1662 p.369 e #1663 pp.370–371 distinguono specie propria da OTHER BUTTERCUPS; Dafni–Böck #2069 relazioni #1669 pp.1–2 e #4983 p.9 distinguono metodologia ed esclusione di Ranunculus sp.; conservare tutte. 1 livello evidenza vuoto (#4633), 4 valori narrativi da verificare rispetto a vocabolario controllato (#2396,2327,2357,2620); #2587 traditional da riesaminare perché il testo non attesta uso medico specifico. Nessun campo essenziale dei sei controllati vuoto, nessuna data revisione vuota. Riletti estratti live #2587 protoanemonina e limiti di specie; #2548 e #2476 voucher e tabelle Jaradat2016 discordanti, nessuna efficacia clinica; #2357 allergeni/irritazione e limiti sperimentali. Nessuna modifica WordPress né nuova collazione integrale fonti originali. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo nono gruppo da #2640, 18 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Nono gruppo metadati e relazioni, parte A (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 2640 | 2639 | 2639 | publish | farmacologico-clinico su olio farmaceutico; molte tradizioni altre non validate; elevato rischio tossicologico dei semi | nessuno | 8 | 8 |
| 2690 | 2689 | 2689 | publish | documentazione etnobotanica; dati tossicologici sperimentali di rilievo; evidenza clinica insufficiente | nessuno | 15 | 15 |
| 2678 | 2677 | 2677 | publish | sperimentale in vitro su estratti fogliari; clinica e sicurezza specie-specifiche non stabilite | nessuno | 8 | 8 |
| 2709 | 2708 | 2708 | publish | alimentare tradizionale; fitochimico analitico; preclinico su animali; non studi clinici umani validati | nessuno | 13 | 13 |
| 2768 | 2766 | 2766 | publish | preclinical | nessuno | 12 | 12 |
Livelli vuoti: nessuno. Campi essenziali vuoti: nessuno. Relazioni complessive: 56; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 92/105.


## Nono gruppo metadati e relazioni, parte B (28/11/2026)
5/5 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 3017 | 3016 | 3016 | publish | insufficient | nessuno | 15 | 15 |
| 8679 | 8677 | 8677 | publish | non valorizzato | pdb_tradition | 3 | 3 |
| 2450 | 2441 | 2441 | publish | Etnobotanica storica, dati sperimentali preclinici/non controllati e fonte confusa con Pterocarpus indicus; nessuna prova clinica applicabile ai versetti. | nessuno | 5 | 5 |
| 368 | 367 | 367 | publish | traditional | nessuno | 4 | 4 |
| 3563 | 3561 | 3561 | publish | insufficient | nessuno | 6 | 6 |
Livelli vuoti: #8679. Campi essenziali vuoti: #8679 pdb_tradition. Relazioni complessive: 33; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 97/105.


**A.3 — medicinali, nono gruppo (28/11/2026):** 10/10 candidati verificati live, tutti pubblicati, plant_id corretto; cumulativo 97/105. 89 relazioni bibliografiche, 89 coppie scheda–fonte distinte; nessun gruppo duplicato segnalato. 1 livello evidenza vuoto (#8679), 5 valori narrativi (#2640,2690,2678,2709,2450) da uniformare dopo verifica vocabolario; #3017 insufficient da valutare per preparazione e indicazione, non innalzare automaticamente. Nessun campo sicurezza vuoto; #8679 tradizione vuota, da verificare senza inventare usi; tutte date revisione valorizzate. Riletti estratti live ricino #2640 (olio farmaceutico EMA distinto dai semi, ricina distinta da ricinina, divieto rimedi domestici), robbia #2690 (IARC gruppo 3 non prova innocuità, segnali genotossici e limiti animale/uomo), ruta #2768 (fototossicità, intossicazioni e gravidanza), salice #3017 (Salicis cortex multisp., preparati standardizzati, rischi salicilati), sandalo rosso #2450 (non trasferire attribuzioni P. indicus, distinto da Santalum album). Nessuna nuova collazione integrale fonti originali, nessuna modifica WordPress. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Prossimo ultimo gruppo da #4271, 8 candidati residui e 94 non candidati, riserve precedenti mantenute.


## Decimo gruppo metadati e relazioni, parte A (28/11/2026)
4/4 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 4271 | 4269 | 4269 | publish | clinical | nessuno | 7 | 7 |
| 8701 | 1990 | 1990 | publish | preclinical | nessuno | 3 | 3 |
| 3253 | 3252 | 3252 | publish | insufficient | nessuno | 15 | 15 |
| 7293 | 5690 | 5690 | publish | non valorizzato | pdb_interactions | 5 | 5 |
Livelli vuoti: #7293. Campi essenziali vuoti: #7293 pdb_interactions. Relazioni complessive: 30; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 101/105.


## Decimo gruppo metadati e relazioni, parte B (28/11/2026)
4/4 associazioni candidate confermate, pubblicate. Lettura live atlas-get meta e atlas-relations source_citations. Relazioni non equivalgono a fonti distinte né a verifica delle fonti originali.
| Medicina | Piante candidate nella riga | plant_id effettivo | Stato | Livello registrato | Campi essenziali vuoti | Relazioni | Fonti distinte |
|---|---|---|---|---|---|---|---|
| 3750 | 3749 | 3749 | publish | insufficient | nessuno | 9 | 9 |
| 2301 | 2291 | 2291 | publish | insufficient | nessuno | 22 | 22 |
| 146 | 143 | 143 | publish | established | nessuno | 3 | 3 |
| 1439 | 1432 | 1432 | publish | non valorizzato | nessuno | 8 | 8 |
Livelli vuoti: #1439. Campi essenziali vuoti: nessuno. Relazioni complessive: 42; possibili duplicati API: nessuno. Nessuna modifica WordPress. Cumulativo 105/105.


## Completamento conteggi bibliografici primo gruppo — parte A
| Medicina | Relazioni | Fonti distinte |
|---|---|---|
| 4329 | 7 | 7 |
| 4418 | 6 | 6 |
| 640 | 6 | 6 |
| 7680 | 8 | 8 |
| 670 | 11 | 11 |
| 711 | 6 | 6 |
| 7002 | 5 | 5 |
| 710 | 3 | 3 |
| 4728 | 8 | 8 |
Ripetizioni per fonte: []. Nessuna cancellazione automatica; localizzatori/claim preservati per riconciliazione.


## Completamento conteggi bibliografici primo gruppo — parte B
| Medicina | Relazioni | Fonti distinte |
|---|---|---|
| 4775 | 5 | 5 |
| 4837 | 14 | 14 |
| 4916 | 8 | 8 |
| 4941 | 6 | 6 |
| 1313 | 10 | 10 |
| 4881 | 3 | 3 |
| 812 | 3 | 3 |
| 4986 | 9 | 9 |
Ripetizioni per fonte: []. Nessuna cancellazione automatica; localizzatori/claim preservati per riconciliazione.


**A.3 — medicinali, decimo gruppo e chiusura del censimento candidati (28/11/2026):** 8/8 pubblicati, plant_id corretto, 72 relazioni e 72 coppie scheda–fonte distinte; nessun gruppo duplicato segnalato. #7293 e #1439 evidenza vuota, #7293 interazioni vuote. Metadati #4271 clinical da calibrare per formulazione/co-terapia e flusso partecipanti discordante; #146 established circoscritto all'estratto EMA specifico; #3253 preclinica e interazioni ipotetiche; #2301 distingue taxa, formulazioni e coorti; #1439 cautele interazioni e limiti clinici. Ricontate tutte le righe e completati conteggi relazioni del primo gruppo (17/17), senza doppioni aggiuntivi. Totale 105/105 ID medicinali pubblicati, 104 piante distinte su 113, 741 relazioni bibliografiche, 733 coppie scheda–fonte distinte (non numero di opere uniche). 51 evidence_level vuoti, 9 valori narrativi, 37 schede con almeno un campo sicurezza vuoto, 38 con almeno uno dei sei campi essenziali vuoto; campi: {"pdb_part":2,"pdb_tradition":5,"pdb_evidence_summary":0,"pdb_side_effects":9,"pdb_contraindications":23,"pdb_interactions":32}. Date di revisione vuote già rilevate #2125/#2055; bibliografia con <=2 relazioni: #2251 (2), #8332 (2), #2125 (1), #8342 (1), #8338 (2), #2055 (2). 9 piante senza candidato da titolo, da verificare sui 94 record non candidati dell'inventario iniziale (199 totali); nessuna nuova scheda automaticamente. Censimento strutturale dei candidati chiuso, NON chiusura scientifica A.3. Priorità: controllo plant_id dei 94 record residui, verifica vocabolario evidence_level e allineamenti con fonte originale, sicurezza P1, riconciliazioni documentate e riserve iconografiche/ATL. Nessuna modifica WordPress e nessuna nuova collazione integrale fonti originali. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M11 — non candidati, lotto 1 (28/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione |
|---|---|---|---|---|---|
| 564 | 557 | publish | traditional | interactions | 2026-11-17 |
| 671 | 667 | publish | traditional | nessuno | 2026-11-18 |
| 740 | 737 | publish | traditional | interactions | 2026-11-18 |
| 750 | 747 | publish | traditional | nessuno | 2026-11-24 |
| 836 | 831 | publish | insufficient | contraindications, interactions | 2026-11-18 |
| 855 | 849 | publish | preclinical | interactions | 2026-11-24 |
| 856 | 850 | publish | traditional | nessuno | 2026-11-24 |
| 878 | 874 | publish | vuoto | nessuno | 2026-11-24 |
| 911 | 0 | publish | vuoto | tutti e sei | vuota |
| 928 | 0 | publish | vuoto | tutti e sei | vuota |
Tutti i campi hanno prefisso pdb_. Verifica della corrispondenza delle otto piante tramite inventario live pubblicato (100+100+43); nessuna di queste otto né dei due candidati nominali #905/#922 ricade nelle 113 piante A.3. #911 testo distingue fiori/estratti/olio alimentare, segnala rischi gravidanza/sanguinamento e possibili interazioni; localizzatori: Duke Safflower pp82–83 nel testo, relazione #136 Activities/Indications/Dosages/Downsides; #909 Bai et al. 2025 PMID40918514. #928 testo distingue usi folklorici ed efficacia, prudenza gravidanza/allattamento/diabete e attribuzione di neurotossicità equina fra specie; Duke Purple Star Thistle pp87–88 nel testo, relazione #136 Activities/Indications/Dosages/Downsides, PMID21527781 citato nel testo, da verificare. Accesso: testo nativo dei record WordPress e relazioni registrate, non fonti originali. 3 evidence_level vuoti, 6 schede con almeno un campo sicurezza vuoto (4+2), 2 date revisione vuote. Non sommare questi record alle statistiche dei 105 candidati. Nessun doppione stabilito. Primo tentativo inventario con tipo errato pdb_medicinal respinto, corretto in pdb_medicine; nessun impatto sui dati. Prossimo #1020.


**A.3-M11 — primo lotto non candidati (28/11/2026):** preflight live: tema Erbario Biblico 1.1.2, pdb-atlante 0.2.15, 243 piante, 363 passi, 189 lemmi, 198 medicinali pubblicati, 2057 fonti, 70 famiglie, totale 3050 CPT pubblicati. Inventario medicinali status=any pagine 100+99+0: 199 ID distinti, 198 publish+1 draft; tutti i 105 candidati precedenti presenti; 94 residui estratti per differenza insiemistica e ordinati per ID crescente. Verificati 10/94 ID mediante atlas-get meta; 8 plant_id non nulli, tutti corrispondenti a piante pubblicate ma fuori dall'insieme dei 113 ID A.3 (ricontato dalla concordanza ATL); #911 e #928 plant_id=0, riletti due volte, tutti i sei metadati essenziali, evidence_level e data revisione vuoti. Testi live e relazioni di entrambe riletti: cartamo #911 (2 relazioni, #136/#909), calcatreppola #928 (1 relazione #136, riferimento PMID21527781 nel testo senza corrispondente relazione rilevata). Candidati botanici nominali #905 e #922 entrambi pubblicati e fuori A.3; non assegnare automaticamente. P1-D verifica integrità associazioni/metadati e collazione delle fonti, priorità sicurezza anche #855 (interazioni vuote), #878 (livello vuoto). Nessun nuovo collegamento positivo alle 113 piante; nove assenze nominali ancora non certificate. Cumulativo 115/199 medicinali controllati strutturalmente (105 candidati+10 residui); 84 residui, prossimo #1020. Nessuna modifica WP, nessuna nuova collazione originale, non dedurre assenza di informazioni dal metadato vuoto. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md). Riserve ATL/iconografiche/medicinali precedenti mantenute.


## A.3-M12 — non candidati, lotto 2 (28/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 1020 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1091 | 1084 | publish | vuoto | side_effects, contraindications, interactions | 2026-11-25 | 6/6 |
| 1208 | 1198 | publish | vuoto | contraindications | 2026-11-26 | 8/8 |
| 1296 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1409 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1425 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1472 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1578 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 1604 | 1598 | publish | vuoto | side_effects, contraindications, interactions | vuota | 3/3 |
| 1719 | 1716 | publish | vuoto | contraindications, interactions | vuota | 2/2 |
Campi con prefisso pdb_. Candidature nominali NON assegnate, tutte pubblicate e fuori A.3: #1020→#1014 Cercis siliquastrum; #1296→#1287 Commiphora africana; #1409→#1401 Crocus damascenus; #1425→#1420 Crocus hyemalis; #1472→#1469 Cucumis melo (distinto dal record #1456 Cucumis chate); #1578→#1575 Curcuma longa. Testi live letti: #1020 Duke pp93–94, Oxford #1017, usi alimentari/folklorici senza prove cliniche; #1296 Duke pp126–128, review #1295 2024, distinzione fra specie Commiphora; #1409 Duke p143 e Kew #1406, #1425 Duke p143 e Kew #1422, testo cita Moldenke voci81–84 pp86–87 (nessuna relazione Moldenke rilevata), nessuna trasposizione delle prove dello zafferano; #1472 Duke pp148–151 e fig1.36 p149, fonte #1473 Vouldoukis 2004 preclinico citato da Duke, non prova del frutto come terapia; #1578 Duke pp162–168, fig1.40 p163, fonte #1579 NCCIH 2025–2026, cautele epatobiliari e danno epatico da integratori, Kew citato nel testo senza relazione corrispondente rilevata. Relazioni degli altri: #1091 fonti 136,1088,1089,1090,1064,775 p76; #1208 1204,1200,1205,1207,1203,1206,7171,7575 (Politeo 2018 pp771–774 tabb1–3); #1604 136,1605,6896 p151 sez B.3c; #1719 136 pp177–178 (PDF203–204),1718 Singh BSI 2005 pp155–157. Accesso: testo nativo WP e localizzatori registrati, non collazione originale. Nessuna inferenza di efficacia né modifica; priorità anche #1091,1208,1604,1719 per allineamento e fonti. Totale 31/31 relazioni/coppie distinte. Cumulativo 20/94, prossimo #1728.


**A.3-M12 — secondo lotto non candidati (28/11/2026):** checkpoint M11 riletto, inventario status=any 199 ID (105 candidati, 10 residui già verificati, 84 da verificare a inizio lotto). Lettura live atlas-get meta di 10/10 ID #1020–#1719 in ordine crescente; tutti publish. Quattro plant_id effettivi validi (1084,1198,1598,1716), esterni alle 113 piante A.3; sei plant_id=0 (#1020,1296,1409,1425,1472,1578). Inventario botanico live 243 pubblicate: candidati nominali rispettivamente #1014,1287,1401,1420,1469,1575, tutti esterni ad A.3; da riconciliare previa verifica, nessun link assegnato automaticamente. Tutti 10 evidence_level vuoti e almeno un campo sicurezza vuoto; otto date revisione assenti (sei scollegati + #1604/#1719). 31 relazioni bibliografiche, 31 coppie scheda–fonte distinte, nessun gruppo duplicato segnalato. Riletti i sei testi senza plant_id: contenuti scientifici e cautele presenti, non equivalgono a metadati compilati. Crochi #1409/#1425: distinguono C. sativus e rischio confusione Colchicum, nessuna terapia specifica; curcuma #1578: cautele epatobiliari e formulazioni concentrate, P1 sicurezza/allineamento; mirra africana #1296: non trasferire dati di altre Commiphora. P1-D associazioni/metadati delle sei, sicurezza da verificare con fonti originali. Totali non candidati: 20/94 letti, 12 plant_id validi esterni ad A.3, 8 nulli/zero, nessun nuovo collegamento positivo; 13 livelli evidenza vuoti, 16 schede con campi sicurezza vuoti, 10 date revisione assenti. Inventario complessivo 125/199 controllati strutturalmente, 74 residui, prossimo #1728. Nove assenze nominali ancora non certificate. Nessuna modifica WP, nessuna nuova collazione originale, riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M13 — non candidati, lotto 3 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 1728 | 0 | publish | vuoto | tutti e sei | vuota | 1/1 |
| 1748 | 0 | publish | vuoto | tutti e sei | vuota | 1/1 |
| 1778 | 0 | publish | vuoto | tutti e sei | vuota | 1/1 |
| 1860 | 0 | publish | vuoto | tutti e sei | vuota | 1/1 |
| 1877 | 0 | publish | vuoto | tutti e sei | vuota | 1/1 |
| 2067 | 2063 | publish | vuoto | nessuno | 2026-11-26 | 5/5 |
| 2171 | 0 | publish | vuoto | tutti e sei | vuota | 2/2 |
| 2194 | 0 | publish | vuoto | tutti e sei | vuota | 3/3 |
| 2240 | 2224 | publish | vuoto | contraindications, interactions | 2026-11-21 | 3/3 |
| 2265 | 2260 | publish | vuoto | contraindications, interactions | 2026-11-21 | 2/2 |
Campi con prefisso pdb_. Candidature nominali NON assegnate, tutte pubblicate e fuori A.3: #1728→#1723 Elaeagnus angustifolia; #1748→#1745 Eruca sativa; #1778→#1771 Fraxinus ornus; #1860→#1855 Hyacinthus orientalis; #1877→#1873 Hyoscyamus aureus; #2171→#2159 Paliurus spina-christi; #2194→#2187 Pancratium maritimum. Testi live: #1728 Duke pp178–181, Moldenke p98, trial PMID27330526, solo relazione #136, non generalizzare trial; #1748 Duke pp183–185, relazione #136, distinguere foglie alimentari e olio/estratti; #1778 Moldenke p32, Duke pp194–196, Oddo et al. 2002 Plant Biosyst 136(1):29–34, Spadaro/Raimondo 2022 AFNS 6(1):38–48, solo relazione #136, manna distinta dal mannitolo purificato; #1860 Duke p210, Tennessee Poison Center, ASPCA, Kew/Flora of Israel citati, solo relazione #136; #1877 Duke p212, Dafni/Yaniv 1994 J Ethnopharmacol 44(1):11–18, PMC4101135, California Poison Control e linee guida non identificate precisamente nel testo, solo relazione #136; mantenere cautele e collazionare. #2171 Duke p316 (relazione #136 senza localizzatore), #2164 Molecules 2026 31(1):87, testo distingue concentrazioni e esposizione; #2194 Duke pp316–317 (relazione #136 senza localizzatore), #2190 PMID35448871 (2022), #2191 NC State Extension; #2240 Duke pp320–325 (#136 senza localizzatore), #2230 EFSA 2018 DOI 10.2903/j.efsa.2018.5243, #2232 FDA 2026; #2067 relazioni #136 pp298–303, #2071 LiverTox, #775 p96, #7122 sez3.2–3.4 e discussione, #6730 NH XX §§182–184; #2265 relazioni #136/#2069 entrambe senza localizzatore. Accesso: testo nativo WP e relazioni registrate, non fonti originali. Nessun doppione segnalato, nessuna modifica; da verificare localizzatori mancanti e bibliografia citata nel testo ma non collegata. Cumulativo 30/94, prossimo #2278.


**A.3-M13 — terzo lotto non candidati (29/11/2026):** checkpoint M12 riletto e inventario live 199 medicinali (74 residui iniziali). 10/10 ID #1728–#2265 in ordine crescente verificati mediante atlas-get meta, tutti publish; tre plant_id validi (2063,2224,2260), esterni alle 113 piante A.3; sette plant_id=0 (#1728,1748,1778,1860,1877,2171,2194), candidature botaniche rispettivamente #1723,1745,1771,1855,1873,2159,2187, tutte pubblicate e fuori A.3, nessuna assegnazione automatica. 10 livelli evidenza vuoti, nove schede con almeno un campo sicurezza vuoto (tutte eccetto #2067), sette date revisione assenti. 20 relazioni bibliografiche, 20 coppie distinte, nessun gruppo duplicato segnalato; cinque schede con una sola relazione Duke (#1728,1748,1778,1860,1877). Riletti testi delle sette scollegate e papavero #2240: P1 sicurezza #1860 giacinto (distinzione Hyacinthoides e tossicità bulbo), #1877 giusquiamo (tropani, sindrome anticolinergica, urgenza), #2171 marruca (rischio cianogenico, non inferire sicurezza da concentrazioni), #2194 giglio di mare (alcaloidi, tossicità bulbi), #2240 papavero (alimento vs altre parti, rischi respiratori e sedativi); fonti moderne citate nei testi di #1860/#1877 non rilevate come relazioni, da collazionare. #2265 priorità allineamento sicurezza, #2067 livello da verificare. Cumulativo non candidati 30/94: 15 plant_id validi esterni ad A.3, 15 zero, 23 livelli evidenza vuoti, 25 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante, nove assenze nominali ancora non certificate. Inventario 135/199 controllati strutturalmente, 64 residui; prossimo #2278. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M14 — non candidati, lotto 4 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 2278 | 2271 | publish | vuoto | contraindications, interactions | 2026-11-21 | 1/1 |
| 2279 | 2272 | publish | vuoto | contraindications, interactions | 2026-11-21 | 1/1 |
| 2384 | 2363 | publish | narrativo | nessuno | 2026-11-21 | 2/2 |
| 2415 | 2402 | publish | narrativo | nessuno | 2026-11-21 | 3/3 |
| 2429 | 2420 | publish | narrativo | nessuno | 2026-11-21 | 3/3 |
| 2459 | 2455 | publish | traditional | nessuno | 2026-11-21 | 3/3 |
| 2511 | 2508 | publish | traditional | nessuno | 2026-11-21 | 5/5 |
| 2569 | 2567 | publish | traditional | nessuno | 2026-11-21 | 8/8 |
| 2665 | 2664 | publish | narrativo | nessuno | 2026-11-22 | 5/5 |
| 2733 | 2732 | publish | narrativo | nessuno | 2026-11-22 | 4/4 |
Campi con prefisso pdb_. Valori narrativi registrati: #2384 etnobotanica generica e nessuna terapia clinicamente documentata; #2415 etnobotanica storica non controllata; #2429 alimento consolidato/preclinica e rischio EFSA semi; #2665 uso alimentare e limitata clinica per specifiche formulazioni osteoartrosi; #2733 alimentare/etnobotanica e preclinica. Non normalizzare prima di verifica vocabolario e fonti. Relazioni e testi WP: #2278 Duke pp334–335 nel testo, #2279 pp335–337, entrambe relazione #136 senza localizzatore; #2384 #2366 POWO uses, #135 Moldenke grasses paragraph; #2415 #136 pp350–352, #2405 Frontiers 2026 review fisiologia stress non clinica, #2069 metodologia; #2429 #136 pp352–355, #2426 EFSA CONTAM 2016 doi:10.2903/j.efsa.2016.4424, #2069 pp1–2; #2459 #136 pp367–369 OTHER OAKS, #2069 metodologia, #2460 POWO 920259-1; #2511 #136 pp367–369, #135 pp194–195, #2069 pp1–2, #2467 POWO, #2504 Oak Compendium; #2569 #2551/#2559/#2561 POWO, #2565 LusoQuercus, #135 pp193,195–196, #136 pp367–369, #2069 pp1–2, #2555 Universidade de Évora; testo cita Post1896 pp738–739 senza relazione diretta rilevata; #2665 #136 pp380–383, #2661 Christensen 2008 PMID18407528, #2662 USDA, #2659 POWO, #1554 Zohary p181, testo cita Winther 2005 e Moldenke pp205–206 senza relazione diretta rilevata; #2733 #2729 Mehiou 2024, #2730 Mehiou 2025 PMC12389366, #136 pp386–387 OTHER RUBUS, #2726 POWO, testo cita Moldenke pp206–207 senza relazione diretta rilevata. Accesso: testo nativo WP (8/10, esclusi #2384/#2415) e relazioni registrate 10/10, non fonti originali. Verifica strutturale, non certificazione scientifica. Totale 35/35 relazioni/coppie distinte. Cumulativo 40/94, prossimo #2744.


**A.3-M14 — quarto lotto non candidati (29/11/2026):** checkpoint M13 riletto e inventario live 199 medicinali (64 residui iniziali). 10/10 ID #2278–#2733 in ordine crescente, tutti publish; 10 plant_id effettivi non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. 2 evidence_level vuoti (#2278,#2279), 5 narrativi (#2384,#2415,#2429,#2665,#2733), 3 traditional (#2459,#2511,#2569) da riesaminare per specificità del taxon. 2 schede con campi sicurezza vuoti (#2278,#2279 controindicazioni/interazioni), nessuna data revisione assente. 35 relazioni bibliografiche, 35 coppie distinte, nessun gruppo duplicato segnalato. Riletti testi di otto schede: pini #2278/#2279 (cautele resine e allergia pinoli, una sola relazione Duke ciascuno, localizzatori assenti); albicocco #2429 (P1 sicurezza: polpa distinta da semi cianogenici, EFSA 2016, nessuna terapia oncologica validata); querce #2459/#2511/#2569 (usi industriali o confronti di genere non documentano uso medicinale specie-specifico, traditional da rivalutare senza automatismi; Post citato nel testo #2569 ma non nella lista relazioni); rosa #2665 (metanalisi 2008 su specifici preparati, Winther 2005 e Moldenke citati senza relazione diretta rilevata); rovo #2733 (studio 2025 preclinico, non trasferire effetti cardiovascolari animali all'uomo; Moldenke citato senza relazione diretta rilevata). Cumulativo non candidati 40/94: 25 plant_id validi esterni ad A.3, 15 zero, 25 livelli evidenza vuoti, 5 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 145/199 controllati strutturalmente, 54 residui; prossimo #2744. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M15 — non candidati, lotto 5 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 2744 | 2743 | publish | narrativo | nessuno | 2026-11-22 | 7/7 |
| 2761 | 2760 | publish | narrativo | nessuno | 2026-11-22 | 8/8 |
| 2798 | 2797 | publish | insufficient | nessuno | 2026-11-22 | 10/10 |
| 2815 | 2814 | publish | insufficient | nessuno | 2026-11-22 | 6/6 |
| 2877 | 2876 | publish | insufficient | nessuno | 2026-11-22 | 7/7 |
| 2890 | 2889 | publish | insufficient | nessuno | 2026-11-22 | 11/11 |
| 2947 | 2946 | publish | insufficient | nessuno | 2026-11-22 | 12/12 |
| 2977 | 2976 | publish | insufficient | nessuno | 2026-11-22 | 13/13 |
| 3029 | 3028 | publish | insufficient | nessuno | 2026-11-22 | 12/12 |
| 3051 | 3050 | publish | insufficient | nessuno | 2026-11-22 | 14/14 |
Campi con prefisso pdb_. Valori narrativi: #2744 alimentazione/etnobotanica/preclinica e insufficienza prove cliniche; #2761 EMA traditional use, non well-established, studi anche combinazioni e linee guida 2023 condizionate. Non normalizzare prima di verifica vocabolario e fonti. Relazioni lette: #2744 fonti 136 pp389–390 (testo bibliografia pp388–390, localizzatore da verificare),2742 PMC12714801,2740,2738,135 pp74–75,2746 MSKCC 2023,2747 NCI PDQ 2025; #2761 136 pp393–394 (testo bibliografia pp391–394),2752 EMA/HMPC/188804/2017 e addendum 2026,2753 linee guida SVS/AVF/AVLS 2023 II,2754 PMC12655856,2755 PMC11013740,2751,135 pp206–207,2042 p431; #2798 135 pp208–209,2042 p478,136 pp394–396,2799,2773 PMC3733200,2800 WHO INTOX PIM475,2801 PMC11697671,2802 PMID42680583,2803 PMC8400350,2069; #2815 135 pp210–214,2820 PMID33262788,2824 CDC 2021,2825 EFSA QPS 2026 doi:10.2903/j.efsa.2026.9824,2860 EFSA beta-glucani 2011,2861 PMID36806741 (titolo ripetuto nel testo, non doppia relazione); #2877 135 pp214–215,136 pp397–402,2869,2870 Hansen2025,2873 Berthold2006,2874 PMID28730734,2875 Food Control2026; #2890 135 pp215–216,136 pp402–403,2042 pp480–482,2892,2895 BDB H1287,2900 PMC12524015,2901 PMC13413316,2902 Plants2026 15:2861,2903 doi:10.1080/13102818.2024.2326291,2899,2924 doi:10.1016/j.jas.2006.01.004; #2947 135 pp215–216,2042 pp480–482,2041 p686,136 pp402–403,2924,2928,2931 PMC9921767,2932 PMC8625059,2933 PMC9031041,2934 PMC10295272,2935,2900; #2977 136 pp404–405,1554 p131,135 pp216–217,2952,2958 Shah2016,2959,2960 EMA Salicis cortex 2017,2962,2961,2982 USP2019,2983 HPLC2009,2042 pp414–416,2954; #3029 136 pp409–410,3024,3025 Köhler2023,2960,3021,135 pp216–217,1554 pp130–131,2069,2982,2983,3023,3026; #3051 136 pp411–412,135 pp216–217,3001,3041,3042 Belyaeva2009,3043 Marchenko/Kuzovkina2022,3046 Ramos2019,3025,3047 Gawenda-Kempczyńska2026,2960,2982,2959,1554 pp130–131,3048. Accesso: metadati e relazioni 10/10, estratti di testo nativo WP 10/10 (risposta aggregata troncata in parte, nessuna attestazione di lettura integrale), non fonti originali. Totale 100/100 relazioni/coppie distinte. Cumulativo 50/94, prossimo #3074.


**A.3-M15 — quinto lotto non candidati (29/11/2026):** checkpoint M14 riletto e inventario live 199 medicinali (54 residui iniziali). 10/10 ID #2744–#3051 in ordine crescente, tutti publish; 10 plant_id non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. Nessun evidence_level vuoto, 2 narrativi (#2744,#2761) e 8 insufficient; nessun campo essenziale vuoto e nessuna data revisione assente. 100 relazioni bibliografiche, 100 coppie scheda–fonte distinte, nessun gruppo duplicato segnalato. Letti estratti dei testi live: #2744 ossalati, distinzione Rumex/Oxalis e riserve Essiac; #2761 Ruscus rizoma, EMA traditional use e distinzione formulazioni singole/combinate da verificare; #2798 ruta comune, distinta da R. chalepensis, rischio fototossico e sistemico/gravidanza, Zohary p90 citato ma non relazione diretta rilevata; #2815 Saccharomyces è fungo, alimenti/ceppi probiotici distinti, fungemia in vulnerabili, duplicazione testuale della bibliografia della review 2023 (non duplicato relazionale); #2877 distingue prodotti della canna e ibridi; #2890/#2947 salicornie annuale/perenne, sodio, contaminanti, ceneri caustiche, evitare trasposizioni; #2977/#3029/#3051 salici, non estendere automaticamente monografia EMA Salicis cortex e dati sulla salicina ad altri taxa o preparati; #3051 identità storica S. fragilis vs ibrido moderno S. × fragilis da preservare. P1 sicurezza ruta, ossalati, salicilati e probiotici in vulnerabili; verifica originale ancora necessaria. Cumulativo non candidati 50/94: 35 plant_id validi esterni ad A.3, 15 zero, 25 livelli evidenza vuoti, 7 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 155/199 controllati strutturalmente, 44 residui; prossimo #3074. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M16 — non candidati, lotto 6 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 3074 | 3073 | publish | insufficient | nessuno | 2026-11-22 | 15/15 |
| 3100 | 3099 | publish | insufficient | nessuno | 2026-11-22 | 10/10 |
| 3125 | 3124 | publish | insufficient | nessuno | 2026-11-22 | 13/13 |
| 3153 | 3152 | publish | vuoto | nessuno | 2026-11-22 | 14/14 |
| 3180 | 3179 | publish | insufficient | nessuno | 2026-11-22 | 10/10 |
| 3213 | 3212 | publish | insufficient | nessuno | 2026-11-22 | 14/14 |
| 3294 | 3293 | publish | insufficient | nessuno | 2026-11-22 | 14/14 |
| 3353 | 3352 | publish | insufficient | nessuno | 2026-11-22 | 8/8 |
| 3376 | 3375 | publish | insufficient | nessuno | 2026-11-22 | 10/10 |
| 3409 | 3408 | publish | insufficient | nessuno | 2026-11-22 | 13/13 |
Campi con prefisso pdb_. Relazioni lette (identificativi e localizzatori registrati): #3074: 2069 tab3 p9,3063,3064,3065,3067,3068 Dissanayake2017,3072 El Sayed2015,2959,2960 EMA 2017,2982 USP2019,3071,135 pp216–217,136 pp404–412 (assenza),1554 pp130–131,3070; #3100: 3090,3091,3095 Egyptian Pharm J12:90–94,3096 Plants2022 11:714 §4.8,3097 doi:10.1080/14756366.2022.2102005,3098,135 pp215–216,136 pp413–414,2924,2041 p690; #3125: 3114,3115,3119 doi:10.1002/jemt.24316,3120 doi:10.1515/biol-2022-0962,3121 doi:10.3389/fimmu.2024.1379833,3122,3096,3097,135 pp215–216,136 pp413–415,2924,2041 pp689–690,3098; #3153: 136 pp415–418,3140,3143,3144 Ramli2022 J Ethnopharmacol298:115598,3145 PMC12140835,3146 doi:10.3390/healthcare12212150,3147 doi:10.1007/s44445-026-00262-9,3148 review2025 recessione gengivale,3149 studio BITC2017,3150 scoping review2021,3142,2069,1554 p35,3151 pp21–22; #3180: 3169,3170,3174,3175,3176 Nat Prod Res2020 34(20):2981–2985,135 p218 voce198,2041 p634,136,2069,3172; #3213: 3198,3199,3204 ISO3518:2025,3205 Burdock/Carabin2008,3206 Moy/Levenson2017,3207,3208,3209,3210 Haque2018,3211 review2025,3203 IUCN2018,135 pp47,188–189,2043 p49,2069; #3294: 3280,3281,3282,3283 IUCN,3284 CITES Appendice I,3288 PMID6177164 dermatite allergica,3289 Heliyon2024,3290 Pharmaceuticals2026 19:1678,3291 review2026,3292 FDA Import Alert54-10,136 pp419–421,135 pp218–219 voce199,2042 p341,2069; #3353: 3338,3339,3343 PMID35597313,3340 pp120–121 voce117,3341 p832,3342 pp60–62,2069,1554 p135; #3376: 3357,3363 Agronomy2023 13:615 tab2,3364 PROTA,3365 Hroudová2007 pp81–102,3362,3359 pp120–121 voce119,3360 p833,3361 pp433–437,1554 p135,2069; #3409: 3380,3382,3383 pp423–424,3384 p160,3385 p475,3386 pp153–154,3387 PMID9434612,3388 doi:10.1186/1746-4269-5-42,3389 doi:10.1080/14786419.2017.1283494,3390 doi:10.3390/plants12081622,3391 doi:10.3390/pr14193113,3392 doi:10.1007/s13205-026-04919-4,2069. Accesso: metadati e relazioni 10/10, estratti mirati dei testi nativi WP 10/10, non fonti originali. Totale 121/121 relazioni/coppie distinte. Cumulativo 60/94, prossimo #3419.


**A.3-M16 — sesto lotto non candidati (29/11/2026):** checkpoint M15 riletto e inventario live 199 medicinali (44 residui iniziali). 10/10 ID #3074–#3409 in ordine crescente, tutti publish; 10 plant_id non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. Un evidence_level vuoto (#3153 Salvadora persica), 9 insufficient; nessun campo essenziale vuoto e nessuna data revisione assente. 121 relazioni bibliografiche, 121 coppie scheda–fonte distinte, nessun gruppo duplicato segnalato. Estratti testuali live di 10/10: #3074 safsaf, non trasferire monografia EMA Salicis cortex e nomenclatura storica; #3100/#3125 distinguere taxa, attività sperimentali e ceneri caustiche, allergia polline #3125; #3153 miswak, trial e revisioni per placca/gengivite, eterogeneità di specie, tecnica e durata, rischio parodontale da valutare; livello vuoto da allineare dopo ricollazione, non generalizzare ad altre indicazioni. #3180 Salvia judaica, citotossicità in vitro non terapia; #3213 sandalo bianco, piccoli studi dermatologici su formulazioni specifiche, non trasferire ad altri oli; #3294 Dolomiaea costus, P1 allergia e rischio sostituzioni/contaminazioni con Aristolochia, tutela CITES e IUCN da verificare; #3353 antifungini sperimentali non clinici; #3376 usi alimentari e categoria Kew veleno non equivalgono a tossicità clinica generalizzata; #3409 nitrati variabili e assenza di prove cliniche per calcolosi e altri usi. P1 sicurezza soprattutto #3125,#3153,#3294,#3409, senza certificazione delle fonti. Cumulativo non candidati 60/94: 45 plant_id validi esterni ad A.3, 15 zero, 26 livelli evidenza vuoti, 7 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 165/199 controllati strutturalmente, 34 residui; prossimo #3419. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M17 — non candidati, lotto 7 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/fonti distinte |
|---|---|---|---|---|---|---|
| 3419 | 2104 | publish | insufficient | nessuno | 2026-11-22 | 7/7 |
| 3448 | 3447 | publish | vuoto | nessuno | 2026-11-22 | 10/10 |
| 3524 | 3523 | publish | insufficient | nessuno | 2026-11-22 | 14/14 |
| 3537 | 3535 | publish | insufficient | nessuno | 2026-11-22 | 3/3 |
| 3598 | 3597 | publish | insufficient | nessuno | 2026-11-22 | 5/5 |
| 3631 | 3630 | publish | insufficient | nessuno | 2026-11-22 | 8/8 |
| 3671 | 3670 | publish | insufficient | nessuno | 2026-11-22 | 4/4 |
| 3696 | 3695 | publish | insufficient | nessuno | 2026-11-22 | 9/9 |
| 3799 | 3798 | publish | insufficient | nessuno | 2026-11-22 | 5/5 |
| 3818 | 3817 | publish | insufficient | nessuno | 2026-11-23 | 9/9 |
Campi con prefisso pdb_. Relazioni lette (identificativi e localizzatori registrati): #3419: 3413 doi:10.3390/medicines6020053,3414 Plants2025 14:2006,3382 pp83–100,3384 p160,3385 pp474–475,3386 pp153–154,3383 pp423–424 confronto S.hispanicus; #3448: 3421,3423 pp425–428,3424 p140,3425 EMA Sennae folium,3426 EMA Sennae fructus,3427 assessment report rev1,3428 doi:10.14309/ajg.0000000000002227,3429 doi:10.2903/j.efsa.2018.5090,3433 doi:10.1002/cbdv.71789,2069; #3524: 3489,3495,3493 pp437–438,3497,3498 doi:10.1080/13102818.2021.1993087,3499 PMID38027920,3500 PMID38841505,3501 PMID7766005,3502 PMID10783082,3503 PMC8038283,3504 doi:10.1007/s10068-023-01295-0,3494 p122,3505,3528 J Appl Res Med Aromat Plants39:100535; #3537: 3541 pp438–440,3544 doi:10.1007/s42452-025-06646-6,3539; #3598: 3606 pp435–436,3608 doi:10.22092/ari.2020.351494.1525,3609 doi:10.3390/foods10092089,3599,3610; #3631: 3637 USP-NF,3633 PROSEA,3635 pp444–447,3640 doi:10.3390/plants12101976,3641 Heng2023,3642 Scardamaglia2003,3644 Scientific Reports2023,3645 FAO cap8; #3671: 3674 p118,3676 pp447–449,3682 review2025,3675 pp224–225; #3696: 3706 pp449–451,3703,3704,2903,3709 H4420,3705 p150,3743 Al-Said2017,3742,3741; #3799: 3800 Kew,3767 GRIN,3756 Duke,3763 review2020,3804 USFS FEIS; #3818: 3820 Kew,3821 GRIN,3824 p31,3826 pp142–143,3827 p194,3828 Bodenheimer/Theodor1929,3829 Nature1929,3830 Nature1961 190:915–916,3831 Danin. Il testo #3818 cita inoltre review Tamarix 2020 doi:10.1016/j.jep.2019.112245, non rilevata fra le nove relazioni: verificare integrazione senza duplicazioni. Accesso: metadati e relazioni 10/10, estratti mirati dei testi nativi WP 10/10, non fonti originali. Totale 74/74 relazioni/coppie distinte. Cumulativo 70/94, prossimo #3857.


**A.3-M17 — settimo lotto non candidati (29/11/2026):** checkpoint M16 riletto e inventario live 199 medicinali (34 residui iniziali). 10/10 ID #3419–#3818 in ordine crescente, tutti publish; 10 plant_id non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. Un evidence_level vuoto (#3448 Senna alexandrina), 9 insufficient; nessun campo essenziale vuoto né data revisione assente. 74 relazioni bibliografiche, 74 coppie scheda–fonte distinte, nessun gruppo duplicato segnalato. Estratti testuali live 10/10: #3419 non trasferire dati di Scolymus hispanicus; #3448 senna, testo indica well-established use EMA per preparati standardizzati e stipsi occasionale breve, distinguere linee guida AGA–ACG 2023 ed EFSA 2018, metadato vuoto da riconciliare previa ricollazione, P1 sicurezza; #3524/#3537 Solanum, glicoalcaloidi e identità dei taxa, evidenza clinica insufficiente, #3537 solo tre relazioni; #3598 Mutarda arvensis, irritazione/allergia e causalità veterinaria non accertata; #3631 benzoino, distinzione resina/tintura composta e dermatite; #3671 semi di Styrax officinalis segnalati tossici da Zohary, non equiparare benzoino e storace; #3696 Suaeda spp., non estendere proprietà di singole specie al genere; #3799/#3818 Tamarix, sinonimia controversa e distinzione melata/manna di Fraxinus. Controllo tassonomia live: #3798 e #3817 assigned_ids=[77] Tamaricaceae, termine storico count=2; #3749 assigned_ids=[80] Frankeniaceae, count=1. Sono i due record residui indicati dalla rettifica vincolante APG V del 28/11 (DOI 10.1111/jse.70096). Il testo #3799 usa ancora Tamaricaceae. Da ricontrollare APG V e POWO dei singoli taxa prima di armonizzazione editoriale/tassonomica; non rinominare globalmente il termine #77, non modificare #3749. Verifica diretta delle assegnazioni, non nuova collazione delle fonti tassonomiche. Cumulativo non candidati 70/94: 55 plant_id validi esterni ad A.3, 15 zero, 27 livelli evidenza vuoti, 7 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 175/199 controllati strutturalmente, 24 residui; prossimo #3857. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M18 — non candidati, lotto 8 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/ID fonte distinti |
|---|---|---|---|---|---|---|
| 3857 | 3856 | publish | insufficient | nessuno | 2026-11-23 | 6/6 |
| 3876 | 3875 | publish | traditional | nessuno | 2026-11-23 | 6/6 |
| 3906 | 3905 | publish | insufficient | nessuno | 2026-11-23 | 5/5 |
| 4078 | 4076 | publish | traditional | nessuno | 2026-11-23 | 8/8 |
| 4095 | 4094 | publish | preclinical | nessuno | 2026-11-23 | 7/7 |
| 4145 | 4144 | publish | vuoto | nessuno | 2026-11-23 | 7/7 |
| 4180 | 4178 | publish | preclinical | nessuno | 2026-11-23 | 13/13 |
| 4219 | 4218 | publish | preclinical | nessuno | 2026-11-23 | 8/8 |
| 4244 | 4243 | publish | preclinical | nessuno | 2026-11-23 | 6/6 |
| 4298 | 4296 | publish | preclinical | nessuno | 2026-11-23 | 5/5 |
Campi con prefisso pdb_. Relazioni lette: #3857 3863 Al-Hadid2019 JIDC13:1013–1020,3864 Sci Rep2024 14:25462,3859,3763,3756 pp451–453,3861 Baum1978 pp128–131; #3876 3880 pp456–458,3884 EMA radix2022,3885 EMA radix cum herba,3889 ESCOP2024,3887 Phytochemistry2015,3881; #3906 3911 pp459–460,3913 Frontiers2022,3914 Azémard2017,3907,3908 p228; #4078 4079,4080,4081 pp485–489,4084,4085 PMC4683516,4086 PMC5590077,4087 Molecules26:3155,4088 PMC12467945; #4095 4098,4103 pp490–491,4107 Phytochemistry38:423–425,4108 Phytochemistry66:2780–2786,4109,4110,4111 Vetpharm; #4145 4147,4148,4149 p239,4150 p203,4151,4155 p496+,4158; #4180 4184,4185 p245,4186 pp502–505,4189,4190,4193,4194 PMID25481815,4195 PMC6278460,4208 PMID36799406,4204,4205,4206 PMID25481815,4207 doi:10.3390/molecules23112840; #4219 4221,4223 p166,4224 pp505–506,4227 PMID4129701,4228 doi:10.1155/2020/6690433,4229 doi:10.3389/fphar.2025.1723207,4230 PMID41754230,4232; #4244 4246,4249 p201,4250 pp154–155,4254,4255 doi:10.3390/ph16040575,4256 doi:10.1155/adpp/8276090; #4298 4301 pp508–510,4299,4303,4306,4300 p249. Xanthium: riletti meta e contenuto degli otto record fonte; #4194/#4206 stesso articolo PMID25481815 PMC7115430; #4190/#4204 stessa URL https://www.poison.org/articles/are-cocklebur-seeds-safe-to-eat-203; #4193/#4205 stessa URL https://poisonousplants.ansci.cornell.edu/toxicagents/carglyco.html; #4195/#4207 stesso articolo PMC6278460 DOI10.3390/molecules23112840. Sono duplicazioni di entità bibliografica in ID distinti, non duplicati di coppia; tutti otto meta authors/title_full/year/source_type/publisher/doi/url/editorial_status vuoti o zero. Non scegliere il canonico per solo ID; inventariare relazioni in ingresso e confrontare contenuti. #3856 family-list post_id=3856 limit100 restituisce assigned_ids=[]; #77 count2 e #80 count1 invariati. Accesso: metadati e relazioni 10/10, estratti mirati dei testi WP 10/10, meta e contenuto dei citati otto record fonte, non fonti originali. Totale 71/71 coppie distinte, 4 equivalenze bibliografiche interne. Cumulativo 80/94, prossimo #4354.


**A.3-M18 — ottavo lotto non candidati (29/11/2026):** checkpoint M17 riletto e inventario live 199 medicinali (24 residui iniziali). 10/10 ID #3857–#4298 in ordine crescente, tutti publish; 10 plant_id non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. Un evidence_level vuoto (#4145 Ampelopsis orientalis), 2 traditional, 2 insufficient, 5 preclinical; nessun campo essenziale vuoto né data revisione assente. 71 relazioni e 71 coppie scheda–source_id distinte, nessun duplicato esatto segnalato dall'API; tuttavia #4180 presenta quattro coppie di record fonte bibliograficamente equivalenti, confermate dai testi nativi: #4194/#4206 PMID25481815, #4190/#4204 identica URL Poison Control, #4193/#4205 identica URL Cornell, #4195/#4207 PMC6278460. Tutti gli otto record hanno metadati bibliografici essenziali vuoti. Quindi 67 unità bibliografiche al netto di queste quattro ridondanze interne note, non conteggio certificato di tutte le fonti uniche. P1-D riconciliazione previa verifica degli usi globali dei record, senza eliminazione automatica; preservare fonti tossicologiche. Estratti testuali live 10/10: #3857 Tamarix tetragyna, testo usa Tamaricaceae; famiglia WP assigned_ids=[] verificato (pianta #3856), distinta dalle due assegnazioni storiche #3798/#3817 di M17; da verificare APG V e POWO prima di assegnare, non modificare #3749. #3876 tarassaco, distinguere radice, radice con erba e bozze EMA; #3906 sandracca, citotossicità non prova clinica; #4078 vetiver, oli e specie distinti; #4095 laurotino, tossicità dei frutti incerta, non consigliare ingestione; #4145 evidenza assente nel campo, testo esplicita limiti specie-specifici, non inferire tossicità da sola parentela; #4180 grave rischio tossicologico Xanthium, non trasferire quantità da altre specie; #4219 goitrina, P1 cautela endocrina, PMID4129701; #4244 frutti alimentari distinti da estratti, cautela con terapie ipoglicemizzanti; #4298 fanerogama marina, distinguere specie, zosterina, ambiente e contaminanti; cinque relazioni prevalentemente storiche/botaniche, verificare fondamento del livello preclinical. Cumulativo non candidati 80/94: 65 plant_id validi esterni ad A.3, 15 zero, 28 livelli evidenza vuoti, 7 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 185/199 controllati strutturalmente, 14 residui; prossimo #4354. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M19 — non candidati, lotto 9 (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/ID fonte distinti |
|---|---|---|---|---|---|---|
| 4354 | 4353 | publish | preclinical | nessuno | 2026-11-23 | 5/5 |
| 4382 | 4381 | publish | traditional | nessuno | 2026-11-23 | 6/6 |
| 4437 | 4436 | publish | vuoto | nessuno | 2026-11-23 | 3/3 |
| 4484 | 4478 | publish | vuoto | nessuno | 2026-11-23 | 5/5 |
| 4503 | 4502 | publish | vuoto | nessuno | 2026-11-23 | 6/6 |
| 4538 | 4537 | publish | vuoto | nessuno | 2026-11-23 | 4/4 |
| 4569 | 4568 | publish | vuoto | nessuno | 2026-11-23 | 12/6 |
| 4606 | 4605 | publish | vuoto | nessuno | 2026-11-24 | 5/5 |
| 4702 | 4700 | publish | vuoto | nessuno | 2026-11-24 | 3/3 |
| 4753 | 4752 | publish | vuoto | nessuno | 2026-11-24 | 4/4 |
Campi con prefisso pdb_. Relazioni: #4354 4357 pp2–6,4361 doi:10.3390/nu16244278,4355,4359 FAO,3424 pp140–141; #4382 4388 pp6–7,4390 JECFA INS414,4391 doi:10.2903/j.efsa.2017.4741,4383,4384 pp24–25,4387 p116; #4437 4426,4427 pp26–27,4429 p165; #4484 4479,4480 pp28–29,4481 p33,4482,4483 Frontiers2023; #4503 4506 pp8–11,4511 Plants2024 13:1673,4512 PMID32958800,4508 Oxford Plants400,4510 CFIA,4505 pp29–30; #4538 4539,4542 pp11–12,4545 Plants2024 13:237,4546 doi:10.3389/fphar.2025.1595604; #4569 4570,4574 pp13–15,4576 DOH,4577 Shemesh2021,4579 PMID28446826,4580 review2023, ciascuna due volte; #4606 4607,4612 EPPO ALLCE,4614 PMID35983491,4615 PMID36009266,4616 PMID24840922; #4702 4685 pp35–36,4690 PMID38258787,4684 p147; #4753 4735 pp43–44,4739 PMID3581826,4741 ASPCA,4740 Dafni–Böck2019.
### Duplicati relazionali #4569: rilettura di entrambe le righe per ciascuna coppia
| Fonte | ID relazioni | Locator | Claim summary prima/seconda |
|---|---|---|---|
| 4570 | 3609 / 3629 | Kew POWO473473-1 | Scientific identity for medicine and manna products / Kew taxon for ethnobotanical source |
| 4574 | 3610 / 3630 | Duke2008 pp13–15 | Documented folk uses, not proved therapies / Ethnomedicinal traditions and caveats |
| 4576 | 3611 / 3631 | Abu Dhabi DOH | UAE phytochemistry and uses / UAE phytochemistry and ethnomedicine |
| 4577 | 3612 / 3632 | Shemesh2021 | Taranjebin in historical botanical and exegetical debate / Taranjebin historical review |
| 4579 | 3613 / 3633 | Review2017 PMID28446826 | Mechanisms and safety limitations / Experimental studies and clinical limits |
| 4580 | 3614 / 3634 | Mannas Review2023 / Review2023 | Insect-plant manna products / Sweet secretion source and insect interactions |
Checked_at primo gruppo 2026-11-23 21:56:12–21:56:19, secondo 21:56:59–21:57:06. Page_start/page_end vuoti per tutte. Proposta: consolidamento previa collazione, mantenere localizzatore più preciso e tutte le affermazioni supportate; non scegliere per solo ID/anzianità, nessuna cancellazione eseguita. Accesso: metadati e relazioni 10/10, estratti mirati dei testi WP 10/10, rilettura delle 12 relazioni Alhagi, non fonti originali. Totale 53 relazioni/47 coppie distinte. Cumulativo 90/94; prossimo ultimo lotto #4800,#4857,#5599 draft,#6661.


**A.3-M19 — nono lotto non candidati, penultimo (29/11/2026):** checkpoint M18 riletto e inventario live 199 medicinali (14 residui iniziali). 10/10 ID #4354–#4753 in ordine crescente, tutti publish; 10 plant_id non nulli, titoli botanici corrispondenti nell'inventario live 243 pubblicate, tutti esterni alle 113 piante A.3. Otto evidence_level vuoti (#4437,4484,4503,4538,4569,4606,4702,4753), uno traditional (#4382), uno preclinical (#4354); nessun campo essenziale vuoto né data revisione assente. 53 relazioni, 47 coppie scheda–source_id distinte; sei gruppi duplicati esatti per coppia in #4569 Alhagi maurorum, confermati rileggendo tutte le 12 righe: 3609/3629 fonte4570, 3610/3630 fonte4574, 3611/3631 fonte4576, 3612/3632 fonte4577, 3613/3633 fonte4579, 3614/3634 fonte4580. Claim_summary differenti e ultimo locator differente: non eliminare automaticamente, consolidare senza perdita di dati dopo verifica delle fonti. Distinguere da quattro equivalenze fra ID fonte differenti in #4180 M18. Estratti testuali live 10/10: #4354/#4382 distinguere gomme commerciali, talha/hashab e additivo E414 da estratti e materiale grezzo; #4437 acanto siriano, sottospecie Acanthus hirsutus subsp. syriacus, rischio meccanico spine non prova tossicità sistemica; #4484 egilope, ricerca genetica non efficacia clinica; #4503 gittaione P1 semi tossici e contaminazione cereali, saponine e proteine inattivanti ribosomi, verificare PMID32958800 e Plants2024; #4538 malvarosa distinta da Althaea e Malva; #4569 taranjebin, distinguere melata, estratti e manna di Fraxinus, non provata terapia calcolosi; #4606 scalogno, distinguere taxon spontaneo e materiali coltivati/ibridi, non trasferire risultati; #4702 anabasi, saponine e sicurezza non stabilita; #4753 camomilla fetida, P1 allergia da contatto, studio PMID3581826 su campione selezionato, non prevalenza generale. Riferimenti testuali non rilevati come relazioni dirette: #4569 UBS Translation Commentary Baruch 1:10; #4606 Moldenke p32. Cumulativo non candidati 90/94: 75 plant_id validi esterni ad A.3, 15 zero, 36 livelli evidenza vuoti, 7 narrativi, 27 schede con campi sicurezza vuoti, 17 date revisione assenti. Nessuna nuova associazione positiva alle 113 piante; nove assenze nominali ancora non certificate. Inventario 195/199 controllati strutturalmente, quattro residui #4800,#4857,#5599 (draft),#6661. Nessuna modifica WP né nuova collazione originale; riserve precedenti mantenute. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-M20 — non candidati, lotto 10 finale (29/11/2026)
| Medicina | Pianta effettiva | Stato | Livello registrato | Campi essenziali vuoti | Data revisione | Relazioni/ID fonte distinti |
|---|---|---|---|---|---|---|
| 4800 | 4799 | publish | vuoto | nessuno | 2026-11-24 | 4/4 |
| 4857 | 4856 | publish | vuoto | nessuno | 2026-11-24 | 5/5 |
| 5599 | 3992 | draft | traditional | nessuno | 2026-11-24 | 6/6 |
| 6661 | 4000 | publish | vuoto | contraindications, interactions | 2026-11-25 | 7/7 |
Campi con prefisso pdb_. Relazioni: #4800 4781 Duke pp48–50,4786 Horticulturae2021,4788 Nature Communications2023,4789 PMID35988845; #4857 4845 Egyptian Herbal Monograph2025 pp73–76,4847 PMID36105486,4842 POWO,4812 Duke pp50–52,6896 p151 sez B.3c; #5599 4011 EMA/HMPC/261302/2022 herba,4012 POWO IPNI260630-2,4010 Duke pp480–484,4020 Dafni–Böck pp8–9,4007 Post p732,4006 Moldenke p237; testo cita EMA/HMPC/322646/2023 radix e EMA/HMPC/508015/2007 folium senza relazione diretta rilevata; #6661 775 p80,6651,6653,6655 abstract,4011 EMA/HMPC/261302/2022 §§4.1–4.8,6728 II,29,1,6730 XXII,31–38. Accesso: metadati e relazioni 4/4, estratti mirati dei testi WP 4/4, non fonti originali. Totale 22/22. Cumulativo 94/94.

### Bilancio di chiusura strutturale
| Indicatore | Candidati | Non candidati | Totale |
|---|---:|---:|---:|
| Record censiti | 105 | 94 | 199 |
| Pubblicati | 105 | 93 | 198 |
| Bozze | 0 | 1 | 1 |
| plant_id non nullo valido | 105 | 79 | 184 |
| plant_id zero | 0 | 15 | 15 |
| evidence_level vuoto | 51 | 39 | 90 |
| evidence_level narrativo | 9 | 7 | 16 |
| Almeno un campo sicurezza vuoto | 37 | 28 | 65 |
| Data revisione vuota | 2 | 17 | 19 |
Conteggi cumulativi desunti dai lotti registrati, non nuova scansione simultanea. Relazioni candidati 741/733 coppie distinte; per i non candidati M11 ha verificato relazioni mirate delle due scollegate, quindi non dichiarare totale bibliografico globale esaustivo. Nove piante A.3 senza associazione effettiva nel censimento: #6177 dicocco, #3953 frumento tenero, #2011 gelso nero, #5747 grano duro, #1961 lenticchia, #6332 melo selvatico, #6254 spelta, #3962 tulipano, #1981 loglio. I 15 plant_id zero: #911,#928,#1020,#1296,#1409,#1425,#1472,#1578,#1728,#1748,#1778,#1860,#1877,#2171,#2194. Nessuna relazione automatica. Priorità successiva proposta A.3-R01: preflight live capacità di riconciliazione e schema/vocabolario; preparare piano documentato per anomalie P1, senza scritture cieche. Riserva scientifica A.3 aperta.


**A.3-M20 — ultimo lotto e chiusura del censimento strutturale medicinale (29/11/2026):** inventario live status=any 199 ID distinti, 198 publish+1 draft; checkpoint M19 riletto. Ultimi 4/4: #4800→4799 Armoracia rusticana (publish), #4857→4856 Artemisia judaica (publish), #5599→3992 Urtica dioica (draft, mantenere bozza), #6661→4000 Urtica urens (publish). Tutte le piante sono pubblicate, corrispondenti e fuori dalle 113 A.3. Tre evidence_level vuoti (#4800,#4857,#6661), uno traditional (#5599); #6661 controindicazioni/interazioni vuote, nessuna data revisione assente. 22 relazioni/22 coppie distinte, nessun gruppo duplicato segnalato. Estratti testuali: #4800 glucosinolati, irritazione e distinzione alimento/concentrato; #4857 monografia Egyptian Drug Authority 2025 pp73–76, uso tradizionale e non efficacia universale, allergie/gravidanza; #5599 EMA herba/radix/folium da distinguere, radix/folium citate ma non rilevate come relazioni dirette, bozza non pubblicata; #6661 EMA herba e cautele presenti nel testo, allineamento metadati necessario. Riconciliazione insiemistica delle righe registrate: 105 candidati unici +90 non candidati precedenti unici +4 finali, nessuna sovrapposizione, 199/199. Non candidati 94/94: 79 plant_id validi esterni ad A.3 (78 publish, 1 draft), 15 zero (tutti publish), candidati nominali dei 15 documentati nei lotti M11–M13 e fuori A.3; 39 evidence_level vuoti, 7 narrativi, 28 schede con campi sicurezza vuoti, 17 date revisione assenti. Totali aggregati sui due gruppi (fotografia dei lotti, non nuova rilettura simultanea): 90 evidence_level vuoti (51+39), 16 narrativi (9+7), 65 schede con campi sicurezza vuoti (37+28), 184 plant_id non nulli validi (183 publish+1 draft), 15 zero. A.3: 105 record pubblicati associati a 104/113 piante; due record #812/#4986 associati alla stessa pianta #807, nessuna nuova associazione positiva nei residui. Assenza strutturale di plant_id in ingresso attestata nell'inventario censito per nove piante #6177,#3953,#2011,#5747,#1961,#6332,#6254,#3962,#1981; non equivale ad assenza di conoscenze medicinali o obbligo di creare schede, né prova che tutti i record scollegati siano riconciliati. Chiusura del solo censimento, A.3 scientificamente aperto. Proposta prossima fase: verificare vocabolario evidence_level e capacità API, priorità P1 sicurezza, piani conservativi per 15 associazioni nulle e duplicati documentati (Alhagi, Xanthium e candidati precedenti), verifica fonti originali e normalizzazione metadati per singola indicazione/taxon; mantenere riserve ATL, facsimile/iconografia e APG V. Nessuna modifica WordPress, nessuna pubblicazione della bozza, nessuna nuova collazione originale. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


## A.3-R01 — protocollo di riconciliazione verificato sul codice live (29/11/2026)
### Vocabolario controllato effettivo
| Valore ammesso | Etichetta admin | Criterio editoriale operativo (proposto, non enum aggiuntivo) |
|---|---|---|
| traditional | Uso storico/tradizionale | Uso riferibile al taxon/materiale, attestato da fonti; uso tradizionale EMA distinto dall'uso consolidato |
| laboratory | Laboratorio/in vitro | Dati chimici, biochimici o cellulari pertinenti, senza promozione automatica a efficacia terapeutica |
| preclinical | Preclinica | Modelli preclinici pertinenti all'indicazione/materiale, es. animali; non prova umana |
| clinical | Studi clinici | Prove umane pertinenti alla specifica indicazione e formulazione, anche limitate; qualità e incertezze in evidence_summary |
| established | Uso riconosciuto | Uso terapeutico specifico sostenuto da riconoscimento regolatorio o evidenza clinica consolidata; non mera storia d'uso o sicurezza alimentare |
| insufficient | Evidenza insufficiente | Fonti non sufficienti per attribuzione medicinale specifica; non equivale a prova di inefficacia o innocuità |
Regole: classificare in relazione all'uso, al taxon, all'organo, alla preparazione e alla qualità delle prove; in schede multi-indicazione esplicitare la portata del codice in pdb_evidence_summary; nessuna promozione in base al numero di fonti, punteggi Duke, citotossicità, dati di genere o solo consumo alimentare. Conservare il testo narrativo originale nel dossier e, dopo collazione, nelle sintesi appropriate; non degradare/innalzare codici automaticamente. Distinguere assenza di dati sulle interazioni da assenza dimostrata di interazioni. Non aggiornare last_science_review a seguito di mero intervento tecnico.
### Schema e limiti di scrittura
core.php 83–100: 16 campi medicina: pdb_plant_id, pdb_part, pdb_tradition, pdb_preparation_historical, pdb_historical_claim, pdb_reported_activity, pdb_reported_indication, pdb_duke_score_original, pdb_evidence_level, pdb_evidence_summary, pdb_compounds, pdb_side_effects, pdb_contraindications, pdb_interactions, pdb_last_science_review, pdb_editorial_status. Stati ammessi: bozza, da_verificare, revisionata, pubblicabile. Stato editoriale distinto dallo stato WordPress. Il validatore rifiuta chiavi sconosciute/valori non ammessi, verifica tipo pdb_plant per ID nonzero, ma non tassonomia o pubblicazione. atlas-update parziale non cambia publish/draft; expected_modified_gmt opzionale nello schema ma obbligatorio per nostro protocollo. Meta-only non forza cambio timestamp; update_post_meta non controlla il risultato individuale nel callback. Verifica pre/post obbligatoria. Non chiamare setter generico per aggirare rifiuti. Zero plant_id può essere ripristinato dal validatore (da testare su caso autorizzato solo se necessario); vecchio evidence_level vuoto/narrativo non ripristinabile via stesso setter; backup verificato e procedura amministrativa autorizzata o miglioramento specialistico prima di R05. Nessun test di scrittura in R01.
### Procedura controllata
1. Rileggere record e fonti specifiche; snapshot completo dei metadati interessati, stato, ID, timestamp, associazioni e motivazione su GitHub prima del lotto; verificare backup database attuale prima di operazioni non invertibili dal setter. 2. Rilettura immediata e confronto valori, non solo timestamp; interrompere al conflitto; evitare editing contemporaneo. 3. Modifica minima mediante atlas-update con expected_modified_gmt, senza testo/stato non richiesto; non aggiornare data scientifica per sola associazione. 4. Rilettura meta, stato e collegamento botanico (eventuale audit locale del renderer); registrare errori e successi reali, non inferirli dall'ack. 5. Riconciliazione bibliografica: interrogare atlas-relations per source_id e kind source_citations/identifications, paginare; per stessa coppia usare preview preserve e approvazione admin; per ID fonte diversi prima identificazione DOI/PMID/URL/edizione, inventario completo ingressi e scelta canonico motivata; non cancellare entità fonte con tool di merge relazionale. 6. Per ciascun piano di relazioni conservare plan_id, snapshot, decisione, journal e lettura finale. Il codice non espone rollback automatico di un piano già applicato: backup/registro conservati. 7. R08: non rinominare globalmente famiglia #77, non modificare #3749, verifica APG V e POWO prima di qualsiasi sostituzione.
### Preflight DOI (sola lettura)
| DOI | ID fonti candidati |
|---|---|
| 10.1007/s00334-025-01060-9 | 2424,4035 |
| 10.1093/molbev/msac168 | 1263,7098 |
| 10.1163/156853303770558194 | 4061,5170 |
| 10.1186/s13002-019-0338-8 | 2069,4335,4711 |
576 fonti con DOI non vuoto in stati publish/draft/pending/private, 4 gruppi, next_offset=null. Non copre fonti senza DOI; non dimostra equivalenza di edizioni/contenuti. Stato riconciliazione pending=null. Nessun piano WP creato. Riserva di audit bibliografico complessivo conservata.
### Checkpoint R02
Lotto pilota 5 candidati nominali: 911→905 Carthamus tinctorius; 928→922 Centaurea calcitrapa; 1020→1014 Cercis siliquastrum; 1296→1287 Commiphora africana; 1409→1401 Crocus damascenus. Verificare nuovamente taxa e contenuti, pubblicazione delle piante, eventuali medicinali già associati, fonti e stato prima di scrivere. Nessuna assegnazione in R01. R02–R10 aperti.


**A.3-R01 — preflight tecnico-scientifico (29/11/2026; piano R01–R10 approvato dall'utente):** checkpoint M20 riletto; atlas-health live pdb-atlante 0.2.15, MCP opt-in attivo, atlas-coverage 243 piante/363 passi/189 termini/198 medicinali pubblicati/2057 fonti; 1 bozza medicina censita in M20 separatamente. Letto sorgente PHP effettivo in sola lettura (WPVibe wp-content): core.php 83–115, abilities.php 88–118 e 192–208, admin.php 40–42/63–64, abilities-reconcile.php 45–85, abilities-qa.php 188–195; non semplice inferenza da valori già salvati. Vocabolario autorizzato: traditional, laboratory, preclinical, clinical, established, insufficient. Niente valori narrativi, niente vuoto via atlas-update, niente scorciatoie con writer generici. Definizioni operative e protocollo nel dossier audit. Convalida del tipo di pianta ma non del suo stato publish né dell'identità tassonomica: verifiche editoriali obbligatorie. Limite tecnico: expected_modified_gmt verifica data post ma scrittura solo meta (update_post_meta) non forza aggiornamento del post_modified_gmt; serve confronto dei valori, salvataggio pre/post, rilettura e assenza di editing concorrente. Ripristino di vecchi valori vuoti/narrativi non ammesso dal validatore standard: prima di normalizzazione prevedere backup e via di ripristino autorizzata, non aggirare validazione. Riconciliazioni relazionali 1–30 operazioni per proposta, una pending per volta, approvazione nel pannello admin obbligatoria; preserve conserva claim/localizzatori, merge ammesso solo stesso source_id/object_type/object_id; InnoDB, lock, transazione, confronto snapshot e readback, rollback errori e journal; nessuna fusione diretta di record fonte differenti. Stato pending=null. Duplicati DOI: 576 record con DOI non vuoto esaminati, 4 gruppi (9 record): 2424/4035,1263/7098,4061/5170,2069/4335/4711; non scansione esaustiva delle 2057 fonti pubblicate, non includere automaticamente fra duplicati confermati di contenuto; audit DOI non intercetta i record senza DOI di Xanthium. atlas-family-assign solo additivo, ewpa/assign-cpt-terms schema supporta replace ma non testato e non autorizzato per aggirare percorso specialistico. Piano R02: primo lotto 911→905, 928→922, 1020→1014, 1296→1287, 1409→1401 (candidati da verificare nuovamente; nessuna assegnazione effettuata), snapshot, identità, fonti, controllo conflitti e readback; estendere ai restanti 10 dopo esito positivo. Nessuna modifica WordPress o prova di scrittura; R01 preflight concluso, riserve e vincoli conservati; R02–R10 aperti. [Audit medicinali](APPARATI_A3_AUDIT_MEDICINALI_2026-11-28.md).


**A.3-R02-L01 — riconciliazione botanica, primo lotto (29/11/2026):** backup generale confermato dall'utente, checkpoint R01 e sei registri riletti; plugin live 0.2.15. Cinque coppie pubblicate, plant_id iniziale 0, identità verificata nei testi e metadati, POWO accetta tutti e cinque i taxa. Corrette e rilette #911→905 Carthamus tinctorius, #928→922 Centaurea calcitrapa, #1020→1014 Cercis siliquastrum, #1296→1287 Commiphora africana, #1409→1401 Crocus damascenus. Fonti: POWO pagine tassonomiche dirette (URL nei meta), PMID40918514 abstract indicizzato; PMID21527781 abstract indicizzato (C. solstitialis e Acroptilon repens, non C. calcitrapa; citazione nel testo senza relazione diretta, riserva R03); Oxford Plants400 testo consultato; PMC11597752 estratti indicizzati, non collazione integrale; Kew sinonimia damascenus e C. cancellatus s.str. distinto; Duke #136 record/localizzatori riletti, facsimile non ricollazionato in questo passaggio. Fonti #909 metadati essenziali vuoti, #1295 autori generici e DOI mancante: riserve R03/A.8. Ricerca per genere e controllo meta degli altri risultati più censimento M20, nessun altro link candidato emerso; non nuova scansione esaustiva. Precheck automatico iniziale troppo restrittivo per abbreviazione C. africana, corretto dopo rilettura; nessuna scrittura in quel tentativo. Snapshot pre-modifica completo [JSON](APPARATI_A3_R02_LOTTO01_SNAPSHOT_2026-11-29.json), commit f0168de701b4679caeb4215a3d9d62bc9911ef09, blob f392c047ec1610ebb592498c3c185ef713e12b4f, riletto identico prima di scrivere. Solo pdb_plant_id via atlas-update con expected_modified_gmt e confronto integrale prima della modifica; limite chiamate dopo tre record, stato degli ultimi due riletto (ancora zero) prima di riprendere. Tutti cinque ack e readback individuali positivi, rilettura cumulativa 5/5, status publish, testi/HTML, altri 15 meta, timestamp e nove relazioni bibliografiche identici agli snapshot. [Journal post](APPARATI_A3_R02_LOTTO01_JOURNAL_2026-11-29.json), commit 80304500ea391a7327e79b728caabb9113c2b8fd, blob d59b27354687a4661feb1653353dfc59ad94f38b, riletto identico. Nessuna nuova attestazione biblica o terapeutica, nessuna normalizzazione evidence/sicurezza, nessuna modifica date scientifiche, nessuna modifica di fonti/tavole. Tutte cinque piante fuori dalle 113 A.3: copertura 104/113 invariata e nove assenze A.3 in R07. Cumulativo derivato da M20 e modifiche verificate (non ricensimento globale): 189/199 link validi, 10 nulli; R02 5/15. Riserve scientifiche e bibliografiche precedenti conservate. Prossimo R02-L02: #1425→1420, #1472→1469, #1578→1575, #1728→1723, #1748→1745, candidati da verificare. R02 ancora aperto.


**A.3-R02-L02 — riconciliazione botanica, secondo lotto (29/11/2026):** checkpoint L01 riletto, plugin live 0.2.15. Cinque coppie publish, plant_id iniziale zero; corretti e riletti #1425→1420 Crocus hyemalis, #1472→1469 Cucumis melo, #1578→1575 Curcuma longa, #1728→1723 Elaeagnus angustifolia, #1748→1745 Eruca sativa. POWO cinque taxa accettati, sinonimie verificate sulle pagine Kew (IPNI 436560-1,292238-1,796451-1,323646-1,1110374-2): var. foxii, Cucumis chate, Curcuma domestica, Elaeagnus orientalis; Brassica eruca ed Eruca vesicaria subsp. sativa sinonimi omotipici di E. sativa, E. vesicaria s.str. accettata separatamente (1137625-2), trattamenti alternativi non eliminati. Testi botanici e medicinali coerenti, ricerca per genere e meta risultati affini più censimento M20, nessun altro link candidato emerso; non nuovo censimento esaustivo. Fonti: Duke #136 record/localizzatori riletti, facsimile non ricollazionato; Vouldoukis et al. 2004 abstract PubMed PMID15261965, DOI 10.1016/j.jep.2004.04.023, estratto melone selezionato, non efficacia alimentare; relazione #876 punta a #1473 fonte composita che non contiene lo studio, metadati vuoti, riserva R03 per collegamento bibliografico corretto. NCCIH https://www.nccih.nih.gov/health/turmeric testo diretto su danno epatico da formulazioni ad alta biodisponibilità, #1579 fonte composita cita NCCIH ma priva di metadati essenziali, riserve R03/A.8 e P1 R04; non equivalenza uso culinario/estratti. Olivagno PMID27330526 titolo e identificativo indicizzati, apertura non restituisce abstract: non ricollazionato esito clinico; PMID e Moldenke p98 nel testo senza relazioni dirette rilevate, riserva R03. Rucola: sicurezza acido erucico/olio di semi R06. Snapshot [JSON](APPARATI_A3_R02_LOTTO02_SNAPSHOT_2026-11-29.json), commit 83610b1eb4e37672bedc154579e4601dfbdd5f96, blob c9da314091b9a7bad936c2575303a2f4289a6e6c, riletto identico prima di scrivere. Solo pdb_plant_id via atlas-update, expected_modified_gmt e confronto integrale prima di ciascuna scrittura; gruppi 3+2 per limite chiamate. Cinque ack e readback individuali positivi, rilettura cumulativa 5/5, status publish, testi/HTML, altri 15 meta (compreso stato revisionata per #1728/#1748), timestamp e otto relazioni bibliografiche identici. [Journal post](APPARATI_A3_R02_LOTTO02_JOURNAL_2026-11-29.json), commit 0d615dc9bb33e7cb661cd0875193266445f5ae9b, blob b0fb380793c5fefa9f27f9980770d9e281b04f64, riletto identico. Nessuna nuova attestazione biblica/terapeutica, nessuna normalizzazione evidence/sicurezza, nessuna modifica date scientifiche, fonti o tavole. Cinque piante esterne alle 113 A.3 secondo M12–M13: copertura 104/113 invariata e nove assenze R07. Cumulativo derivato da M20 e modifiche verificate (non ricensimento globale): 194/199 link validi, cinque nulli, R02 10/15. Riserve precedenti conservate. Prossimo R02-L03: #1778→1771 Fraxinus ornus, #1860→1855 Hyacinthus orientalis, #1877→1873 Hyoscyamus aureus, #2171→2159 Paliurus spina-christi, #2194→2187 Pancratium maritimum; candidati da verificare. R02 ancora aperto.


**A.3-R02-L03 — ultimo lotto e chiusura strutturale R02 (29/11/2026):** checkpoint L02 riletto, plugin live 0.2.15. Cinque coppie publish, plant_id iniziale zero; corretti e riletti #1778→1771 Fraxinus ornus, #1860→1855 Hyacinthus orientalis, #1877→1873 Hyoscyamus aureus, #2171→2159 Paliurus spina-christi, #2194→2187 Pancratium maritimum. POWO quattro pagine dirette (IPNI 609128-1,536789-1,815891-1,66466-1) e Paliurus 717707-1 da risultato indicizzato (apertura diretta HTTP429): cinque taxa accettati. Testi botanici e medicinali coerenti, ricerca per genere e meta risultati affini più censimento M20, nessun altro link candidato emerso; non nuovo censimento esaustivo. Fonti: Oddo et al. 2002 DOI 10.1080/11263500212331358501 titolo e bibliografia indicizzati; Spadaro Raimondo 2022 DOI 10.29328/journal.afns.1001036 record UniPa e testo indicizzato; distinguere manna e mannitolo. Tennessee Poison Center pagina indicizzata su irritazione bulbi di giacinto; Dafni Yaniv PMID7990499 abstract indicizzato e PMC4101135 testo indicizzato su H. aureus, non validazione clinica; Molecules 2026 DOI 10.3390/molecules31010087 titolo e abstract indicizzati; PMID35448871 abstract indicizzato e NC State Extension pagina diretta per sintomi gastrointestinali Pancratium. Duke #136 localizzatori registrati, facsimile non ricollazionato; fonti #2164 #2190 #2191 metadati essenziali vuoti. Mancano relazioni dirette rilevate alle fonti moderne citate per #1778 #1860 #1877: riserve R03/A.8; priorità sicurezza R04/R06 per giacinto, giusquiamo, marruca, pancrazio. Snapshot [JSON](APPARATI_A3_R02_LOTTO03_SNAPSHOT_2026-11-29.json), commit 20351da65205f364096a4a557b5d7fbfcbe31fdf, blob b5262644ab69703e7b5365eb56be520922a83ee5, riletto identico prima di scrivere. Solo pdb_plant_id via atlas-update, expected_modified_gmt e confronto integrale prima di ciascuna scrittura; gruppi 3+2 per limite chiamate. Cinque ack e readback individuali positivi, rilettura cumulativa 5/5, status publish, testi/HTML, altri 15 meta, timestamp e otto relazioni bibliografiche identici. [Journal post](APPARATI_A3_R02_LOTTO03_JOURNAL_2026-11-29.json), commit 7c9a048cc1bdf7458c8c9611272038b21f7424c2, blob c51398ed5b7d6a81b21ba0b04674b7fb267fb013, riletto identico. Nessuna nuova attestazione biblica/terapeutica, nessuna normalizzazione evidence/sicurezza, nessuna modifica date scientifiche, fonti o tavole. **Chiusura R02:** rilettura live finale di tutti i 15 record dei tre lotti, 15/15 corrispondenze e status publish confermati; #5599 resta draft associato a #3992. atlas-coverage finale 243 piante,363 passi,189 termini,198 medicinali pubblicati,2057 fonti, invariati. Bilancio derivato dal censimento M20 e 15 correzioni verificate, non ricensimento integrale: 199/199 associazioni valide (198 publish+1 draft), zero anomalie originarie di plant_id. Copertura delle 113 piante A.3 104/113 invariata (candidati esterni secondo M11-M13), nove assenze R07. R02 concluso solo sul piano strutturale; tutte le riserve scientifiche precedenti conservate. Prossimo R03: inventario relazioni e fonti candidate duplicate, iniziare #4569 Alhagi maurorum (sei coppie relazionali, preservare annotazioni) e #4180 Xanthium spinosum (quattro coppie di record fonte, ingressi e metadati da verificare); nessuna fusione automatica, preview specialistico e approvazione admin se applicabile. R03–R10 aperti.


**A.3-R03-L01 — Alhagi maurorum #4569, proposta conservativa (29/11/2026):** checkpoint R02 riletto. atlas-relations live 12 righe, sei gruppi stessa fonte/scheda, paginazione esaurita: #3609+3629 fonte4570, #3610+3630 fonte4574, #3611+3631 fonte4576, #3612+3632 fonte4577, #3613+3633 fonte4579, #3614+3634 fonte4580. Tutte 12 claim_summary differenti, ultimo locator differente. Rilette sei schede fonte publish e testo/meta medicina. Fonti esterne: POWO473473-1 pagina diretta; Duke originale PDF Libreria estratti testuali pp13–15 (titolo, Notes, Activities/Indications, non facsimile integrale), distingue codici storici da prova clinica; Abu Dhabi DOH pagina diretta, usi tradizionali e fitochimica, contiene anche dati preclinici non pubblicati; Shemesh2021 DOI10.4102/hts.v77i4.6342 titolo e testo indicizzato editore, redirect DOI non accessibile; review2017 PMID28446826 abstract indicizzato, pagina PubMed diretta non espone abstract; Rameshk et al. Heliyon 2023 9:e22976 DOI10.1016/j.heliyon.2023.e22976 PMC10703725 bibliografia e abstract diretti. Non collazione integrale dei due articoli moderni. UBS Baruc1:10 citato nel testo senza relazione diretta, riserva; metadati bibliografici incompleti delle sei fonti da trattare separatamente. [Snapshot integrale](APPARATI_A3_R03_L01_ALHAGI_SNAPSHOT_2026-11-29.json), commit 633b02db204bd659ba9cd172d6ed1e47c53d8, blob b155b38385645bd55cd1dd1606c8171b743e7e94 (commit effettivo registrato dal tool: 633b02db204bd659ba9cd172d6ed1e47c53d8), riletto identico. Rilettura delle 12 righe uguale allo snapshot e pending=null prima della proposta. Creato atlas-reconcile-preview plan_id 5e1ec976-7d5b-4293-8db5-a715eab05df4, sei operazioni merge_mode=preserve, conservato ID inferiore per stabilità, patch vuota, tutti 12 claim originali presenti negli after; localizzatori originari entrambi conservati nel claim dell'ultima coppia; fingerprint e merge_fingerprint registrati. Stato riletto pending, live ancora 12 righe/sei duplicati; nessuna modifica alle relazioni o ai contenuti, nessuna eliminazione di fonti. [Preview e stato](APPARATI_A3_R03_L01_ALHAGI_PREVIEW_2026-11-29.json), commit e1454ec645b9b5f8145c02fec9953d422168028f, blob c5efa80452890137a4f01a99b8c803333637a6de, riletto identico. Approvazione obbligatoria dall'admin https://piantedellabibbia.altervista.org/wp-admin/admin.php?page=pdba-reconcile . Checkpoint: dopo approvazione leggere journal e verificare sei righe finali, tutte annotazioni e localizzatori, fonti e scheda invariate; poi R03-L02 Xanthium #4180, inventario ingressi delle quattro coppie di entità bibliografiche distinte. R03 aperto; nessuna promozione evidenza o data scientifica, riserve precedenti conservate.


**A.3-R03-L01 — chiusura Alhagi (29/11/2026):** plan 5e1ec976-7d5b-4293-8db5-a715eab05df4 journal applied, approved/completed 07:27:59 (timestamp journal); readback sei righe #3609–3614, tutte identiche agli after eccetto checked_at aggiornato, #3629–3634 assenti, possible_duplicates=[], tutti 12 claim e localizzatori conservati; scheda #4569 e tutte sei fonti identiche allo snapshot. [Journal verificato](APPARATI_A3_R03_L01_ALHAGI_JOURNAL_2026-11-29.json), commit 5a4c243693cb88d7e42039148f478f9ca30d0b0d, blob 6ea21a05d4323a027f558f5915ecc937661a636e. Rettifica ref commit snapshot L01: 633b02db204bd659ba9cd172d6ed1e17c47d5238 (blob corretto invariato b155b38385645bd55cd1dd1606c8171b743e7e94). L01 chiuso strutturalmente, riserve bibliografiche e scientifiche conservate.

**A.3-R03-L02 — Xanthium spinosum #4178/#4180, fase 1/2 pending (29/11/2026):** riletti otto post fonte, 13 relazioni medicina, 22 pianta, e ingressi strutturati completi per tutti otto source_id: 12 source_citations (2 ciascuno #4194,#4190,#4193,#4195, una ciascuno #4206,#4204,#4205,#4207), zero identifications, paginazione esaurita; non scansione link HTML/permalink. Quattro equivalenze confermate: Romero et al. Eur J Med Chem 90 (2015) 491–496, online 2014-12-01, PMID25481815 DOI10.1016/j.ejmech.2014.11.060 PMC7115430, abstract/metadati PubMed indicizzati (pagina diretta non espone abstract); Poison Control National Capital Poison Center, Lindsy Liu PharmD, stessa URL https://www.poison.org/articles/are-cocklebur-seeds-safe-to-eat-203, pagina diretta; 2026 copyright sito non data articolo; Cornell Animal Science Carboxyatractyloside, stessa URL https://poisonousplants.ansci.cornell.edu/toxicagents/carglyco.html pagina diretta, fonte veterinaria a livello di genere, copyright 2018 non data articolo; Yuan et al. Molecules 2018;23(11):2840 DOI10.3390/molecules23112840 PMID30388777 PMC6278460, abstract editore e PubMed indicizzati, PMC diretto CAPTCHA. Nessuna collazione integrale dei due articoli. Canonici #4194,#4190,#4193,#4195 per maggior copertura strutturata (pianta+medicina), non solo anzianità ID; altri post conservati. Metadati essenziali vuoti in tutti otto; claim generico delle otto relazioni iniziali di #4180 non adeguatamente specifico per ogni fonte (es. Kew e studi fitotossici non attestano tutti gli stessi rischi): revisione mirata successiva, nessuna promozione evidenza. [Snapshot](APPARATI_A3_R03_L02_XANTHIUM_SNAPSHOT_2026-11-29.json), commit d8c47a40a34a415d481d5df8008c582cddc47c4f, blob 46f10b7d66548f89e411b66bc5b7ddff871f5923, [Ingressi](APPARATI_A3_R03_L02_XANTHIUM_INCOMING_2026-11-29.json), commit 4c66c26e7f94bdf689abc6eb5524cd4a2cc816bd, blob 5f51ca77065c1a076c6d502a5cc30d4b3032b08e, riletti identici. Prima proposta pending=null e confronto relazioni pianta/medicina identico; atlas-reconcile-preview plan 17126def-eef2-4576-886f-b3f0e16cd573, quattro patch solo source_id: #4248 4206→4194, #4246 4204→4190, #4247 4205→4193, #4249 4207→4195. Tutti gli after identici tranne source_id, fingerprints registrati; readback pending e ancora 13 relazioni/zero gruppi duplicati. [Preview](APPARATI_A3_R03_L02_XANTHIUM_PREVIEW_2026-11-29.json), commit 4fd4042b35bf86e69dbf25a361b303e42cbe0305, blob bbdbeaae21a3d13ba8e02198d406e56726b52170, riletto identico. Nessuna scrittura effettiva alle relazioni, nessuna eliminazione post o fonte, nessun aggiornamento scientifico. Approvazione admin obbligatoria. Dopo approvazione leggere journal, verificare quattro source_id, 13 relazioni e quattro gruppi duplicati (stessa fonte/oggetto), ingressi e schede intatti; poi snapshot e seconda preview per consolidare in 9 relazioni preservando note/localizzatori, oppure claim specifici con replace_claim solo previa motivazione scientifica e conservazione originale. Eventuale ritiro post duplicati richiede audit link HTML/SEO e procedura dedicata, non previsto ora. R03 aperto.


**A.3-R03-L02 — Xanthium, fase 1 verificata e fase 2 pending (29/11/2026):** journal plan 17126def-eef2-4576-886f-b3f0e16cd573 applied, approvazione/completamento 07:42:03 (timestamp journal); confronto integrale con snapshot e preview: tutte 13 righe medicinali conformi, quattro source_id riallineati e relativo checked_at aggiornato, altre nove righe identiche; 4 gruppi duplicati attesi, 22 relazioni botaniche identiche, post #4178 e #4180 e tutti otto post fonte identici. [Journal fase 1](APPARATI_A3_R03_L02_XANTHIUM_PHASE1_JOURNAL_2026-11-29.json), commit 42c15204cce4df6e1028f7b7c7e0980cada31ef2, blob c7115e45e2a5530c21efced2155b0fd958c08468, riletto identico. Nuovo controllo completo ingressi source_citations: tre per ciascuno #4190,#4193,#4194,#4195 (pianta+due medicina), zero per #4204–4207; nessuna paginazione residua; non equivale a verifica link HTML/SEO. [Snapshot fase 2](APPARATI_A3_R03_L02_XANTHIUM_PHASE2_SNAPSHOT_2026-11-29.json), commit 66f2c7a933014ad0aa01f68b8c3f08a91534a144, blob b9503fc8b065672920536567551b17ed79964518, riletto identico. Pending nullo e confronto righe conforme prima del preview. Creata proposta 2103bd7b-bcf9-4bc0-863a-79f97cd5f217: merge_mode=preserve e patch vuota, coppie #3289+4246 fonte4190, #3290+4247 fonte4193, #3291+4248 fonte4194, #3292+4249 fonte4195; confermate tutte otto annotazioni e otto localizzatori nei quattro after, fingerprint e merge_fingerprint registrati. [Preview fase 2](APPARATI_A3_R03_L02_XANTHIUM_PHASE2_PREVIEW_2026-11-29.json), commit 010578bbb343f6cde3a29c724f8b7114e459c05e, blob 19b8bd248a20dca80caf400ac211bf1e125b81ca, riletto identico. Stato pending, live ancora 13 relazioni e 4 gruppi duplicati. Approvazione admin obbligatoria. Mantenute le annotazioni generiche storiche senza convalidarle scientificamente; revisione puntuale successiva, nessuna nuova verifica integrale degli articoli in questo passaggio strutturale. Dopo approvazione: verificare journal, nove relazioni medicinali e zero duplicati, ingressi canonici due ciascuno, post fonti/schede e 22 relazioni botaniche invariati; nessuna cancellazione post. Poi completamento R03 secondo riserve e roadmap. R03 aperto.
