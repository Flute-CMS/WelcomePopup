document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('welcome-popup');
    if (!popup) return;

    const config = JSON.parse(popup.dataset.config || '{}');
    const mode = config.mode;

    const backdrop = popup.querySelector('.welcome-popup__backdrop');
    const card = popup.querySelector('.welcome-popup__card');
    const closeButtons = popup.querySelectorAll('.welcome-popup__close');

    // Steps mode variables
    let currentStep = 0;
    let steps = [];

    if (mode === 'steps') {
        const stepsContainer = popup.querySelector('.welcome-popup__steps');
        if (stepsContainer) {
            steps = JSON.parse(stepsContainer.dataset.steps || '[]');
        }
    }

    // Initialize popup
    function init() {
        // Show popup with animation
        setTimeout(() => {
            popup.classList.add('welcome-popup--visible');
            document.body.classList.add('no-scroll');
        }, 300);

        // Bind events
        backdrop.addEventListener('click', closePopup);
        closeButtons.forEach(btn => btn.addEventListener('click', closePopup));

        if (mode === 'steps') {
            initStepsMode();
        } else {
            initInfoMode();
        }

        // ESC key to close
        document.addEventListener('keydown', handleKeyDown);
    }

    function handleKeyDown(e) {
        if (e.key === 'Escape') {
            closePopup();
        }
    }

    function closePopup() {
        popup.classList.remove('welcome-popup--visible');
        document.body.classList.remove('no-scroll');

        // Mark as seen via API
        if (config.popupId) {
            fetch('/api/welcome-popup/seen', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ popup_id: config.popupId })
            }).catch(() => {});
        }

        // Remove popup after animation
        setTimeout(() => {
            popup.remove();
        }, 300);

        document.removeEventListener('keydown', handleKeyDown);
    }

    // Steps mode
    function initStepsMode() {
        if (steps.length === 0) {
            closePopup();
            return;
        }

        const nextBtn = popup.querySelector('.welcome-popup__btn--action');
        const dots = popup.querySelectorAll('.welcome-popup__dot');

        if (nextBtn) {
            nextBtn.addEventListener('click', handleNext);
        }

        // Allow clicking on dots to navigate
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => goToStep(index));
        });

        // Show first step
        showStep(0);
    }

    function showStep(index) {
        if (index < 0 || index >= steps.length) return;

        currentStep = index;
        const step = steps[index];

        // Update content
        const title = popup.querySelector('.welcome-popup__title');
        const description = popup.querySelector('.welcome-popup__description');
        const iconWrapper = popup.querySelector('.welcome-popup__icon-wrapper');
        const glowTop = popup.querySelector('.welcome-popup__glow--top');
        const glowBottom = popup.querySelector('.welcome-popup__glow--bottom');
        const nextBtn = popup.querySelector('.welcome-popup__btn--action');
        const btnText = nextBtn ? nextBtn.querySelector('.welcome-popup__btn-text') : null;

        // Animate out
        const content = popup.querySelector('.welcome-popup__content');
        content.classList.add('welcome-popup__content--animating');

        setTimeout(() => {
            title.textContent = step.title;
            description.textContent = step.description;

            // Update icon color via CSS variable on wrapper
            if (iconWrapper) {
                const iconSvg = iconWrapper.querySelector('svg');
                if (iconSvg) {
                    iconSvg.style.color = step.color;
                }
            }

            // Update glow colors
            const glowColor = step.color || '#6366f1';
            const glowAlpha = '30';
            glowTop.style.background = `linear-gradient(135deg, ${glowColor}${glowAlpha}, transparent)`;
            glowBottom.style.background = `linear-gradient(315deg, ${glowColor}${glowAlpha}, transparent)`;

            // Update button text
            if (btnText) {
                if (currentStep === steps.length - 1) {
                    btnText.textContent = config.button_finish || 'Get Started';
                } else {
                    btnText.textContent = config.button_next || 'Continue';
                }
            }

            // Update dots
            updateDots();

            // Animate in
            content.classList.remove('welcome-popup__content--animating');
        }, 150);
    }

    function updateDots() {
        const dots = popup.querySelectorAll('.welcome-popup__dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('welcome-popup__dot--active', index === currentStep);
        });
    }

    function handleNext() {
        if (currentStep < steps.length - 1) {
            goToStep(currentStep + 1);
        } else {
            closePopup();
        }
    }

    function goToStep(index) {
        showStep(index);
    }

    // Info mode
    function initInfoMode() {
        const actionBtn = popup.querySelector('.welcome-popup__btn--action');
        if (actionBtn) {
            actionBtn.addEventListener('click', closePopup);
        }
    }

    // Start
    init();
});
