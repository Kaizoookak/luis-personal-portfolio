# Luis Karl Consolacion — Personal Portfolio

> Not just learning technology. Learning how to build with it.

A personal portfolio website built with WordPress to present my background, technical skills, development projects, academic experiences, and personal journey as an aspiring developer.

The project is designed as a custom WordPress theme, combining PHP templates, CSS styling, and JavaScript interactions to create a responsive and interactive portfolio experience.

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Objectives](#objectives)
3. [Key Features](#key-features)
4. [Technology Stack](#technology-stack)
5. [Design and Visual Identity](#design-and-visual-identity)
6. [Website Sections](#website-sections)
7. [Featured Projects](#featured-projects)
8. [Beyond the Code — Storytelling Gallery](#beyond-the-code--storytelling-gallery)
9. [Project Structure](#project-structure)
10. [Development Workflow](#development-workflow)
11. [Installation and Local Setup](#installation-and-local-setup)
12. [Development Progress](#development-progress)
13. [About the Developer](#about-the-developer)
14. [Repository](#repository)

---

## Project Overview

The Luis Karl Consolacion Personal Portfolio is a custom WordPress website developed to serve as a central presentation of my background, technical interests, academic work, and development experiences.

Rather than functioning only as a collection of project links, the portfolio also communicates the learning process behind each experience. It highlights both technical work and activities outside programming that have contributed to my personal and professional growth.

The website uses a custom WordPress theme named `luis-portfolio`, with individually organized PHP template parts, CSS stylesheets, JavaScript files, and image assets.

**Project type:** Personal Portfolio Website  
**Platform:** WordPress  
**Theme:** Custom WordPress Theme  
**Development environment:** LocalWP  
**Repository:** GitHub  
**Publication status:** Local development version; no confirmed public portfolio URL yet.

## Objectives

The main objectives of this project are to:

- Build a professional online portfolio that represents my identity as a BSIT student and aspiring developer.
- Present academic and personal projects in an organized and understandable format.
- Demonstrate practical experience with WordPress theme development.
- Showcase technical skills, tools, and technologies explored through hands-on projects.
- Document personal experiences, achievements, and activities beyond programming.
- Create a responsive interface that works across desktop and mobile devices.
- Improve my understanding of PHP, HTML, CSS, JavaScript, Git, and WordPress development.

## Key Features

### Portfolio Presentation

- Personal introduction and developer identity.
- About section describing my background and interests.
- Technical skills organized into categories.
- Selected project showcase with project descriptions and technology tags.
- Academic and personal journey timeline.
- Contact section with external profile links.

### Interactive Beyond the Code Gallery

- Clickable visual story cards.
- Modal-based storytelling experience.
- Featured images and additional photo thumbnails.
- Previous Story and Next Story navigation.
- Image selection within each story.
- Story descriptions and key takeaways.
- Keyboard support for closing the story modal.

### Theme and Navigation

- Dark mode and light mode.
- Saved theme preference using browser local storage.
- Responsive navigation menu.
- Responsive layouts for different screen sizes.
- Hover effects and visual transitions.
- Dedicated responsive and animation stylesheets.

## Technology Stack

| Technology / Tool | Purpose |
|---|---|
| WordPress | Content management platform |
| PHP | Theme structure and dynamic templates |
| HTML5 | Website markup |
| CSS3 | Styling, layouts, responsiveness, and animations |
| JavaScript | Theme switching, navigation, and interactive stories |
| MySQL | Database used by the local WordPress environment |
| LocalWP | Local WordPress development environment |
| Visual Studio Code | Code editing |
| Git | Version control |
| GitHub | Source code hosting and repository management |

### Typography

The theme loads two Google Fonts:

- **Space Grotesk** — headings and prominent text.
- **DM Sans** — body text and supporting content.

## Design and Visual Identity

The portfolio follows a modern, technology-inspired visual direction.

### Visual Characteristics

- Dark navy background.
- Blue accent colors.
- Clean typography and structured content.
- Card-based project and gallery layouts.
- Consistent spacing and section hierarchy.
- Responsive presentation.
- Subtle transitions and interactive visual feedback.

### Theme Modes

The website supports:

- **Dark Mode** — the primary visual theme.
- **Light Mode** — an alternative appearance.

The selected theme is stored using the browser's `localStorage` with the key `portfolio-theme`.

## Website Sections

The homepage is organized into the following sections:

| Section | Description |
|---|---|
| Hero | Introduces my identity as a fourth-year BSIT student and aspiring developer. |
| About | Presents my background, interests, and approach to learning technology. |
| Technical Skills | Groups technologies and skills explored through academic and personal work. |
| Selected Projects | Highlights selected development and creative projects. |
| My Journey | Presents important stages of my academic and development journey. |
| Beyond the Code | Showcases personal experiences through interactive visual stories. |
| Contact | Provides ways to connect through email and social platforms. |

## Featured Projects

The portfolio highlights selected projects that represent different areas of my learning and experience.

### 1. Traffic Enforcement & Management Unit (TEMU)

A web and mobile-based management system developed to help organize traffic enforcement operations in El Salvador City.

**My role:** Programmer and Development Contributor

**Technologies:**
- PHP
- MySQL
- JavaScript
- Web Development
- Mobile Development

### 2. Smart Pechay IoT System

An IoT-based agricultural project that uses an ESP32 and sensors to monitor pest activity around pechay plants. It integrates visual and audible alerts with an automated water pump and spraying mechanism.

**My role:** IoT Programmer and Hardware Integrator

**Technologies and tools:**
- ESP32
- Arduino IDE
- Blynk
- Sensors
- IoT Automation

### 3. Tech Titans Portfolio

A collaborative WordPress portfolio website developed as a group project.

**My role:** Programmer and WordPress Theme Developer

The project provided practical experience in collaborative development, website customization, and version control.

**Technologies:**
- WordPress
- PHP
- CSS
- JavaScript
- Git
- GitHub

### 4. Digital Poster and Graphic Design Collection

A collection of digital poster and graphic design outputs created through school and ROTC-related activities.

These materials include promotional posters and announcements prepared for organizational communication.

The portfolio includes selected poster images in its project assets.

## Beyond the Code — Storytelling Gallery

The Beyond the Code section highlights experiences and activities that contributed to my growth beyond technical development.

Instead of displaying photos as a static gallery, the section organizes them into interactive story collections.

| Story Collection | Focus |
|---|---|
| A Milestone in the Capstone Journey | Capstone presentation, project defense, and feedback. |
| Learning Through Hands-On Practice | Computer laboratory sessions and classroom activities. |
| Creativity Has a Place in Technology | Creative work and visual expression. |
| Discipline, Leadership & Service | ROTC training, recognition, graduation, and shared experiences. |
| Finding My Voice in Leadership | Participation and speaking during a school organization event. |

### Story Interaction

Visitors can:

1. Select a story card.
2. Read its title, description, and key takeaway.
3. View the featured image.
4. Select additional thumbnails when available.
5. Navigate to the previous or next story.
6. Close the modal to return to the gallery.

The goal is to present the experiences behind the photographs, not just the photographs themselves.

## Project Structure

The following structure represents the custom WordPress theme included in this repository.

```text
luis-portfolio/
│
├── assets/
│   ├── css/
│   │   ├── animations.css
│   │   ├── main.css
│   │   └── responsive.css
│   │
│   ├── images/
│   │   ├── branding/
│   │   │   └── LKC.png
│   │   ├── beyond-code/
│   │   ├── projects/
│   │   │   ├── graphic-design/
│   │   │   ├── smart-pechay/
│   │   │   ├── tech-titans/
│   │   │   └── temu/
│   │   └── profile-picture.png
│   │
│   └── js/
│       ├── main.js
│       └── navigation.js
│
├── includes/
│   ├── custom-post-types.php
│   ├── enqueue.php
│   └── theme-setup.php
│
├── template-parts/
│   ├── components/
│   │   ├── project-card.php
│   │   └── skill-card.php
│   │
│   └── sections/
│       ├── about.php
│       ├── beyond-code.php
│       ├── contact.php
│       ├── hero.php
│       ├── journey.php
│       ├── projects.php
│       └── skills.php
│
├── 404.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── single.php
├── style.css
├── README.md
└── .gitignore
```

### Important Files

| File | Responsibility |
|---|---|
| `functions.php` | Loads the theme's supporting PHP files. |
| `style.css` | WordPress theme metadata and main theme stylesheet entry point. |
| `front-page.php` | Controls the homepage section layout and order. |
| `header.php` | Website header, branding, and navigation. |
| `footer.php` | Website footer. |
| `includes/theme-setup.php` | Registers theme support and navigation menus. |
| `includes/enqueue.php` | Loads stylesheets, Google Fonts, and JavaScript files. |
| `includes/custom-post-types.php` | Registers the Projects custom post type. |
| `assets/css/main.css` | Main visual styling and layout. |
| `assets/css/responsive.css` | Responsive layout adjustments. |
| `assets/css/animations.css` | Animation-related styling. |
| `assets/js/main.js` | Theme switching and interactive story functionality. |
| `assets/js/navigation.js` | Responsive navigation menu behavior. |
| `template-parts/sections/` | Individual homepage sections. |
| `template-parts/components/` | Reusable project and skill components. |
| `assets/images/` | Branding, profile, project, and gallery images. |

## Development Workflow

The portfolio is developed locally before changes are committed to GitHub.

### Workflow

1. Develop and test the website using LocalWP.
2. Edit theme files using Visual Studio Code.
3. Preview changes through the local WordPress website.
4. Check PHP files and test website interactions.
5. Review modified files using Git.
6. Commit completed changes.
7. Push the changes to the GitHub repository.

### Git Commands

Check repository status:

```bash
git status
```

Stage changes:

```bash
git add .
```

Commit changes:

```bash
git commit -m "Describe your changes"
```

Push to GitHub:

```bash
git push origin main
```

## Installation and Local Setup

To run this project locally, you need:

- LocalWP
- A local WordPress installation
- Git (optional, for repository management)

### Option 1: Using LocalWP

1. Install and open LocalWP.
2. Create or open a WordPress site.
3. Open the site's application folder.
4. Navigate to:

```text
app/public/wp-content/themes/
```

5. Clone this repository:

```bash
git clone https://github.com/Kaizoookak/luis-personal-portfolio.git
```

6. Make sure the `luis-portfolio` theme folder is located inside the WordPress `themes` directory.
7. Open the WordPress dashboard.
8. Navigate to **Appearance → Themes**.
9. Activate **Luis Portfolio**.
10. Open the local website to view the portfolio.

> If the repository is cloned into a different directory, move or copy the `luis-portfolio` theme folder into the WordPress themes directory.

### Option 2: Using the Theme ZIP

1. Download or create a ZIP archive of the theme.
2. Extract the `luis-portfolio` folder.
3. Place it inside:

```text
wp-content/themes/
```

4. Activate the theme through the WordPress dashboard.

## Development Progress

### Completed

- [x] Custom WordPress theme structure.
- [x] Homepage section organization.
- [x] Personal branding and logo integration.
- [x] About and technical skills sections.
- [x] Selected project showcase.
- [x] My Journey timeline and profile portrait.
- [x] Beyond the Code photo collections.
- [x] Interactive story modal and photo thumbnails.
- [x] Previous and next story navigation.
- [x] Dark mode and light mode.
- [x] Responsive navigation and layouts.
- [x] Contact cards and social links.
- [x] Git version control.
- [x] GitHub repository synchronization.

### Future Improvements

- [ ] Review and refine content as new projects are completed.
- [ ] Continue improving accessibility and cross-browser behavior.
- [ ] Perform additional testing and optimization.
- [ ] Configure and publish a public production website.

## About the Developer

**Luis Karl Consolacion**  
Fourth-Year BSIT Student | Aspiring Developer & Tech Enthusiast

I am a fourth-year Bachelor of Science in Information Technology student at **Opol Community College**.

I am interested in technology, programming, and developing practical solutions through software and web development.

My current goal is to strengthen my programming fundamentals, understand how applications work, and become more independent in solving technical problems.

I believe that becoming a developer is a continuous process of learning, practicing, building, and improving.

## Repository

**GitHub Repository:**  
https://github.com/Kaizoookak/luis-personal-portfolio

---

<p align="center">
  <strong>Not just learning technology. Learning how to build with it.</strong>
  <br>
  <sub>Designed and developed by Luis Karl Consolacion.</sub>
</p>
