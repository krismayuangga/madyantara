/**
 * MADYANTARA - Main JavaScript
 * Komunitas Budaya Majapahit
 */

// ========================================
// Configuration
// ========================================
const CONFIG = {
    particleCount: 50
};

// ========================================
// DOM Elements
// ========================================
const DOM = {
    loader: document.getElementById('loader'),
    title: document.getElementById('title'),
    controls: {
        sound: document.getElementById('soundToggle')
    },
    audio: document.getElementById('bgm')
};

// ========================================
// State Management
// ========================================
const state = {
    isSoundOn: false
};

// ========================================
// Particle Effects (Fireflies)
// ========================================
const particles = {
    container: null,
    
    init() {
        this.container = document.createElement('div');
        this.container.className = 'particles-container';
        this.container.style.cssText = 'position:fixed;inset:0;pointer-events:none;z-index:1;overflow:hidden;';
        document.body.appendChild(this.container);
        
        for (let i = 0; i < CONFIG.particleCount; i++) {
            this.create(i);
        }
    },
    
    create(index) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        
        // Random positioning and timing
        particle.style.left = `${Math.random() * 100}vw`;
        particle.style.animationDelay = `${Math.random() * 8}s`;
        particle.style.animationDuration = `${6 + Math.random() * 4}s`;
        
        // Random size variation
        const size = 2 + Math.random() * 4;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        
        this.container.appendChild(particle);
    }
};

// ========================================
// Audio Controller
// ========================================
const audio = {
    init() {
        if (!DOM.audio || !DOM.controls.sound) return;
        
        // Set audio properties
        DOM.audio.volume = 0.4;
        DOM.audio.loop = true;
        
        // Update button state
        this.updateButton();
    },
    
    toggle() {
        if (!DOM.audio) return;
        
        if (DOM.audio.paused) {
            // Try to play
            const playPromise = DOM.audio.play();
            
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    state.isSoundOn = true;
                    this.updateButton();
                    console.log('🎵 Audio playing');
                }).catch((error) => {
                    console.log('Audio play failed:', error);
                    state.isSoundOn = false;
                    this.updateButton();
                });
            }
        } else {
            DOM.audio.pause();
            state.isSoundOn = false;
            this.updateButton();
            console.log('🔇 Audio paused');
        }
    },
    
    updateButton() {
        if (!DOM.controls.sound) return;
        
        const textEl = DOM.controls.sound.querySelector('.sound-text');
        
        if (state.isSoundOn) {
            DOM.controls.sound.classList.add('playing');
            if (textEl) textEl.textContent = 'Musik Sedang Diputar';
        } else {
            DOM.controls.sound.classList.remove('playing');
            if (textEl) textEl.textContent = 'Putar Musik Gamelan';
        }
    }
};

// ========================================
// Loading Screen
// ========================================
const loader = {
    init() {
        window.addEventListener('load', () => {
            setTimeout(() => {
                if (DOM.loader) {
                    DOM.loader.classList.add('hidden');
                }
            }, 2000);
        });
    }
};

// ========================================
// Event Listeners
// ========================================
const events = {
    init() {
        // Sound toggle button
        if (DOM.controls.sound) {
            DOM.controls.sound.addEventListener('click', () => audio.toggle());
        }
        
        // Keyboard shortcut for audio
        document.addEventListener('keydown', (e) => {
            if (e.key === 'm' || e.key === 'M') {
                audio.toggle();
            }
        });
        
        // Handle visibility change (pause audio when tab is hidden)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && state.isSoundOn && DOM.audio) {
                DOM.audio.pause();
            } else if (!document.hidden && state.isSoundOn && DOM.audio) {
                DOM.audio.play();
            }
        });
    }
};

// ========================================
// Initialize Application
// ========================================
const app = {
    init() {
        console.log('🏛️ MADYANTARA - Komunitas Budaya Majapahit');
        console.log('Initializing application...');
        
        // Initialize all modules
        loader.init();
        particles.init();
        audio.init();
        events.init();
        
        console.log('✅ Application initialized successfully');
    }
};

// Start the application when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => app.init());
} else {
    app.init();
}
