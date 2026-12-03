/* Optional enhancement; the native GET form also works without JS. */
(function () {
  'use strict';
  const facets = {family_id:'pdb_plant',nonmedical_use:'pdb_plant',book:'pdb_quote',book_code:'pdb_quote',testament:'pdb_quote',testament_group:'pdb_quote',source_type:'pdb_source',historical_use:'pdb_medicine',evidence_level:'pdb_medicine',medicine_part:'pdb_medicine'};
  const modes = {plants_by_passage:'pdb_quote',plants_by_term:'pdb_term',plants_by_source:'pdb_source'};
  document.querySelectorAll('.pdb-b02-form').forEach(function(form) {
    const field = key => form.elements.namedItem('pdb_search['+key+']');
    const type = field('type'), mode = field('mode');
    if (!type || !mode) return;
    function toggle(key, enabled) {
      const el = field(key);
      if (!el) return;
      const label = el.closest('label');
      if (!label) return;
      el.disabled = !enabled;
      label.hidden = !enabled;
    }
    function sync() {
      const related = Object.prototype.hasOwnProperty.call(modes, mode.value);
      if (related) type.value = 'pdb_plant';
      type.disabled = related;
      Object.keys(facets).forEach(key => toggle(key, related ? facets[key] === 'pdb_plant' || facets[key] === modes[mode.value] : facets[key] === type.value));
      toggle('status', related);
    }
    type.addEventListener('change', sync);
    mode.addEventListener('change', sync);
    sync();
  });
}());
