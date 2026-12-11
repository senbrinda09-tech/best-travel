   function ouvrirMenu() {
  var menu = document.getElementById("menu");
  if (menu.style.display == "block") {
    menu.style.display = "none";
  } else {
    menu.style.display = "block";
  }
}
        window.onload = function() {
            document.querySelector('form').reset();
        }
        // Récupère les éléments du formulaire
        const departInput = document.querySelector('#depart');
        const destinationInput = document.querySelector('#destination');
        const dateInput = document.querySelector('#date');
        const passagersSelect = document.querySelector('#passagers');
        const searchBtn = document.querySelector('.search-box button');

        // Charge les données sauvegardées au chargement de la page
        window.addEventListener('DOMContentLoaded', function() {
            const savedData = JSON.parse(localStorage.getItem('busSearchData'));
            if (savedData) {
                departInput.value = savedData.depart || '';
                destinationInput.value = savedData.destination || '';
                dateInput.value = savedData.date || '';
                passagersSelect.value = savedData.passagers || '1';
            }
        });

        // Valide et sauvegarde les données avant la recherche
        searchBtn.addEventListener('click', function(e) {
            e.preventDefault();

            const depart = departInput.value.trim();
            const destination = destinationInput.value.trim();
            const date = dateInput.value;
            const passagers = passagersSelect.value;

            // Validation
            if (!depart) {
                alert('⚠️ Veuillez entrer une ville de départ');
                departInput.focus();
                return;
            }
            if (!destination) {
                alert('⚠️ Veuillez entrer une ville de destination');
                destinationInput.focus();
                return;
            }
            if (!date) {
                alert('⚠️ Veuillez sélectionner une date');
                dateInput.focus();
                return;
            }
            if (depart.toLowerCase() === destination.toLowerCase()) {
                alert('⚠️ Les villes de départ et de destination doivent être différentes');
                return;
            }

            // Sauvegarde les données
            const searchData = {
                depart: depart,
                destination: destination,
                date: date,
                passagers: passagers
            };
            localStorage.setItem('busSearchData', JSON.stringify(searchData));

            // Soumet le formulaire
            document.querySelector('form').submit();
        });

        // Permet la recherche avec la touche Entrée
        dateInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBtn.click();
            }
        });