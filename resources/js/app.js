const initPasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const targetId = toggle.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const label = toggle.querySelector('[data-password-toggle-label]') ?? toggle;
        const showLabel = toggle.getAttribute('data-show-label') ?? 'Show';
        const hideLabel = toggle.getAttribute('data-hide-label') ?? 'Hide';

        toggle.addEventListener('click', () => {
            const isRevealed = input.type === 'text';

            input.type = isRevealed ? 'password' : 'text';
            toggle.setAttribute('aria-pressed', String(!isRevealed));
            toggle.setAttribute('aria-label', `${isRevealed ? showLabel : hideLabel} password`);
            label.textContent = isRevealed ? showLabel : hideLabel;
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPasswordToggles);
} else {
    initPasswordToggles();
}
