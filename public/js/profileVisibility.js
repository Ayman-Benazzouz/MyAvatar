async function changeProfileVisibility(event) {
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    headers.append("X-Requested-With", "XMLHttpRequest");

    const button = event.currentTarget
    const login = button.dataset.login;
    const visibilityText = document.getElementById('visibility-text');
    const icon = button.querySelector('i');

    button.classList.add('is-loading');
    button.disabled = true;

    let URL = Routing.generate('changeProfilVisibility', {'login' : login});
    const response = await fetch(URL, {
        method: 'PATCH',
        headers: headers
    })

    if (response.ok) {

        const data = await response.json();

        // Met à jour l'affichage
        if (data.hiddenProfile) {
            visibilityText.textContent = 'Profil masqué';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            button.dataset.hidden = 'true';
        } else {
            visibilityText.textContent = 'Profil visible';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            button.dataset.hidden = 'false';
        }
    } else {
        alert('Une erreur est survenue.');
    }

    toggleBtn.classList.remove('is-loading');
    toggleBtn.disabled = false;
}

const toggleBtn = document.getElementById('toggle-visibility-btn');
toggleBtn.addEventListener("click", changeProfileVisibility)