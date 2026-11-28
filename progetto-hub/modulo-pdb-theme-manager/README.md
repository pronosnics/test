PDB Theme Manager 0.1.0

Installazione separata: non sostituisce PDB Atlante, PDB Hub o PDB Hub Media.
Solo il tema padre attivo piante-della-bibbia-theme è autorizzato.
MCP: pdbtheme/inventory, read, start, stage, status, abort.
Inventario SHA-256 completo; lettura e staging limitati a otto file editoriali.
Stage: Base64 di un file UTF-8 (massimo 64 KiB), SHA-256 nuovo e SHA-256 atteso oppure absent. Un solo staging, durata 24 ore, opzione DB non autoload, lock MySQL. Ripetizione identica ammessa. Nessun aggiornamento dello staging già approvato: la revisione è vincolata al nonce.

Procedura:
1. Installare e attivare il plugin. Discovery e inventory in sola lettura.
2. Confrontare inventario e sorgenti con GitHub; verificare tutti gli otto file, lint PHP e compatibilità.
3. Avviare staging con hash dell'inventario; inviare i file, controllare status.
4. Accedere come lo stesso amministratore usato dal MCP a Strumenti > PDB Theme Manager. Leggere i sorgenti completi, verificare e autorizzare la creazione della copia inattiva.
5. Il clone ha slug distinto pdb-editorial-review-...; il tema originale e la bozza WPVibe restano intatti. Il clone non viene attivato. Usare l'anteprima WordPress standard in Aspetto > Temi. La funzione di anteprima non è una nuova ability MCP.
6. Verificare anche menu, logo, theme_mods, impostazioni specifiche del tema, preview delle bozze e hook dell'Atlante. Non attivare prima del backup e dell'approvazione separata. Il ritorno al tema originale si effettua da Aspetto > Temi; ripristino non ancora provato. Nessuna copia automatica delle impostazioni del tema o del database.

Limiti: file system Altervista, lock MySQL, capability e adapter da verificare live. Nessun terminale, eval, scrittura sul tema attivo, installazione arbitraria o attivazione via MCP. Il codice non viene eseguito nello staging; la normale anteprima WordPress esegue il codice del clone approvato. La 0.1.0 è intenzionalmente limitata al tema originale e non gestisce successive versioni attive. Il clone inattivo è una copia dei file, non un backup integrale. Se una copia fallisce, il plugin rimuove il suo style.css per non renderla selezionabile, senza cancellazione ricorsiva; verificare i file residui manualmente. Non disattivare WPVibe fino alla verifica del nuovo flusso. Il plugin non azzera limiti del provider MCP o dell'hosting.

Test locali con stub WordPress/PHP 8.4: 36/36. Non costituiscono collaudo di WordPress reale o PHP 8.0. Nessun file del tema sul sito è stato modificato.
