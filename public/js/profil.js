document.addEventListener('DOMContentLoaded', () => {
    const emailInput = document.querySelector('#profil_edit_adresseEmail');
    const formContainer = document.querySelector('#profil-form');

    if (formContainer) {
        const emailUrl = formContainer.dataset.urlEmail;

        if (emailInput) {
            emailInput.addEventListener('input', async () => {
                let message = document.getElementById('email-msg');
                if (!message) {
                    message = document.createElement('span');
                    message.id = 'email-msg';
                    message.className = 'help is-danger';
                    emailInput.parentNode.appendChild(message);
                }

                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(emailInput.value)) {
                    message.textContent = "Format d'email invalide !";
                    message.className = 'help is-warning';
                    return;
                }

                try {
                    const response = await fetch(`${emailUrl}?email=${encodeURIComponent(emailInput.value)}`);
                    const data = await response.json();
                    
                    if (data.exists) {
                        message.textContent = "Email déjà utilisé par un autre utilisateur !";
                        message.className = 'help is-danger';
                    } else {
                        message.textContent = "Email disponible";
                        message.className = 'help is-success';
                    }
                } catch (error) {
                    console.error("Erreur AJAX :", error);
                    message.textContent = "Impossible de vérifier l'email pour le moment.";
                    message.className = 'help is-danger';
                }
            });
        }
    }
});
