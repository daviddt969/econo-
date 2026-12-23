/* Page d'accueil : rayons et produits en vedette. */

$('lrayons').innerHTML = RAYONS.map((r) => {
  const l = PRODUITS.filter((p) => p.rayon === r.id);
  return `<a href="catalogue.html?rayon=${r.id}"><span>${esc(r.nom)}<small>${l.length} article${l.length > 1 ? 's' : ''}</small></span>${image(l[0])}</a>`;
}).join('');

// Produits cochés « En vedette » dans la gestion; sinon, les 4 premiers
const vedettes = PRODUITS.filter((p) => p.vedette);
if ($('selection'))
  $('selection').innerHTML = (vedettes.length ? vedettes : PRODUITS.slice(0, 4)).map(carte).join('');
