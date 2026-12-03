# Rollback PDB Diagnostics 0.1.1
Trigger: errori fatali, incompatibilità, mancata registrazione, accesso non autorizzato, cambiamenti inattesi, blocco o sovraccarico del sito. Interrompere immediatamente le chiamate diagnostiche.
1. Disattivare esclusivamente PDB Diagnostics dalla pagina Plugin; non disattivare pdb-atlante o altri plugin.
2. Se il pannello non è accessibile, con accesso amministrativo autorizzato rinominare esclusivamente wp-content/plugins/pdb-diagnostics in una directory di quarantena. Non toccare altri file.
3. Verificare homepage, login amministrativo, plugin core 0.2.15, tema, schema, inventari e relazioni rispetto al baseline. Verificare che le sette abilità pdbdiag/ non siano più registrate.
4. Rimuovere esclusivamente la directory del modulo dopo verifica e autorizzazione. Non esiste hook di disinstallazione né migrazione DB esplicita del modulo; eventuali effetti indiretti devono essere documentati separatamente. Non ripristinare globalmente backup o cancellare cache/dati senza evidenza e approvazione specifica.
5. Salvare log, fingerprint ed esito del rollback nel journal GitHub. Nessun nuovo tentativo di installazione senza approvazione.
