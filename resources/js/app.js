const motionRoot = () => document.querySelector('[data-motion-page]');

const loadMotion = () => {
    if (motionRoot()) {
        import('./landing').then(({ initLandingMotion }) => initLandingMotion());
    }
};

loadMotion();

document.addEventListener('livewire:navigated', loadMotion);
