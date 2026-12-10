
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

    let savedTheme = 'dark';

    try {
        savedTheme = localStorage.getItem('portfolio-theme') || 'dark';
    } catch (error) {
        savedTheme = 'dark';
    }

    applyTheme(savedTheme === 'light' ? 'light' : 'dark');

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
