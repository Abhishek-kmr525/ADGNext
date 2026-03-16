# ADGNext Website to WordPress Theme - PM Plan (Week Delivery)

## 1) Scope from Content Document

Source reviewed: `ADGNext_Website_Content.docx` and `ADGNext_Website_Content.docx.pdf`

### A. Core static pages (9)
1. Home (`/`)
2. Product (`/product`)
3. Modules index (`/modules`)
4. Industries (`/industries`)
5. Why ADGNext (`/why-adgnext`)
6. Pricing (`/pricing`)
7. Blog listing (`/blog`)
8. About (`/about`)
9. Contact / Demo (`/contact`)

### B. Module detail pages (8)
1. Finance (`/modules/finance`)
2. HR & Payroll (`/modules/hr-payroll`)
3. Supply Chain (`/modules/supply-chain`)
4. Manufacturing (`/modules/manufacturing`)
5. Projects (`/modules/projects`)
6. CRM (`/modules/crm`)
7. BI (`/modules/bi`)
8. Assets (`/modules/assets`)

### C. Additional required pages/templates
1. Resources (`/resources`)
2. Privacy Policy (`/privacy-policy`)
3. Terms of Service (`/terms-of-service`)
4. Blog detail template (`/blog/[slug]`)
5. Industry detail template (`/industries/[slug]`)

## 2) Page Count Summary

- Total route targets in scope: **22**
  - 17 fixed routes (including Home)
  - 2 dynamic templates
  - 3 policy/resource pages

## 3) Delivery This Week (Execution Plan)

### Day 1 (Today): Discovery + Theme Architecture
- Freeze final page inventory and URLs.
- Map each current HTML file to WordPress template strategy.
- Create WordPress theme scaffold:
  - `style.css`, `functions.php`, `index.php`
  - `header.php`, `footer.php`
  - `front-page.php`, `page.php`, `single.php`, `archive.php`, `404.php`
- Register menus, widget areas, reusable blocks pattern folder.

### Day 2: Static Page Conversion
- Convert core pages into WordPress templates/blocks:
  - Home, Product, Why ADGNext, Pricing, About, Contact
- Global components:
  - Header, Footer, CTA bands, form styles, buttons, cards
- Make all sections editable with Gutenberg blocks/ACF fields.

### Day 3: Listing + Template Systems
- Build Modules index + module detail template (single reusable template for 8 module pages).
- Build Industries listing + industry detail template.
- Build Blog listing + single blog template + Resources page.

### Day 4: QA + Performance + Responsive
- Cross-device responsive QA.
- Browser QA (Chrome, Safari, Edge).
- Form validation and lead-capture flow tests.
- Performance pass (images, CSS/JS minification, lazy loading).
- SEO basics (meta title/description, heading structure, schema baseline).

### Day 5: UAT + Deploy
- Client demo walkthrough.
- UAT bug fixes.
- Final deployment to target WordPress environment.
- Hand-off docs:
  - page editing guide
  - block usage guide
  - rollback and backup notes

## 4) Trello Board Blueprint

### Lists
1. Backlog
2. This Week
3. In Progress
4. Review / QA
5. Blocked
6. Done

### Initial cards
1. Finalize sitemap and URL map (22 routes)
2. Theme scaffold + base WP files
3. Global header/footer conversion
4. Home page conversion
5. Product page conversion
6. Modules index + module template
7. Industries index + template
8. Pricing page conversion
9. About + Contact page conversion
10. Blog listing + blog single template
11. Resources + policy pages
12. Gutenberg/ACF editable fields setup
13. QA (responsive + browsers + forms)
14. Performance optimization
15. UAT fixes + production deploy

## 5) Risks to Control

1. Template mismatch between HTML and Gutenberg block behavior
2. Delays in content approvals for policy/resources/blog seed content
3. Hosting/plugin constraints (ACF Pro, caching, forms plugin compatibility)
4. Final QA time compression near deadline

## 6) Immediate Next PM Actions

1. Confirm whether module/industry detail pages are true dynamic CPT templates or individual static pages.
2. Confirm plugin stack (ACF Pro, SEO plugin, form plugin, cache plugin).
3. Create Trello board and assign owners with due dates for this week.
