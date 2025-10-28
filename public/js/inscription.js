document.addEventListener('DOMContentLoaded', () => {
    const loginInput = document.querySelector('#utilisateur_login');
    const emailInput = document.querySelector('#utilisateur_adresseEmail');
    const formContainer = document.querySelector('#inscription-form');

    const loginUrl = formContainer.dataset.urlLogin;
    const emailUrl = formContainer.dataset.urlEmail;

    if (loginInput) {
        loginInput.addEventListener('input', async () => {
            const loginValue = loginInput.value;
            let message = document.getElementById('login-msg');

            if (!message) {
                message = document.createElement('span');
                message.id = 'login-msg';
                message.className = 'help is-size-6';
                loginInput.parentNode.appendChild(message);
            }

            const regex = /^[a-zA-Z0-9_-]+$/;

            if (loginValue.length > 0) {
                if (loginValue.length < 4) {
                    message.textContent = "Le login doit faire au moins 4 caractères";
                    message.style.color = "red";
                } else if (loginValue.length > 20) {
                    message.textContent = "Le login ne doit pas dépasser 20 caractères";
                    message.style.color = "red";
                } else if (!regex.test(loginValue)) {
                    message.textContent = "Caractères autorisés : lettres, chiffres, - et _";
                    message.style.color = "red";
                } else {
                    const response = await fetch(`${loginUrl}?login=${encodeURIComponent(loginValue)}`);
                    const data = await response.json();
                    message.textContent = data.exists ? "Login déjà pris !" : "Login disponible";
                    message.style.color = data.exists ? "red" : "green";
                }
            } else {
                message.textContent = "";
            }
        });
    }

    if (emailInput) {
        emailInput.addEventListener('input', async () => {
            let message = document.getElementById('email-msg');
            if (!message) {
                message = document.createElement('span');
                message.id = 'email-msg';
                emailInput.parentNode.appendChild(message);
            }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput.value)) {
                message.textContent = "Format d'email invalide !";
                message.style.color = "orange";
                return;
            }

            try {
                const response = await fetch(`${emailUrl}?email=${encodeURIComponent(emailInput.value)}`);
                const data = await response.json();
                message.textContent = data.exists ? "Email déjà utilisé !" : "Email disponible";
                message.style.color = data.exists ? "red" : "green";
            } catch (error) {
                console.error("Erreur AJAX :", error);
                message.textContent = "Impossible de vérifier l'email pour le moment.";
                message.style.color = "red";
            }
        });
    }
});
