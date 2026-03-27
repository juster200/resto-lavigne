// AUTO-COMMENT: Fichier public\assets\js\script.js - scripts JavaScript.
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('confirm-modal');
    const confirmText = document.getElementById('confirm-text');
    const confirmBtn = modal ? modal.querySelector('[data-modal-confirm]') : null;
    const cancelBtn = modal ? modal.querySelector('[data-modal-cancel]') : null;
    let pendingAction = null;

    function openModal(message, action) {
        if (!modal) {
            action();
            return;
        }
        confirmText.textContent = message || 'Etes-vous sur ?';
        pendingAction = action;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        if (!modal) {
            return;
        }
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        pendingAction = null;
    }

    document.querySelectorAll('[data-confirm]').forEach(function (trigger) {
        if (trigger.tagName === 'BUTTON' && trigger.type === 'submit') {
            const form = trigger.closest('form');
            if (!form) {
                return;
            }

            form.addEventListener('submit', function (event) {
                if (form.dataset.confirmed === '1') {
                    form.dataset.confirmed = '';
                    return;
                }

                event.preventDefault();
                openModal(trigger.getAttribute('data-confirm'), function () {
                    form.dataset.confirmed = '1';
                    form.requestSubmit();
                });
            });
            return;
        }

        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            const href = trigger.getAttribute('href');
            openModal(trigger.getAttribute('data-confirm'), function () {
                if (href) {
                    window.location.href = href;
                }
            });
        });
    });

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            if (pendingAction) {
                const action = pendingAction;
                closeModal();
                action();
            }
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function () {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            if (!password || !confirmPassword) {
                return;
            }

            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Les mots de passe ne correspondent pas.');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });

        const confirmPasswordInput = document.getElementById('confirm_password');
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function () {
                confirmPasswordInput.setCustomValidity('');
            });
        }
    }

    const reservationForm = document.getElementById('reservation-form');
    if (reservationForm) {
        reservationForm.addEventListener('submit', function () {
            const dateInput = document.getElementById('date');
            const heureInput = document.getElementById('heure');
            if (!dateInput || !heureInput) {
                return;
            }

            dateInput.setCustomValidity('');
            heureInput.setCustomValidity('');

            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            const todayStr = `${yyyy}-${mm}-${dd}`;

            if (dateInput.value && dateInput.value < todayStr) {
                dateInput.setCustomValidity('La date doit etre aujourd hui ou future.');
            }

            if (heureInput.value) {
                const hour = parseInt(heureInput.value.split(':')[0], 10);
                if (hour < 11 || hour >= 23) {
                    heureInput.setCustomValidity('Reservation autorisee entre 11h et 23h.');
                }
            }
        });

        ['date', 'heure'].forEach(function (id) {
            const input = document.getElementById(id);
            if (!input) {
                return;
            }
            input.addEventListener('input', function () {
                input.setCustomValidity('');
            });
        });
    }
});
