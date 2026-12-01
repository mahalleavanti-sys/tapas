# Tapas Yoga Studio

Official website for **Tapas Yoga Studio** (`tapas.studio`), a premier yoga and wellness sanctuary dedicated to mindful living, physical vitality, and holistic health.

---

## 🧘‍♂️ Overview

Tapas Yoga Studio provides a modern, responsive digital presence showcasing the studio's offerings, daily class schedules, pricing packages, instructor profiles, educational blog guides, and client inquiry channels.

* **Website**: [tapas.studio](https://tapas.studio)
* **Contact Email**: [tapascenterindia@gmail.com](mailto:tapascenterindia@gmail.com)
* **Phone**: +91 8830974594

---

## 🌟 Key Features

* **Interactive Hero Slider**: Powered by Revolution Slider showcasing classes and studio highlights.
* **Class Schedules**: Detailed timetable for morning and evening batches across different skill levels.
* **Transparent Pricing**: Tiers for monthly, annual, group, and premium wellness memberships.
* **Health & Wellness Blog**: In-depth articles covering prenatal yoga, sciatica relief, postpartum depression recovery, and general yoga benefits.
* **Interactive Inquiry Form**: Client-side validated contact form with direct email routing.
* **Client Testimonials**: Real experiences and transformation stories from studio members.
* **Mobile-First Responsive Layout**: Optimized for desktop, tablet, and mobile displays.

---

## 👥 Our Team

* **Priti Shinde** — Founder
* **Suruchi Tiwaskar** — Trainer (Dance, Zumba and Yoga)
  * Zumba License (2019)
  * Yoga License (2020)
  * Certified Zumba Trainer & Certified Yoga Trainer
* **Jayant Gudadhe** — Meditation Guide


---

## 📂 Project Structure

```text
tapas.studio/
├── app/
│   └── Http/Controllers/
│       └── PageController.php   # Page and blog post controller
├── public/
│   ├── assets/                  # CSS, JS, fonts, and studio images
│   └── plugins/                 # Slider Revolution and interactive slider plugins
├── resources/views/
│   ├── layouts/app.blade.php    # Shared master layout
│   ├── partials/                # Header navigation and footer partials
│   └── pages/
│       ├── home.blade.php       # Main landing page
│       ├── about.blade.php      # Studio philosophy, story, and testimonials
│       ├── schedule.blade.php   # Weekly timetable and session timings
│       ├── pricing.blade.php    # Membership plans and pricing tiers
│       ├── faq.blade.php        # Frequently asked questions
│       ├── contact.blade.php    # Contact details and inquiry form
│       ├── blog.blade.php       # Blog overview and article listings
│       └── blogs/               # Wellness articles and guides
├── routes/
│   └── web.php                  # Application routes & legacy .html redirects
├── tests/Feature/
│   └── SitePagesTest.php        # Feature tests for all routes and views
└── .htaccess                    # Apache / cPanel server configuration
```

---

## 🛠️ Technology Stack

* **Backend Framework**: Laravel 13 (PHP 8.3+)
* **Templating**: Blade Layouts, Partials & Views
* **Markup & Styling**: HTML5, CSS3, CSS Grid & Flexbox, BeTheme responsive grid system
* **Typography**: Google Fonts (Roboto, Lato, Patua One, Open Sans, Caudex)
* **JavaScript**: Vanilla JS, jQuery 3.6.0, Swiper 6.1.2, jPlayer
* **Sliders**: Revolution Slider (`rs-plugin-5.3.1`)
* **Server Compatibility**: Apache / cPanel (PHP 8.3+)

---

## 🚀 Local Development

To run and preview the site locally:

1. **Clone the repository**:
   ```bash
   git clone https://github.com/pritam-shinde/tapas.studio.git
   cd tapas.studio
   ```

2. **Install dependencies & configure environment**:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Serve locally with Artisan**:
   ```bash
   php artisan serve
   ```

4. Open your browser and navigate to `http://127.0.0.1:8000`.

---

## 🔄 CI/CD & Deployment

Automated deployments are powered by **GitHub Actions** and Rsync over SSH.

* **Staging Environment**:
  * **Branch**: `staging`
  * **Target URL**: [https://tapas-studio.myconcept.website](https://tapas-studio.myconcept.website)
  * **Deployment Path**: `/home/myconcept/public_html/tapas-studio.myconcept.website/`
  * **Workflow**: `.github/workflows/deploy-staging.yml`
  * Pushing changes to the `staging` branch (or triggering manually via GitHub Actions) automatically syncs workspace files to the staging server while preserving server configuration files (`.user.ini`, `php.ini`).

* **Production Environment**:
  * **Branch**: `main`
  * Dedicated to production releases.

---

## 📄 License & Copyright

&copy; 2026 Tapas Yoga Studio. All rights reserved.
