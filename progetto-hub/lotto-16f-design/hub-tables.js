/* PDB 1.1.2: progressive enhancement of simple editorial tables only. */
(function () {
  'use strict';
  function enhance() {
    document.querySelectorAll('.pdbhub .pdb-table-scroll').forEach(function (wrap) {
      var table = wrap.querySelector(':scope > table');
      if (!table || table.classList.contains('pdbhub-table-cards') || !table.tHead || table.tHead.rows.length !== 1 || table.tBodies.length !== 1 || table.tFoot || table.caption) return;
      if (table.querySelector('table, input, select, textarea, button, iframe, form, [contenteditable]')) return;
      var head = table.tHead.rows[0], headers = Array.from(head.cells), rows = Array.from(table.tBodies[0].rows);
      if (headers.length < 2 || headers.length > 4 || !rows.length) return;
      if (!headers.every(function (cell) { return cell.tagName === 'TH' && cell.colSpan === 1 && cell.rowSpan === 1 && cell.textContent.trim(); })) return;
      if (!rows.every(function (row) { return row.cells.length === headers.length && Array.from(row.cells).every(function (cell) { return cell.tagName === 'TD' && cell.colSpan === 1 && cell.rowSpan === 1; }); })) return;
      // Explicit native-equivalent roles retain table semantics under CSS layout changes.
      table.setAttribute('role', 'table');
      table.tHead.setAttribute('role', 'rowgroup');
      table.tBodies[0].setAttribute('role', 'rowgroup');
      head.setAttribute('role', 'row');
      headers.forEach(function (cell) { cell.setAttribute('role', 'columnheader'); cell.setAttribute('scope', 'col'); });
      rows.forEach(function (row) {
        row.setAttribute('role', 'row');
        Array.from(row.cells).forEach(function (cell, i) {
          cell.setAttribute('role', 'cell');
          var label = document.createElement('span');
          label.className = 'pdbhub-field-label';
          label.setAttribute('aria-hidden', 'true');
          label.setAttribute('lang', 'it');
          label.setAttribute('dir', 'ltr');
          label.textContent = headers[i].textContent.trim();
          cell.insertBefore(label, cell.firstChild);
        });
      });
      table.setAttribute('data-pdbhub-columns', String(headers.length));
      table.classList.add('pdbhub-table-cards');
      wrap.classList.add('pdbhub-table-enhanced');
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', enhance, {once:true});
  else enhance();
}());
