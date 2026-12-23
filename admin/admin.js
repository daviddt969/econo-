/* Recherche dans la liste, aperçu et réduction de la photo, confirmation avant suppression. */
const $ = (id) => document.getElementById(id);
const simple = (s) =>
  s
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase();

$('cherche')?.addEventListener('input', (e) => {
  let n = 0;
  for (const li of $('liste').children) {
    li.hidden = !simple(li.dataset.nom).includes(simple(e.target.value.trim()));
    if (!li.hidden) n++;
  }
  $('rien').hidden = n > 0;
});

function nouveauRayon() {
  $('autre').hidden = $('rayon').value !== '+';
}
if ($('rayon')) {
  nouveauRayon();
  $('rayon').addEventListener('change', nouveauRayon);
}

// Une photo de téléphone est réduite avant l'envoi : c'est plus rapide et le serveur l'accepte.
let reduction = Promise.resolve();
$('photo')?.addEventListener('change', () => {
  const f = $('photo').files[0];
  if (!f) return;
  reduction = (async () => {
    const img = new Image();
    img.src = URL.createObjectURL(f);
    await img.decode();
    const r = Math.min(1, 1200 / Math.max(img.naturalWidth, img.naturalHeight));
    const c = document.createElement('canvas');
    c.width = Math.max(1, img.naturalWidth * r);
    c.height = Math.max(1, img.naturalHeight * r);
    const x = c.getContext('2d');
    x.fillStyle = '#fff';
    x.fillRect(0, 0, c.width, c.height);
    x.drawImage(img, 0, 0, c.width, c.height);
    const blob = await new Promise((ok) => c.toBlob(ok, 'image/jpeg', 0.88));
    const d = new DataTransfer();
    d.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
    $('photo').files = d.files;
    $('apercu').src = URL.createObjectURL(blob);
    $('apercu').hidden = false;
  })().catch(() => {
    $('photo').value = '';
    window.alert('Cette photo ne peut pas être lue. Essayez une photo JPG ou PNG.');
  });
});

let pret = false;
$('formulaire')?.addEventListener('submit', async (e) => {
  if (pret) return;
  e.preventDefault();
  await reduction;
  pret = true;
  e.target.submit();
});

$('supprimer')?.addEventListener('submit', (e) => {
  if (
    !window.confirm(
      `Supprimer « ${e.target.dataset.nom} » ? Pour le retirer temporairement, décochez plutôt « Afficher sur le site ».`,
    )
  )
    e.preventDefault();
});
