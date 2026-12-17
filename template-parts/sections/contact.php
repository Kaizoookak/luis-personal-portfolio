
<section class="contact-section section-padding" id="contact">
    <div class="container">

        <div class="contact-card">

            <div class="contact-content">
                <span class="section-label">06 / GET IN TOUCH</span>

                <h2>
                    Have an idea?
                    <span class="text-gradient">Let's connect.</span>
                </h2>

                <p>
                    I'm always interested in learning, exchanging ideas,
                    and discussing technology and development.
                    Feel free to reach out through any of my contact platforms.
                </p>

                <button type="button" class="btn btn-primary" data-contact-open>
                    Send Me an Email <span>&#8599;</span>
                </a>
            </div>

            <div class="contact-details">

                <!-- EMAIL -->
                <button type="button" class="contact-detail-item" data-contact-open>
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M3 6.5L12 13L21 6.5M5 5H19C20.1 5 21 5.9 21 7V17C21 18.1 20.1 19 19 19H5C3.9 19 3 18.1 3 17V7C3 5.9 3.9 5 5 5Z"
                                  stroke="currentColor" stroke-width="1.8"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="contact-detail-text">
                        <span class="info-label">EMAIL ADDRESS</span>
                        <strong>Email Me</strong>
                        <span class="contact-description">Send me a message</span>
                    </span>
                    <span class="contact-arrow">&#8599;</span>
                </button>

                <!-- GITHUB -->
                <a href="https://github.com/Kaizoookak"
                   target="_blank" rel="noopener noreferrer"
                   class="contact-detail-item">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 .9A11.1 11.1 0 0 0 8.49 22.53c.55.1.75-.24.75-.53v-2.08c-3.06.67-3.71-1.3-3.71-1.3-.5-1.28-1.22-1.62-1.22-1.62-1-.68.08-.67.08-.67 1.1.08 1.68 1.13 1.68 1.13.98 1.68 2.57 1.2 3.2.92.1-.72.38-1.2.7-1.48-2.44-.28-5.01-1.22-5.01-5.45 0-1.2.43-2.18 1.13-2.95-.11-.28-.49-1.4.11-2.91 0 0 .92-.3 3.05 1.13a10.6 10.6 0 0 1 5.55 0c2.12-1.43 3.04-1.13 3.04-1.13.61 1.51.23 2.63.12 2.91.7.77 1.12 1.75 1.12 2.95 0 4.24-2.58 5.16-5.03 5.44.4.35.75 1.02.75 2.06V22c0 .3.2.64.76.53A11.1 11.1 0 0 0 12 .9Z"/>
                        </svg>
                    </span>
                    <span class="contact-detail-text">
                        <span class="info-label">GITHUB</span>
                        <strong>My Projects</strong>
                        <span class="contact-description">Explore my repositories</span>
                    </span>
                    <span class="contact-arrow">&#8599;</span>
                </a>

                <!-- LINKEDIN -->
                <a href="https://www.linkedin.com/in/techtitans-undefined-4862a0450/"
                   target="_blank" rel="noopener noreferrer"
                   class="contact-detail-item">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M5.2 3.5A2.2 2.2 0 1 1 5.2 7.9a2.2 2.2 0 0 1 0-4.4ZM3.3 9.5h3.8v11.2H3.3V9.5Zm6.2 0h3.6V11h.05a3.95 3.95 0 0 1 3.55-1.95c3.8 0 4.5 2.5 4.5 5.75v5.9h-3.8v-5.23c0-1.25-.02-2.87-1.75-2.87-1.76 0-2.03 1.37-2.03 2.78v5.32H9.5V9.5Z"/>
                        </svg>
                    </span>
                    <span class="contact-detail-text">
                        <span class="info-label">LINKEDIN</span>
                        <strong>Professional Profile</strong>
                        <span class="contact-description">Let's connect professionally</span>
                    </span>
                    <span class="contact-arrow">&#8599;</span>
                </a>

                <!-- FACEBOOK -->
                <a href="https://www.facebook.com/luis.karl.748920"
                   target="_blank" rel="noopener noreferrer"
                   class="contact-detail-item">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 21v-8.2h2.75l.42-3.2H13.5V7.55c0-.93.26-1.56 1.6-1.56h1.7V3.12c-.3-.04-1.33-.12-2.53-.12-2.5 0-4.2 1.52-4.2 4.32V9.6H7.25v3.2h2.82V21h3.43Z"/>
                        </svg>
                    </span>
                    <span class="contact-detail-text">
                        <span class="info-label">FACEBOOK</span>
                        <strong>My Facebook</strong>
                        <span class="contact-description">Connect with me</span>
                    </span>
                    <span class="contact-arrow">&#8599;</span>
                </a>

            </div>

            <div class="contact-decoration"></div>

        </div>

    </div>

    <!-- CONTACT FORM MODAL -->
    <div class="contact-modal" id="contact-modal" aria-hidden="true">
        <div class="contact-modal-backdrop" data-contact-close></div>

        <div class="contact-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="contact-modal-title"
             tabindex="-1">

            <button type="button"
                    class="contact-modal-close"
                    data-contact-close
                    aria-label="Close contact form">
                &times;
            </button>

            <div class="contact-modal-header">
                <span class="section-label">LET'S TALK</span>
                <h2 id="contact-modal-title">Send Me a <span class="text-gradient">Message.</span></h2>
                <p>Have a question or project in mind? I'd love to hear from you.</p>
            </div>

            <form id="contact-form" class="contact-form" novalidate>
                <div class="contact-form-row">
                    <div class="contact-form-field">
                        <label for="contact-name">Your Name</label>
                        <input type="text" id="contact-name" name="name"
                               placeholder="Enter your full name"
                               maxlength="100" autocomplete="name" required>
                    </div>

                    <div class="contact-form-field">
                        <label for="contact-email">Email Address</label>
                        <input type="email" id="contact-email" name="email"
                               placeholder="you@example.com"
                               maxlength="254" autocomplete="email" required>
                    </div>
                </div>

                <div class="contact-form-field">
                    <label for="contact-subject">Subject</label>
                    <input type="text" id="contact-subject" name="subject"
                           placeholder="What is this about?"
                           maxlength="150" required>
                </div>

                <div class="contact-form-field">
                    <label for="contact-message">Message</label>
                    <textarea id="contact-message" name="message"
                              rows="5" maxlength="5000"
                              placeholder="Write your message here..."
                              required></textarea>
                </div>

                <div class="contact-form-honeypot" aria-hidden="true">
                    <label for="contact-website">Leave this field empty</label>
                    <input type="text" id="contact-website" name="website"
                           tabindex="-1" autocomplete="off">
                </div>

                <div class="contact-form-status" id="contact-form-status"
                     role="status" aria-live="polite"></div>

                <button type="submit" class="btn btn-primary contact-form-submit">
                    <span class="contact-submit-text">Send Message</span>
                    <span aria-hidden="true">↗</span>
                </button>
            </form>
        </div>
    </div>
</section>



