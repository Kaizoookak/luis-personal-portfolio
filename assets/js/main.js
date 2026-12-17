
/**
 * Luis Personal Portfolio
 * Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log('Luis Personal Portfolio initialized.');
});

/* =========================================
   DARK MODE / LIGHT MODE TOGGLE
========================================= */

document.addEventListener('DOMContentLoaded', function () {
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = document.querySelector('.theme-toggle-icon');

    if (!themeToggle || !themeIcon) return;

    function updateThemeButton(theme) {
        if (theme === 'light') {
            themeIcon.textContent = '\u263E';
            themeToggle.setAttribute('aria-label', 'Switch to dark mode');
            themeToggle.setAttribute('title', 'Switch to dark mode');
        } else {
            themeIcon.textContent = '\u2600';
            themeToggle.setAttribute('aria-label', 'Switch to light mode');
            themeToggle.setAttribute('title', 'Switch to light mode');
        }
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('portfolio-theme', theme);
        } catch (error) {
            console.warn('Theme preference could not be saved.');
        }

        updateThemeButton(theme);
    }

    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('portfolio-theme') || 'light';
    } catch (error) {
        savedTheme = 'light';
    }

    applyTheme(savedTheme === 'dark' ? 'dark' : 'light');

    themeToggle.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });
});

/* =========================================
   BEYOND THE CODE - EXPLORE ALL MOMENTS
========================================= */

document.addEventListener('DOMContentLoaded', function () {
    const exploreButton = document.getElementById('beyond-explore-button');
    const additionalMoments = document.getElementById('beyond-more');

    if (!exploreButton || !additionalMoments) return;

    exploreButton.addEventListener('click', function () {
        const isExpanded =
            exploreButton.getAttribute('aria-expanded') === 'true';

        exploreButton.setAttribute('aria-expanded', String(!isExpanded));
        additionalMoments.hidden = isExpanded;

        exploreButton.innerHTML = isExpanded
            ? 'Explore All Moments <span aria-hidden="true">\u2193</span>'
            : 'Show Less <span aria-hidden="true">\u2191</span>';

        if (isExpanded) {
            exploreButton.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });
});

/* =========================================
   BEYOND THE CODE - INTERACTIVE STORY MODAL
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const storyDataElement =
        document.getElementById('beyond-story-data');

    const modal =
        document.getElementById('beyond-story-modal');

    if (!storyDataElement || !modal) return;

    let stories;

    try {
        stories = JSON.parse(storyDataElement.textContent);
    } catch (error) {
        console.error('Beyond the Code story data could not be loaded.', error);
        return;
    }

    if (!Array.isArray(stories) || stories.length === 0) return;

    const cards = Array.from(
        document.querySelectorAll('.beyond-card[data-story-index]')
    );

    const dialog = modal.querySelector('.beyond-modal-dialog');
    const closeButtons = modal.querySelectorAll('[data-story-close]');

    const featuredImage =
        document.getElementById('beyond-modal-image');

    const thumbnails =
        document.getElementById('beyond-modal-thumbnails');

    const category =
        document.getElementById('beyond-modal-category');

    const title =
        document.getElementById('beyond-modal-title');

    const description =
        document.getElementById('beyond-modal-description');

    const takeaway =
        document.getElementById('beyond-modal-takeaway');

    const previousButton =
        document.getElementById('beyond-story-prev');

    const nextButton =
        document.getElementById('beyond-story-next');

    const counter =
        document.getElementById('beyond-story-counter');

    if (
        !dialog ||
        !featuredImage ||
        !thumbnails ||
        !category ||
        !title ||
        !description ||
        !takeaway ||
        !previousButton ||
        !nextButton ||
        !counter
    ) {
        console.error('Beyond the Code modal elements are incomplete.');
        return;
    }

    let currentStoryIndex = 0;
    let currentPhotoIndex = 0;
    let previousFocus = null;
    let closeTimer = null;
    let isOpen = false;

    /*
     * Get the image directory from the existing gallery image.
     * This avoids hardcoding the WordPress theme URL.
     */

    const firstCardImage = cards[0]?.querySelector('img');

    if (!firstCardImage) return;

    const imageBase = firstCardImage.src.substring(
        0,
        firstCardImage.src.lastIndexOf('/') + 1
    );

    function getImageUrl(filename) {
        return imageBase + encodeURIComponent(filename);
    }

    /*
     * DISPLAY SELECTED PHOTO
     */

    function showPhoto(photoIndex) {
        const story = stories[currentStoryIndex];

        if (!story || !story.photos[photoIndex]) return;

        currentPhotoIndex = photoIndex;

        const photo = story.photos[photoIndex];

        featuredImage.classList.add('is-changing');

        const newImageUrl = getImageUrl(photo.image);

        const preloadImage = new Image();

        preloadImage.onload = function () {
            featuredImage.src = newImageUrl;
            featuredImage.alt = photo.alt || story.title;

            featuredImage.classList.remove('is-changing');
        };

        preloadImage.onerror = function () {
            featuredImage.classList.remove('is-changing');
            console.error('Could not load story image:', newImageUrl);
        };

        preloadImage.src = newImageUrl;

        const thumbnailButtons = thumbnails.querySelectorAll(
            '.beyond-photo-thumbnail'
        );

        thumbnailButtons.forEach(function (button, index) {
            const selected = index === photoIndex;

            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', String(selected));
        });
    }

    /*
     * BUILD PHOTO THUMBNAILS
     */

    function buildThumbnails(story) {
        thumbnails.replaceChildren();

        story.photos.forEach(function (photo, index) {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'beyond-photo-thumbnail';
            button.setAttribute(
                'aria-label',
                photo.caption || 'View photo ' + (index + 1)
            );
            button.setAttribute('aria-pressed', 'false');
            button.title = photo.caption || '';

            const image = document.createElement('img');

            image.src = getImageUrl(photo.image);
            image.alt = photo.alt || '';

            button.appendChild(image);

            button.addEventListener('click', function () {
                showPhoto(index);
            });

            thumbnails.appendChild(button);
        });
    }

    /*
     * DISPLAY STORY
     */

    function showStory(storyIndex) {
        if (storyIndex < 0 || storyIndex >= stories.length) return;

        currentStoryIndex = storyIndex;
        currentPhotoIndex = 0;

        const story = stories[storyIndex];

        category.textContent = story.category;
        title.textContent = story.title;
        description.textContent = story.description;
        takeaway.textContent = story.takeaway;

        counter.textContent =
            (storyIndex + 1) + ' / ' + stories.length;

        previousButton.disabled = storyIndex === 0;
        nextButton.disabled = storyIndex === stories.length - 1;

        buildThumbnails(story);
        showPhoto(0);

        dialog.scrollTop = 0;
    }

    /*
     * OPEN MODAL
     */

    function openModal(storyIndex) {
        if (isOpen) {
            showStory(storyIndex);
            return;
        }

        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }

        previousFocus = document.activeElement;
        isOpen = true;

        showStory(storyIndex);

        modal.hidden = false;
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(function () {
            modal.classList.add('is-active');
        });

        dialog.focus();
    }

    /*
     * CLOSE MODAL
     */

    function closeModal() {
        if (!isOpen) return;

        isOpen = false;

        modal.classList.remove('is-active');
        document.body.style.overflow = '';

        if (closeTimer) {
            clearTimeout(closeTimer);
        }

        closeTimer = setTimeout(function () {
            modal.hidden = true;
            closeTimer = null;

            if (previousFocus && document.contains(previousFocus)) {
                previousFocus.focus();
            }
        }, 400);
    }

    /*
     * OPEN STORY WHEN A CARD IS CLICKED
     */

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            const index = Number(card.dataset.storyIndex);

            openModal(index);
        });
    });

    /*
     * CLOSE BUTTON AND BACKDROP
     */

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    /*
     * PREVIOUS STORY
     */

    previousButton.addEventListener('click', function () {
        if (currentStoryIndex > 0) {
            showStory(currentStoryIndex - 1);
        }
    });

    /*
     * NEXT STORY
     */

    nextButton.addEventListener('click', function () {
        if (currentStoryIndex < stories.length - 1) {
            showStory(currentStoryIndex + 1);
        }
    });

    /*
     * KEYBOARD CONTROLS
     */

    document.addEventListener('keydown', function (event) {
        if (!isOpen) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();

            if (currentStoryIndex > 0) {
                showStory(currentStoryIndex - 1);
            }

            return;
        }

        if (event.key === 'ArrowRight') {
            event.preventDefault();

            if (currentStoryIndex < stories.length - 1) {
                showStory(currentStoryIndex + 1);
            }
        }

        if (event.key === 'Tab') {
            const focusableElements = Array.from(
                dialog.querySelectorAll(
                    'button:not(:disabled), [href], [tabindex]:not([tabindex="-1"])'
                )
            ).filter(function (element) {
                return element.offsetParent !== null;
            });

            if (focusableElements.length === 0) return;

            const firstElement = focusableElements[0];
            const lastElement =
                focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (
                !event.shiftKey &&
                document.activeElement === lastElement
            ) {
                event.preventDefault();
                firstElement.focus();
            }
        }
    });

});

// =========================================
// MY JOURNEY - INTERACTIVE CHAPTERS
// =========================================

document.addEventListener('DOMContentLoaded', function () {
    const experience = document.querySelector('[data-journey-experience]');

    if (!experience) return;

    const chapters = Array.from(
        experience.querySelectorAll('[data-journey-chapter]')
    );

    const progressFill = experience.querySelector('.journey-progress-fill');

    if (!chapters.length) return;

    function updateProgress(activeIndex) {
        if (!progressFill) return;

        const progress = chapters.length > 1
            ? activeIndex / (chapters.length - 1)
            : 1;

        experience.style.setProperty(
            '--journey-progress',
            Math.max(0.12, progress).toString()
        );
    }

    function activateChapter(activeChapter, moveFocus) {
        const activeIndex = chapters.indexOf(activeChapter);

        if (activeIndex < 0) return;

        chapters.forEach(function (chapter) {
            const button = chapter.querySelector('.journey-chapter-toggle');
            const panel = chapter.querySelector('.journey-chapter-panel');
            const icon = chapter.querySelector('.journey-toggle-icon');

            if (!button || !panel) return;

            const isActive = chapter === activeChapter;

            chapter.classList.toggle('is-active', isActive);
            button.setAttribute('aria-expanded', String(isActive));
            panel.hidden = !isActive;

            if (icon) {
                icon.textContent = isActive ? '-' : '+';
            }

            if (isActive) {
                chapter.setAttribute('aria-current', 'step');
            } else {
                chapter.removeAttribute('aria-current');
            }

            if (moveFocus && isActive) {
                button.focus();
            }
        });

        updateProgress(activeIndex);
    }

    chapters.forEach(function (chapter, index) {
        const button = chapter.querySelector('.journey-chapter-toggle');

        if (!button) return;

        button.addEventListener('click', function () {
            if (chapter.classList.contains('is-active')) return;

            activateChapter(chapter, false);
        });

        button.addEventListener('keydown', function (event) {
            let targetIndex = null;

            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                targetIndex = Math.min(index + 1, chapters.length - 1);
            } else if (
                event.key === 'ArrowUp' ||
                event.key === 'ArrowLeft'
            ) {
                targetIndex = Math.max(index - 1, 0);
            } else if (event.key === 'Home') {
                targetIndex = 0;
            } else if (event.key === 'End') {
                targetIndex = chapters.length - 1;
            }

            if (targetIndex === null) return;

            event.preventDefault();
            activateChapter(chapters[targetIndex], true);
        });
    });

    const initialChapter = chapters.find(function (chapter) {
        return chapter.classList.contains('is-active');
    }) || chapters[0];

    activateChapter(initialChapter, false);
});

/* =========================================
   ABOUT SECTION - SCROLL REVEAL OBSERVER
========================================= */

document.addEventListener('DOMContentLoaded', function () {
    const aboutSection = document.querySelector('.about-section');

    if (!aboutSection) return;

    if (!('IntersectionObserver' in window)) {
        aboutSection.classList.add('is-visible');
        return;
    }

    const aboutObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                aboutSection.classList.add('is-visible');
                observer.unobserve(aboutSection);
            }
        });
    }, {
        threshold: 0.15
    });

    aboutObserver.observe(aboutSection);
});


/* =========================================
   WHAT I BRING — SCROLL REVEAL OBSERVER
========================================= */

document.addEventListener('DOMContentLoaded', function () {
    const capabilitiesSection = document.querySelector('.capabilities-section');

    if (!capabilitiesSection) return;

    if (!('IntersectionObserver' in window)) {
        capabilitiesSection.classList.add('is-visible');
        return;
    }

    const capabilitiesObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                capabilitiesSection.classList.add('is-visible');
                observer.unobserve(capabilitiesSection);
            }
        });
    }, {
        threshold: 0.12
    });

    capabilitiesObserver.observe(capabilitiesSection);
});


/* =========================================
   DEVELOPMENT PROCESS — SCROLL REVEAL
========================================= */

document.addEventListener('DOMContentLoaded', function () {
    const processSection = document.querySelector('.development-process-section');

    if (!processSection) return;

    if (!('IntersectionObserver' in window)) {
        processSection.classList.add('is-visible');
        return;
    }

    const processObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                processSection.classList.add('is-visible');
                observer.unobserve(processSection);
            }
        });
    }, {
        threshold: 0.12
    });

    processObserver.observe(processSection);
});


// =========================================
// CONTACT FORM MODAL AND AJAX SUBMISSION
// =========================================

(function () {
    const modal = document.getElementById('contact-modal');
    const form = document.getElementById('contact-form');

    if (!modal || !form || modal.dataset.initialized === 'true') {
        return;
    }

    modal.dataset.initialized = 'true';

    const openButtons = document.querySelectorAll('[data-contact-open]');
    const closeButtons = modal.querySelectorAll('[data-contact-close]');
    const status = document.getElementById('contact-form-status');
    const submitButton = form.querySelector('button[type="submit"]');
    const submitText = form.querySelector('.contact-submit-text');

    let lastFocusedElement = null;

    function openModal(trigger) {
        lastFocusedElement = trigger;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('contact-modal-open');

        const firstInput = form.querySelector('input[name="name"]');

        if (firstInput) {
            firstInput.focus();
        }
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('contact-modal-open');

        if (lastFocusedElement) {
            lastFocusedElement.focus();
        }
    }

    function showStatus(message, type) {
        status.textContent = message;
        status.className = 'contact-form-status ' + type;
    }

    openButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            openModal(button);
        });
    });

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (!modal.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeModal();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = modal.querySelectorAll(
                'button:not(:disabled), input:not(:disabled), textarea:not(:disabled), a[href]'
            );

            if (!focusable.length) {
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (typeof luisContact === 'undefined' ||
            !luisContact.ajaxUrl ||
            !luisContact.nonce) {
            showStatus(
                'The contact form is not configured correctly. Please refresh the page and try again.',
                'is-error'
            );
            return;
        }

        const formData = new FormData(form);
        formData.append('action', 'luis_contact_submit');
        formData.append('nonce', luisContact.nonce);

        submitButton.disabled = true;
        submitText.textContent = 'Sending...';
        showStatus('Sending your message. Please wait...', '');

        try {
            const response = await fetch(luisContact.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.data && result.data.message
                        ? result.data.message
                        : 'Your message could not be sent. Please try again.'
                );
            }

            form.reset();

            showStatus(
                result.data.message || 'Your message has been sent successfully!',
                'is-success'
            );

        } catch (error) {
            showStatus(
                error.message || 'A connection error occurred. Please try again.',
                'is-error'
            );
        } finally {
            submitButton.disabled = false;
            submitText.textContent = 'Send Message';
        }
    });
})();
