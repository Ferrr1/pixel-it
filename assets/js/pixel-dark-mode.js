document.addEventListener('DOMContentLoaded', () => {
    // 1. Selector for standard toggle (optional fixed button)
    const fixedToggleBtn = document.getElementById('pixel-dm-toggle');
    const canvas = document.getElementById('pixel-dm-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let isDarkMode = localStorage.getItem('pixel_dark_mode') === 'true';

    // Set initial state
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
    }

    // 2. Event Delegation for ANY dark mode toggle (including Widget buttons)
    // We look for class 'pixel-dm-toggle-btn' (Widget) or ID 'pixel-dm-toggle'
    document.addEventListener('click', (e) => {
        const target = e.target.closest('.pixel-dm-toggle, .pixel-dm-toggle-btn');
        if (target) {
            e.preventDefault();
            const rect = target.getBoundingClientRect();
            // Start from center of button
            const startX = rect.left + rect.width / 2;
            const startY = rect.top + rect.height / 2;

            toggleDarkMode(startX, startY);
        }
    });

    function toggleDarkMode(startX, startY) {
        isDarkMode = !isDarkMode;
        localStorage.setItem('pixel_dark_mode', isDarkMode);
        
        // Trigger Animation
        animatePixelSpread(startX, startY, isDarkMode);
    }

    function animatePixelSpread(startX, startY, toDark) {
        // Resize canvas
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const pixelSize = 40; // Size of each "pixel" square
        const cols = Math.ceil(canvas.width / pixelSize);
        const rows = Math.ceil(canvas.height / pixelSize);
        
        let maxDist = 0;
        const blocks = [];

        // Create grid of blocks
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const x = c * pixelSize;
                const y = r * pixelSize;
                const dist = Math.sqrt(Math.pow(x - startX, 2) + Math.pow(y - startY, 2));
                if (dist > maxDist) maxDist = dist;
                
                blocks.push({ x, y, dist });
            }
        }

        const fillColor = toDark ? '#1a1a2e' : '#f0f0f3'; // Matches --pixel-bg
        
        // GSAP Animation
        // We use a proxy object to animate 'radius' from 0 to maxDist
        const animState = { radius: 0 };

        gsap.killTweensOf(animState); // Kill previous if spamming

        gsap.to(animState, {
            radius: maxDist,
            duration: 1.5,
            ease: "power2.inOut", // Smooth 60fps animation
            onUpdate: () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = fillColor;

                blocks.forEach(block => {
                    if (block.dist <= animState.radius) {
                        ctx.fillRect(block.x, block.y, pixelSize + 1, pixelSize + 1);
                    }
                });
            },
            onComplete: () => {
                // Final state update
                document.body.classList.toggle('dark-mode', toDark);
                // Clear canvas after finish
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
        });
    }
});
