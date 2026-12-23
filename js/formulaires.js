/* Infolettre et formulaire de contact.
   À BRANCHER : remplacez les messages par un envoi vers votre serveur, ex. fetch('envoi.php', ...) */

function brancher(formulaire, zone, message) {
  if (!$(formulaire)) return;
  $(formulaire).addEventListener('submit', (e) => {
    e.preventDefault();
    $(zone).textContent = message;
  });
}
brancher('infolettre', 'merci', 'Démonstration : l’inscription n’est pas encore branchée.');
brancher(
  'formcontact',
  'recu',
  'Démonstration : le message n’a pas été envoyé, le formulaire n’est pas encore branché.',
);

$('an').textContent = new Date().getFullYear();
