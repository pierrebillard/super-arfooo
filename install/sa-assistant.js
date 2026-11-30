/* Super Arfooo - assistant d'installation : petites aides des formulaires */
(function () {
    // Afficher ou masquer un mot de passe
    document.querySelectorAll('.sa-password__toggle').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = document.getElementById(b.getAttribute('aria-controls'));
            var visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            b.textContent = b.getAttribute(visible ? 'data-show' : 'data-hide');
            b.setAttribute('aria-pressed', visible ? 'false' : 'true');
        });
    });

    // Mot de passe répété : message du navigateur, dans la langue de l'assistant
    document.querySelectorAll('[data-same]').forEach(function (input) {
        var other = document.getElementById(input.getAttribute('data-same'));
        var check = function () {
            input.setCustomValidity(input.value && input.value !== other.value ? input.getAttribute('data-message') : '');
        };
        input.addEventListener('input', check);
        other.addEventListener('input', check);
    });

    // Bloc montré seulement pour un choix donné (familles de catégories quand « seulement certaines » est coché).
    // Sans JavaScript, le bloc reste visible.
    document.querySelectorAll('[data-show-when]').forEach(function (bloc) {
        var regle = bloc.getAttribute('data-show-when').split('=');
        var radios = document.querySelectorAll('input[name="' + regle[0] + '"]');
        var maj = function () {
            var choisi = document.querySelector('input[name="' + regle[0] + '"]:checked');
            bloc.hidden = !choisi || choisi.value !== regle[1];
        };
        radios.forEach(function (r) { r.addEventListener('change', maj); });
        maj();
    });

    // Bouton occupé pendant l'envoi (création des tables, des catégories)
    document.querySelectorAll('form').forEach(function (f) {
        f.addEventListener('submit', function () {
            var b = f.querySelector('button[data-working]');
            if (b) {
                b.disabled = true;
                b.classList.add('is-busy');
                b.textContent = b.getAttribute('data-working');
            }
        });
    });

    // Copier une ligne (tâche planifiée)
    document.querySelectorAll('[data-copy]').forEach(function (b) {
        b.addEventListener('click', function () {
            var text = document.getElementById(b.getAttribute('data-copy')).textContent;
            var done = function () {
                var label = b.textContent;
                b.textContent = b.getAttribute('data-done');
                setTimeout(function () { b.textContent = label; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done);
            } else {
                var r = document.createRange();
                r.selectNodeContents(document.getElementById(b.getAttribute('data-copy')));
                var s = window.getSelection();
                s.removeAllRanges();
                s.addRange(r);
                try { document.execCommand('copy'); done(); } catch (e) { /* sélection laissée pour Ctrl+C */ }
            }
        });
    });
})();
