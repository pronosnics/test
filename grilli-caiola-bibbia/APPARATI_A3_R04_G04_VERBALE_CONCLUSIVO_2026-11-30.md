# R04-G04 — Registro consolidato e journal conclusivo, 30 novembre 2026

**Consolidamento operativo concluso con riserve. Rettifica relazionale ancora subordinata ad approvazione amministrativa e readback.** Nessun nuovo sottolotto. G01/G02/G03 conclusi operativamente; G05 resta da approvare; R05/R06 non avviati.

## Registro unitario per rinvio, senza duplicare le matrici
Le 26 macro-riserve, 35 gruppi C, 29 gruppi D, 54 flag iniziali A e 207 link distinti con flag E07 sono insiemi sovrapposti, non additivi. E07 sostituisce la copertura parziale dello screening, non elimina i flag iniziali. Tutti gli identificativi e limiti delle matrici originarie restano validi salvo risoluzione esplicita. Non si certifica una deduplicazione semantica esaustiva o una nuova collazione. Le categorie sotto sono operative, non nuovi livelli evidence.

| Riserva | Disposizione conclusiva G04 |
|---|---|
| G04-001 | Errore #2602: piano amministrativo pending, non chiuso. #3390/#3409 già corretti. |
| G04-002–007 | Incertezze scientifiche e metodologiche mantenute, cautele già documentate; #485/#490 già rettificate. Non risolvere contraddizioni degli autori per congettura. |
| G04-008–012 | Acquisizioni bibliografiche future: Abudoleh, Baytop–Sütlüpınar, Babiker, Bate-Smith, Evenari–Gutterman. |
| G04-013–015 | Manutenzione bibliografica: equivalenze/alias DOI e localizzatori; non fondere o cancellare senza autorizzazione. |
| G04-016 | Verifica futura del consolidato normativo ufficiale, non attestato vigente; mantenere ambito delle versioni consultate. |
| G04-017–019 | Manutenzione tecnica/editoriale #3447, #3523, #135; preservare provenienza e dati. |
| G04-020 | Limiti storici di checkpoint e hash, non riaprire senza nuove evidenze. |
| G04-021 | Screening G02 completato E07, 196/196 e 463/463 a livelli distinti; 207 flag non chiusi. |
| G04-022–024 | HTTP/SEO/asset, voucher/supplementi/dati grezzi, multilocalizzatori: manutenzione e acquisizioni mirate, non attestazioni universali. |
| G04-025 | R05/R06/R07 e bozze conservati nel perimetro originario. |
| G04-026 | Dipendenza operativa G02/G03 superata; limiti di copertura storica e riserve scientifiche conservati. |

Riferimenti autoritativi: [registro preliminare](APPARATI_A3_R04_G04_REGISTRO_PRELIMINARE_2026-11-30.md) (70968f9dfe49a7a140d8a3cc7dd115d5b5606d50), [A](APPARATI_A3_R04_G04_A_RISERVE_LINK_E01_E03_2026-11-30.json), [B](APPARATI_A3_R04_G04_B_VERIFICA_2602_2026-11-30.md), [C5](APPARATI_A3_R04_G04_C5_MATRICE_PUNTUALE_L10_L13_2026-11-30.md), [D6](APPARATI_A3_R04_G04_D6_MATRICE_PUNTUALE_L01_L09_2026-11-30.md), [E1](APPARATI_A3_R04_G04_E1_CONCORDANZA_REGISTRI_2026-11-30.json), [E2](APPARATI_A3_R04_G04_E2_RICONCILIAZIONE_STORICA_2026-11-30.md), [E07](APPARATI_A3_R04_G02_E07_MANIFEST_SCREENING_2026-11-30.json), [G02](APPARATI_A3_R04_G02_VERBALE_CONCLUSIVO_2026-11-30.md), [G03](APPARATI_A3_R04_G03_VERBALE_CONCLUSIVO_2026-11-30.md). Le matrici dei capitoli 6–10, apparati e roadmap volume citate da E1/E2 restano valide, incluse riserve storiche non censite esaustivamente. Nessuna riserva cancellata. #170 e #485/#490 già applicate non sono nuove rettifiche.

## Journal delle rettifiche approvate
Snapshot pre-intervento: [JSON](APPARATI_A3_R04_G04_RETTIFICHE_SNAPSHOT_2026-11-30.json), commit 47b6c52c250db436c607cf99f50e851e876f7509, blob a20584eca4e6ad46ec157372532167ea9ed5c388. Cinque record e quattro relazioni. Tutti i record erano publish. Aggiornamenti limitati all'HTML, con expected_modified_gmt e rilettura immediata: 5/5 HTML esatto rispetto alla modifica prevista, 5/5 meta, titolo, excerpt invariati, 5/5 publish.

| ID | Intervento | modified_gmt dopo readback |
|---|---|---|
| 9295 | HR attribuito ad abstract, discordanza HR/OR dichiarata | 2026-11-30 15:28:27 |
| 4800 | Identica precisazione nella monografia rafano | 2026-11-30 15:28:30 |
| 9442 | 68 randomizzati, 58 analizzati tab.3, copia testuale; motivi perdite e facsimile non verificati | 2026-11-30 15:28:33 |
| 3152 | Precisazione Sofrata nella botanica | 2026-11-30 15:28:36 |
| 3153 | Precisazione Sofrata nella medicinale | 2026-11-30 15:28:40 |

Riserve metodologiche Albrecht e Sofrata rimangono aperte; mitigazione testuale non equivale a risoluzione del dato originale. Nessuna nuova fonte, nessun link creato o cancellato, nessuna fusione.

## Piano relazionale
ID 6fc5a2e0-b1eb-41a2-bf6a-5bb586a9b509; anteprima accettata, status pending alla rilettura. Approvazione solo tramite https://piantedellabibbia.altervista.org/wp-admin/admin.php?page=pdba-reconcile . Identità e associazioni invariati nella preview; nessun merge. Operazioni registrate integralmente:

```json
[
  {
    "kind": "source_citations",
    "before": {
      "id": "2602",
      "source_id": "3390",
      "object_type": "pdb_medicine",
      "object_id": "3409",
      "page_start": "",
      "page_end": "",
      "locator": "Sergio et al2023 DOI10.3390/plants12081622",
      "claim_summary": "Nitrate 17.5 percent reduced by boiling in study and 2200mg/kg cooked fresh weight; do not generalize universal safety.",
      "checked_at": "2026-11-22 20:05:29"
    },
    "after": {
      "id": "2602",
      "source_id": "3390",
      "object_type": "pdb_medicine",
      "object_id": "3409",
      "page_start": "",
      "page_end": "",
      "locator": "Sergio et al. 2023, §§ 2.1–2.2, tabella 1; DOI 10.3390/plants12081622.",
      "claim_summary": "Nelle coste fogliari coltivate e fertilizzate di Scolymus hispanicus, il 17,5% riguarda la riduzione di sostanza secca dopo bollitura, non dei nitrati. Su massa fresca gli autori riportano oltre 3900 mg/kg nel crudo, riduzione superiore alla metà dopo bollitura e una media inferiore a 2200 mg/kg nel prodotto cotto. La media non è un massimo e non garantisce sicurezza universale.",
      "checked_at": "2026-11-22 20:05:29"
    },
    "merge": null,
    "merge_mode": "preserve",
    "fingerprint": "00cf48a3403a025f9d825929b9187e869cf00e1c64439fc902c823a0cd978f9e",
    "merge_fingerprint": null,
    "passage_term_snapshot": null
  },
  {
    "kind": "source_citations",
    "before": {
      "id": "6725",
      "source_id": "9295",
      "object_type": "pdb_medicine",
      "object_id": "4800",
      "page_start": "",
      "page_end": "",
      "locator": "Albrecht et al. 2026, Methods, Results, Safety and tolerability, Funding",
      "claim_summary": "RCT combinato 217 donne FAS, HR 0,64 (IC95% 0,42–0,97), follow-up non significativo; eventi avversi e limiti metodologici, sponsor dichiarato.",
      "checked_at": "2026-11-30 08:08:24"
    },
    "after": {
      "id": "6725",
      "source_id": "9295",
      "object_type": "pdb_medicine",
      "object_id": "4800",
      "page_start": "",
      "page_end": "",
      "locator": "Albrecht et al. 2026, Methods, Results, Safety and tolerability, Funding",
      "claim_summary": "RCT combinato, 217 donne FAS; HR 0,64 (IC95% 0,42–0,97) secondo l'abstract, discordanza HR/OR nel corpo dell'articolo da chiarire; follow-up non significativo, eventi avversi e limiti metodologici, sponsor dichiarato.",
      "checked_at": "2026-11-30 08:08:24"
    },
    "merge": null,
    "merge_mode": "preserve",
    "fingerprint": "b6ca6798dff2dc5df0e9a9c42fb995c67aae14b91856c3eb43fdd34b8ec739a3",
    "merge_fingerprint": null,
    "passage_term_snapshot": null
  },
  {
    "kind": "source_citations",
    "before": {
      "id": "6828",
      "source_id": "9442",
      "object_type": "pdb_plant",
      "object_id": "3152",
      "page_start": "",
      "page_end": "",
      "locator": "Abstract originale, pp.1130–1134",
      "claim_summary": "68 pazienti, confronto miswak attivo/inattivato, effetto chimico clinico limitato.",
      "checked_at": "2026-11-30 11:32:45"
    },
    "after": {
      "id": "6828",
      "source_id": "9442",
      "object_type": "pdb_plant",
      "object_id": "3152",
      "page_start": "",
      "page_end": "",
      "locator": "Abstract originale; copia testuale PDF pp. 1130–1134, tabella 3 (verifica visiva non riuscita).",
      "claim_summary": "68 randomizzati; 58 analizzati nella tabella 3 (30 attivi, 28 controlli), secondo copia testuale PDF; ragioni delle perdite non verificate. Confronto miswak attivo/inattivato, contributo chimico limitato nelle condizioni studiate; non prova di equivalenza.",
      "checked_at": "2026-11-30 11:32:45"
    },
    "merge": null,
    "merge_mode": "preserve",
    "fingerprint": "a3793e0181181ea49327b125d729beff8134d2733585a218e7afd2098af00b47",
    "merge_fingerprint": null,
    "passage_term_snapshot": null
  },
  {
    "kind": "source_citations",
    "before": {
      "id": "6832",
      "source_id": "9442",
      "object_type": "pdb_medicine",
      "object_id": "3153",
      "page_start": "",
      "page_end": "",
      "locator": "Abstract originale, pp.1130–1134",
      "claim_summary": "68 pazienti, confronto miswak attivo/inattivato, effetto chimico clinico limitato.",
      "checked_at": "2026-11-30 11:32:55"
    },
    "after": {
      "id": "6832",
      "source_id": "9442",
      "object_type": "pdb_medicine",
      "object_id": "3153",
      "page_start": "",
      "page_end": "",
      "locator": "Abstract originale; copia testuale PDF pp. 1130–1134, tabella 3 (verifica visiva non riuscita).",
      "claim_summary": "68 randomizzati; 58 analizzati nella tabella 3 (30 attivi, 28 controlli), secondo copia testuale PDF; ragioni delle perdite non verificate. Confronto miswak attivo/inattivato, contributo chimico limitato nelle condizioni studiate; non prova di equivalenza.",
      "checked_at": "2026-11-30 11:32:55"
    },
    "merge": null,
    "merge_mode": "preserve",
    "fingerprint": "67fa50e3fe5a5ef0edf1cd13a9b06ef41c1c79bb90534fe58e4803267ef52582",
    "merge_fingerprint": null,
    "passage_term_snapshot": null
  }
]
```

Dopo approvazione: verificare esclusivamente le quattro relazioni per ID, stato del piano e confronto snapshot; non ripetere audit generale. Se il piano non viene applicato, mantenere #2602 come errore accertato e le altre tre relazioni come precisazioni pendenti. G04 è concluso quanto al consolidamento; la chiusura del singolo errore non è attestata. G05 può essere redatto con riserve esplicite ma non dichiarare l'errore risolto prima del readback. R05/R06 solo dopo approvazione finale G05.
