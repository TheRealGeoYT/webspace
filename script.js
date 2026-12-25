function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('open');
    document.body.style.overflow = '';
}

function closeModalOnOverlay(event, id) {
    if (event.target === document.getElementById(id)) {
        closeModal(id);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Modal-Triggers (statt Inline-onclick)
    document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            openModal(trigger.dataset.openModal);
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeModal(btn.dataset.closeModal);
        });
    });

    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        overlay.addEventListener('click', (event) => {
            closeModalOnOverlay(event, overlay.id);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach((modal) => {
                closeModal(modal.id);
            });
        }
    });

    // Cookie-Banner
    const box = document.getElementById('cookieBox');
    const btnAll = document.getElementById('cookieAll');
    const btnNecessary = document.getElementById('cookieNecessary');

    if (box && !localStorage.getItem('cookieBoxChoice')) {
        setTimeout(() => box.classList.add('show'), 800);
    }

    const saveChoice = (choice) => {
        if (box) box.classList.remove('show');
        localStorage.setItem('cookieBoxChoice', choice);

        fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ cookie_choice: choice }).toString()
        }).catch(() => {});
    };

    if (btnAll) btnAll.addEventListener('click', () => saveChoice('all'));
    if (btnNecessary) btnNecessary.addEventListener('click', () => saveChoice('necessary'));
});