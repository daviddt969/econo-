/* Page catalogue : recherche, tri et filtres.
   Liens directs : catalogue.html?rayon=cuisine  ou  catalogue.html?max=15 */

const simple = (s) =>
  s
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase();
const params = new URLSearchParams(location.search);
const etat = {
  rayon: RAYONS.some((r) => r.id === params.get('rayon')) ? params.get('rayon') : '',
  max: Math.max(0, Number(params.get('max')) || 0),
};

$('filtres').innerHTML = [{ id: '', nom: 'Tout' }, ...RAYONS]
  .map((r) => `<button data-rayon="${r.id}">${esc(r.nom)}</button>`)
  .join('');

function catalogue() {
  const q = simple($('recherche').value.trim()),
    t = $('tri').value;
  const l = PRODUITS.filter(
    (p) =>
      (!etat.rayon || p.rayon === etat.rayon) &&
      (!etat.max || p.prix <= etat.max) &&
      simple(p.nom + ' ' + p.info + ' ' + RAYONS.find((r) => r.id === p.rayon).nom).includes(q),
  );
  if (t)
    l.sort(
      t === 'nom'
        ? (a, b) => a.nom.localeCompare(b.nom, 'fr')
        : (a, b) => (a.prix - b.prix) * (t === 'bas' ? 1 : -1),
    );
  for (const b of $('filtres').children) b.setAttribute('aria-pressed', b.dataset.rayon === etat.rayon);
  $('compte').innerHTML =
    `${l.length} article${l.length > 1 ? 's' : ''}${etat.max ? ` à ${etat.max} $ et moins` : ''}${etat.max || etat.rayon || q ? ' <button data-effacer>Tout afficher</button>' : ''}`;
  $('grille').innerHTML =
    l.map(carte).join('') ||
    '<p class="vide">Rien ne correspond. Essayez un autre mot ou un budget plus élevé.</p>';
}

$('filtres').addEventListener('click', (e) => {
  const b = e.target.closest('button');
  if (b) {
    etat.rayon = b.dataset.rayon;
    catalogue();
  }
});
$('compte').addEventListener('click', (e) => {
  if (e.target.closest('[data-effacer]')) {
    etat.rayon = '';
    etat.max = 0;
    $('recherche').value = '';
    catalogue();
  }
});
$('recherche').addEventListener('input', catalogue);
$('tri').addEventListener('change', catalogue);
catalogue();
