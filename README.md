# Trimurti Pawan Pratishthan — WordPress Theme

A complete, native WordPress theme converted from the original React +
TypeScript + Tailwind project. It runs entirely on PHP, CSS and vanilla
JavaScript — **no React, no Vite, no build step, no Node.js required.**
Every visual detail (layout, typography, colors, spacing, imagery,
responsiveness, hover states and interactions) has been preserved.

---

## 1. What's included

- Hand-written CSS (`assets/css/style.css`) that reproduces the original
  Tailwind design pixel-for-pixel: the navy / ivory / gold color palette,
  DM Sans + Space Grotesk fonts, spacing, radii, shadows and breakpoints.
- Vanilla JS (`assets/js/main.js`) that reproduces every original
  interaction: header scroll shadow, mobile menu, smooth-scroll,
  scroll-reveal animations, the count-up stats, the testimonials slider
  (autoplay + arrows + dots + pause-on-hover), the Facilities lightbox,
  the Gallery lightbox (both with keyboard/arrow/escape support), and the
  FAQ accordion.
- 14 homepage sections rendered as modular template-parts under
  `template-parts/front-page/`, assembled by `front-page.php` in the same
  order as the original `App.tsx`.
- Standard WordPress templates: `header.php`, `footer.php`, `page.php`,
  `single.php`, `archive.php`, `404.php`, `index.php`, `comments.php`.
- Four Custom Post Types — **Facilities**, **Testimonials**, **Gallery**,
  **FAQs** — each with the exact fields the original design used
  (image, category, quote, relationship, caption, question/answer).
- The **Blog** section uses native WordPress **Posts** — no CPT needed.
- A **Homepage Content** admin page where every text block, button label,
  link and image on the homepage can be edited — pre-filled with the
  original project's content so the site looks identical out of the box.
- Site-wide settings (phone, email, address, social links, header CTA
  buttons, footer tagline) live in the WordPress **Customizer**.
- Navigation uses a real WordPress Menu (**Appearance → Menus**), with a
  built-in fallback to the original menu if none is assigned yet.

Nothing was invented: every default value, image URL, testimonial, FAQ
answer and blog topic pre-filled in this theme is copied from the
original uploaded project's own data files. You're free to edit or
replace all of it.

---

## 2. Installing the theme

1. Zip the theme folder if it isn't already a `.zip` (make sure
   `style.css` sits at the top level of the zip, not inside an extra
   sub-folder).
2. In WordPress admin, go to **Appearance → Themes → Add New → Upload
   Theme**.
3. Choose the `.zip` file and click **Install Now**, then **Activate**.
4. Go to **Settings → Permalinks** and click **Save Changes** once (this
   registers the Facilities / Testimonials / Gallery / FAQ URL slugs).

That's it — the homepage will already show the original design and
content immediately after activation.

---

## 3. Editing content

### Homepage text, buttons and images
Go to **Homepage Content** in the left admin sidebar (near the top,
house icon). It's organised into the same 14 sections as the homepage
itself — Hero, Introduction, Stats, Why Trimurti, Academic Journey,
Military Training, Facilities, Sports, Founder, Testimonials, Gallery,
Blog, FAQ and Admissions CTA. Edit any field and click **Save Homepage
Content** at the bottom.

Images use the **Select from Media Library** button on each image
field — pick any image you've uploaded to WordPress. Until you select
one, the original design's image is shown automatically.

### Facilities, Testimonials, Gallery, FAQs
Each has its own menu in the sidebar:

- **Facilities** — Title = facility name, Featured Image = the photo,
  Facility Category (taxonomy) = e.g. Campus / Academics / Sports /
  Residential. The **Order** field (bottom-right of the edit screen)
  controls display order; the first one (Order = 0, or the lowest
  number) becomes the large feature tile.
- **Testimonials** — Title = person's name, main content editor = the
  quote, Featured Image = their photo, and the "Relationship to School"
  box on the right = e.g. "Parent of a Secondary student". **Order**
  controls slide sequence.
- **Gallery** — Title = caption, Featured Image = the photo, Gallery
  Category (taxonomy) = e.g. Training / Students / Sports / Campus /
  Events. **Order** controls display order (first = large feature tile).
- **FAQs** — Title = the question, main content editor = the answer.
  **Order** controls display order.

### Blog
Use the normal **Posts** menu. Give each post a Featured Image and an
Excerpt (or leave the excerpt blank — WordPress will auto-generate one)
and assign a Category; the homepage automatically shows your 3 most
recent posts, and `/blog`-style archives work through the standard
WordPress category/date archive pages.

### Navigation menu
Go to **Appearance → Menus**, create a menu, add your pages/links, and
assign it to the **Primary Menu (Header)** location. Until you do this,
the theme shows the original navigation links (Home, About Us,
Academics, Military Training, Facilities, Sports, Gallery, Blogs,
Contact) as smooth-scrolling in-page anchors, exactly like the original
one-page design.

### Site-wide settings
Go to **Appearance → Customize → Trimurti Site Settings** for phone
number, email, address, Google Maps link, social links, the header's
two CTA buttons ("Admissions" / "Book a Campus Visit"), and the footer
tagline/strapline.

### Site logo
**Appearance → Customize → Site Identity → Logo** to upload a logo image
(it replaces the shield icon in the header). Site title/tagline can also
be set there.

---

## 4. Notes for developers

- No build step: edit `assets/css/style.css` or `assets/js/main.js`
  directly and refresh — changes are live immediately.
- `functions.php` requires four files from `inc/`: `customizer.php`
  (site-wide settings), `cpt.php` (Custom Post Types & taxonomies),
  `meta-boxes.php` (the Testimonial relationship field), and
  `theme-options.php` (the Homepage Content page + its data model).
  `inc/template-tags.php` holds the inline icon set and small helpers.
- Homepage content is stored as one array option (`trimurti_home_content`)
  with dot-path access via `trimurti_home( 'hero.title' )` and image
  resolution via `trimurti_home_image( 'hero', 'trimurti-hero' )`.
  Defaults live in `trimurti_home_defaults()` inside
  `inc/theme-options.php` and mirror the original `homepageData.ts`.
- Custom image sizes are registered in `functions.php`
  (`trimurti-hero`, `trimurti-wide`, `trimurti-facility`,
  `trimurti-facility-feature`, `trimurti-gallery`, `trimurti-gallery-full`,
  `trimurti-portrait`, `trimurti-avatar`, `trimurti-blog-card`) — run a
  thumbnail regeneration plugin if you bulk-import images that predate
  these sizes.
- The theme is translation-ready (`load_theme_textdomain`, text domain
  `trimurti`) and uses semantic HTML5, `aria-*` attributes and focus
  states throughout for accessibility.

Enjoy the site!
### Automated validation and SEO compatibility

- GitHub Actions runs PHP syntax checks for every theme PHP file on PHP 7.4 and PHP 8.3 for pushes to `main` / `fix/**` branches and pull requests.
- The theme keeps WordPress core's document-title and canonical behavior. It intentionally does not print its own Open Graph, Twitter Card, canonical, or JSON-LD metadata: use one SEO plugin (or the site's existing SEO provider) as the single metadata owner to avoid duplicate tags and conflicting structured data.
- Before release, verify the active SEO plugin's page titles, descriptions, canonical URLs, social previews, schema output, XML sitemap, and robots directives on staging. These depend on the site's WordPress settings and installed plugins, so they cannot be certified from theme source alone.
- PHP lint is a syntax check, not a substitute for running the theme against the site's actual WordPress, PHP, Elementor, and plugin versions.
