/* Panier et fiche produit : chargé sur toutes les pages. */

// Les données viennent de donnees/boutique.js, écrit par la page de gestion (admin/).
const PRODUITS = BOUTIQUE.produits.filter((p) => p.visible);
const RAYONS = BOUTIQUE.rayons.filter((r) => PRODUITS.some((p) => p.rayon === r.id));
const LIVRAISON = BOUTIQUE.livraison;
const GRATUITE_DES = BOUTIQUE.gratuiteDes; // 0 = jamais gratuite

const $ = (id) => document.getElementById(id);
const argent = (n) => n.toLocaleString('fr-CA', { style: 'currency', currency: 'CAD' });
const trouve = (id) => PRODUITS.find((p) => p.id === id);
const esc = (t) => String(t).replace(/[&<>"']/g, (c) => `&#${c.charCodeAt(0)};`);
const image = (p) => `<img src="${esc(p.image)}" alt="" class="${p.photo ? 'photo' : ''}">`;

// Carte d'un produit (accueil et catalogue)
const carte = (p) => `<article class="carte">
  <button class="tuile ${p.photo ? 'photo' : ''}" data-voir="${p.id}" aria-label="Voir ${esc(p.nom)}">${image(p)}</button>
  <h3>${esc(p.nom)}</h3><p>${esc(p.info)}</p>
  <div><span class="prix">${argent(p.prix)}</span><button class="btn clair" data-ajout="${p.id}" aria-label="Ajouter ${esc(p.nom)} au panier">Ajouter</button></div>
</article>`;

// Fenêtres du panier et de la fiche, ajoutées à chaque page
document.body.insertAdjacentHTML(
  'beforeend',
  `<dialog id="panier" aria-labelledby="tpanier"><div class="tete"><h2 id="tpanier">Votre panier</h2><button class="fermer" data-fermer aria-label="Fermer le panier">×</button></div><div id="lignes"></div>
<div class="total" id="total"></div></dialog>
<dialog id="fiche" aria-labelledby="tfiche"><div id="fcorps"></div></dialog>`,
);

// Le panier est gardé dans le navigateur, d'une page à l'autre
let panier = {};
try {
  const s = JSON.parse(localStorage.getItem('econoplus-panier') || '{}');
  for (const k in s) if (trouve(k) && s[k] > 0) panier[k] = s[k];
} catch {}

function dessinePanier() {
  const ids = Object.keys(panier),
    n = ids.reduce((s, k) => s + panier[k], 0),
    st = ids.reduce((s, k) => s + panier[k] * trouve(k).prix, 0),
    liv = GRATUITE_DES && st >= GRATUITE_DES ? 0 : LIVRAISON;
  $('nb').textContent = n;
  $('lignes').innerHTML =
    ids
      .map((k) => {
        const p = trouve(k);
        return `<div class="ligne">${image(p)}<b>${esc(p.nom)}</b><b>${argent(p.prix * panier[k])}</b><div class="qte"><button data-moins="${k}" aria-label="Un de moins : ${esc(p.nom)}">−</button><span>${panier[k]}</span><button data-plus="${k}" aria-label="Un de plus : ${esc(p.nom)}">+</button></div><button class="oter" data-oter="${k}" aria-label="Retirer ${esc(p.nom)}">Retirer</button></div>`;
      })
      .join('') ||
    '<p style="padding:20px 0">Votre panier est vide. Ajoutez un article du catalogue pour commencer.</p>';
  $('total').hidden = !n;
  $('total').innerHTML =
    `<div><span>Sous-total</span><span>${argent(st)}</span></div><div><span>Livraison</span><span>${liv ? argent(liv) : 'Gratuite'}</span></div><div class="prix"><span>Total avant taxes</span><span>${argent(st + liv)}</span></div><button class="btn" data-commander>Passer la commande</button><p id="suite" role="status">${liv && GRATUITE_DES ? `Plus que ${argent(GRATUITE_DES - st)} pour la livraison gratuite.` : ''}</p>`;
  try {
    localStorage.setItem('econoplus-panier', JSON.stringify(panier));
  } catch {}
}

function fiche(p) {
  $('fcorps').innerHTML =
    `${image(p)}<div><button class="fermer" data-fermer aria-label="Fermer la fiche">×</button><h2 id="tfiche">${esc(p.nom)}</h2><p>${esc(p.info)}</p><ul>${p.details.map((d) => `<li>${esc(d)}</li>`).join('')}</ul><p class="prix">${argent(p.prix)}</p><button class="btn" data-ajout="${p.id}">Ajouter au panier</button></div>`;
  $('fiche').showModal();
}

document.addEventListener('click', (e) => {
  if (e.target.tagName === 'DIALOG') return e.target.close();
  const b = e.target.closest('button');
  if (!b) return;
  const d = b.dataset;
  if (d.voir) fiche(trouve(d.voir));
  else if (d.ajout) {
    panier[d.ajout] = (panier[d.ajout] || 0) + 1;
    dessinePanier();
    b.textContent = 'Ajouté';
    setTimeout(() => (b.textContent = b.closest('#fiche') ? 'Ajouter au panier' : 'Ajouter'), 1200);
  } else if (d.plus || d.moins) {
    const k = d.plus || d.moins;
    panier[k] += d.plus ? 1 : -1;
    if (panier[k] < 1) delete panier[k];
    dessinePanier();
    (
      document.querySelector(`[data-${d.plus ? 'plus' : 'moins'}="${k}"]`) ||
      document.querySelector('#panier .fermer')
    ).focus();
  } else if (d.oter) {
    delete panier[d.oter];
    dessinePanier();
    document.querySelector('#panier .fermer').focus();
  }
  // À BRANCHER : reliez ici votre service de paiement
  else if ('commander' in d)
    $('suite').textContent =
      'Modèle de démonstration : aucun paiement n’est branché. Reliez ce bouton à votre service de paiement.';
  else if ('fermer' in d) b.closest('dialog').close();
  else if (b.id === 'ouvrir') $('panier').showModal();
});

dessinePanier();

// Montants de livraison affichés dans la page Infos
for (const e of document.querySelectorAll('[data-livraison]'))
  e.textContent = `Livraison à ${argent(LIVRAISON)}${GRATUITE_DES ? `, gratuite dès ${argent(GRATUITE_DES)} d’achat avant taxes` : ''}.`;
