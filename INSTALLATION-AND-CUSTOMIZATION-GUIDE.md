# Installation, Elementor Customization & Handover Guide

This guide is written for a non-technical WordPress administrator or client handoff. You can manage pages, headings, images, colors, typography, floor plans, projects, header, footer, and inquiries visually without editing PHP, HTML, CSS, or JavaScript.

---

## 1. Plugin & Licensing Overview (Free vs. Paid)

- **Required (100% Free):**
  - **Elementor** (Free version from WordPress.org Plugin Directory). All 14 custom **GM Lakhani Real Estate** widgets, Global Colors/Typography Kit, all 9 pages, and even the Header, Footer, and Single Project Elementor templates work with **Free Elementor**.
  - **Lakhani Real Estate Core** (Included in `dist/lakhani-real-estate-core.zip`).
- **Optional (Paid / Pro Alternatives Explained):**
  - **Elementor Pro (Paid License — Optional):** If you already own Elementor Pro, the `Lakhani Estates` theme registers full Theme Builder locations (`header`, `footer`, `single`, `archive`). If you do **not** have Elementor Pro, you do **not** need to buy it — the theme automatically renders your Header, Footer, and Single Project templates from **Elementor → Saved Templates** via **Appearance → Customize → Lakhani Estates Settings → Elementor Global Templates**.
  - **Advanced Custom Fields (ACF Free — Optional):** Not required because `Lakhani Real Estate Core` includes built-in Project Details, Floor Plans, Specifications, Amenities, and Gallery meta boxes. If you prefer ACF's UI, install Free ACF and import `acf-json/group_lakhani_project.json`.

---

## 2. Step-by-Step WordPress Installation

1. **Install WordPress** on your hosting server or local environment (LocalWP, XAMPP, Laragon, or staging host — PHP 7.4+ or 8.x, WordPress 6.2+).
2. **Install Free Elementor:**
   - Go to **Plugins → Add New**, search **Elementor Website Builder**, click **Install Now**, then **Activate**.
3. **Install & Activate the Theme:**
   - Go to **Appearance → Themes → Add New → Upload Theme**.
   - Select `dist/lakhani-estates.zip` and click **Install Now → Activate**.
4. **Install & Activate the Companion Core Plugin:**
   - Go to **Plugins → Add New → Upload Plugin**.
   - Select `dist/lakhani-real-estate-core.zip` and click **Install Now → Activate**.
5. **Run the One-Click GM Lakhani Demo Setup:**
   - Go to **Appearance → GM Lakhani Setup**.
   - Click **Install GM Lakhani Website & Elementor Content**.
   - This automatically:
     - Imports all **30 GM Lakhani Towers** images (including the official transparent GM Lakhani logo, exterior renders, interior photos, amenity visuals, and floor plans) into the **Media Library**.
     - Configures the **Elementor Global Kit** matching the GM Lakhani logo color combo: Pure White (`#FFFFFF`), Soft Pearl (`#F7F8FB`), Blush Alabaster (`#FAF6F8`), GM Lakhani Maroon (`#600040`), GM Lakhani Royal Ink (`#002060`), `DM Serif Display`, and `Inter`.
     - Publishes **GM Lakhani Towers** (with all 11 floor plans, specs, amenities, and gallery) plus 3 clearly labeled sample projects.
     - Creates all **9 Elementor-editable pages** (`Home`, `Projects`, `Residential`, `Commercial`, `About Us`, `Locations`, `Contact`, `Privacy Policy`, `Terms & Conditions`).
     - Creates and assigns the **Global Header**, **Global Footer**, and **Single Project** Elementor templates.
     - Configures the **Primary Navigation Menu** (`Home`, `Projects`, `Residential`, `Commercial`, `About Us`, `Locations`, `Contact`).
6. **Verify Permalinks:**
   - Go to **Settings → Permalinks**, ensure **Post name** (`/%postname%/`) is selected, and click **Save Changes**.

*(Alternative manual import: Standalone `.json` files are also provided in `elementor-templates/` for import via **Elementor → Templates → Saved Templates → Import Templates**.)*

---

## 3. How to Manage Projects (Zero Code Required)

1. In WordPress Admin, click **Projects → Add New Project** (or edit **GM Lakhani Towers**).
2. Enter the **Project Title** and **Overview Description**.
3. On the right sidebar:
   - Set **Featured Image** (used for the hero banner and portfolio card).
   - Select **Project Categories** (`Residential`, `Commercial`, `Mixed-Use`, `Luxury Developments`), **Project Status** (`Completed`, `Ongoing`, `Upcoming`), and **Locations**.
4. Scroll down to **Project Overview, Location & Specifications**:
   - Update Subtitle, Developers/Builders, Location Label, Structure/Levels, Area Range, Commercial Component, Architectural Highlights, Key-Value Specifications, and Google Maps Embed URL.
5. Scroll to **Floor Plans & Unit Types**:
   - Add or reorder floor plans (e.g., `Type-A · 4 Bedrooms`, `Ground Floor Showroom`, `3rd Floor Amenities`, `12th–13th Penthouses`), enter room dimensions, and pick the floor plan drawing from the Media Library.
6. Scroll to **Project Gallery, Amenities & Related Projects**:
   - Click **Add / Manage Gallery Images** to upload or rearrange renders, list amenities one per line, and tick related projects.
7. Click **Publish / Update** — the project automatically appears in the Project Portfolio grid, category filters, and inquiry form dropdown, and uses the Single Project Template.

---

## 4. How to Edit Pages, Header, Footer & Global Styles in Elementor

### Editing Any Page (Home, Projects, Residential, Commercial, About Us, Locations, Contact, Legal)
1. Go to **Pages → All Pages**, hover over a page (e.g., **Home**), and click **Edit with Elementor**.
2. Click any section or widget to edit:
   - **Hero Architectural Showcase:** Edit headline lines, description, exterior & interior transition photos, glass snapshot specs, hotspot label, and CTA buttons.
   - **Featured Development Spotlight:** Edit GM Lakhani Towers spotlight copy, image, metric cards, and link.
   - **Floor Plans & Unit Types:** Add/edit/reorder tabs, area badges, room specs, and floor plan images.
   - **Residential & Commercial Split Sections:** Built with native Elementor Containers, Headings, Text Editors, Images, and Buttons.
   - **Why Choose Us, Gallery, Process, Testimonials, CTA Banner, Inquiry Form:** Every heading, card, icon, image, caption, button, recipient email, and spacing control is editable in the Elementor left panel.

### Editing Header & Footer
1. Go to **Templates → Saved Templates** (or **Appearance → Customize → Lakhani Estates Settings → Elementor Global Templates**).
2. Open **Lakhani Global Header** or **Lakhani Global Footer** with **Edit with Elementor** to modify logo, wordmark, navigation menu selection, `"Enquire Now"` CTA text/link, address, phone, email, and copyright text.
3. Navigation menu items can also be added/reordered under **Appearance → Menus**.

### Editing Global Colors & Typography
- Inside any Elementor editor, click the **Top-Left Menu (≡) → Site Settings → Global Colors / Global Fonts / Layout** to update Royal Maroon (`#600040`), Royal Ink (`#002060`), Pure White Canvas (`#FFFFFF`), fonts, or container width site-wide.
- Theme-level fallback colors and customizer options are also available under **Appearance → Customize → Lakhani Estates Settings**.

---

## 5. Checklist for Replacing Placeholder Content

Before launching publicly, replace the following clearly marked placeholder items:

- [ ] **Company Address, Phone & Email:** Update inside the **Contact & Inquiry Section** widget on `Home` & `Contact`, inside **Lakhani Global Footer**, and under **Appearance → Customize → Lakhani Estates Settings → Company Contact Placeholders**.
- [ ] **GM Lakhani Towers Official Address & Map:** In **Projects → GM Lakhani Towers**, replace `[Insert Official Address]` and paste your official Google Maps embed URL (`https://www.google.com/maps/embed?...`).
- [ ] **Sample Portfolio Projects:** Edit or delete the 3 sample projects (`Lakhani Boulevard Residences (Sample)`, `Lakhani Commerce Atrium (Sample)`, `The Crest Penthouse Collection (Sample)`) under **Projects**.
- [ ] **Company Story & Credentials:** In the **About Company & Vision** widget (on `Home` and `About Us`), replace the sample background text with verified firm history and credentials.
- [ ] **Testimonials:** In the **Client Testimonials** widget, replace the 3 sample placeholder quotes with genuine verified client feedback.
- [ ] **Legal Pages:** Edit **Privacy Policy** and **Terms & Conditions** in Elementor with your organization's legal text.
- [ ] **Social Links:** Update the `#` social URLs in the Footer widget/template.

---

## 6. Viewing Inquiries & Spam Protection

- Every submission from the Inquiry Form is validated with a WordPress **nonce**, an invisible **honeypot anti-spam field**, and strict input sanitization.
- Valid inquiries are emailed via `wp_mail()` to the configured recipient **and** saved inside **WordPress Admin → Project Inquiries** so no lead is ever lost even if local/server SMTP is unconfigured. *(Tip: On live hosting, install an SMTP plugin such as WP Mail SMTP for reliable email deliverability.)*

---

## 7. What Requires Code-Level Maintenance (Transparency Note)

- Core Custom Post Type registration, meta box schemas, AJAX inquiry endpoint logic, and custom Elementor widget PHP templates live in `wp-content/plugins/lakhani-real-estate-core/`.
- Scroll-through hero transition JS (`assets/js/main.js`) and base design system rules (`assets/css/main.css`) live in `wp-content/themes/lakhani-estates/`.
- All ordinary day-to-day updates (projects, floor plans, galleries, copy, images, menus, colors, fonts, header, footer, forms, legal pages) require **zero code edits**.
