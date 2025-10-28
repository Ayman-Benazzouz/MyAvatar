document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('delete-account-modal');
    const openBtn = document.getElementById('delete-account-btn');
    const closeBtns = modal.querySelectorAll('.delete, .button:not(.is-danger)');

    openBtn.addEventListener('click', () => {
        modal.classList.add('is-active');
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.remove('is-active');
        });
    });

    modal.querySelector('.modal-background').addEventListener('click', () => {
        modal.classList.remove('is-active');
    });
});
