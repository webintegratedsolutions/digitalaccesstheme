# digitalaccesstheme
Highly Accessible Fully Responsive WordPress Theme

# DigitalAccessTheme - Accessible WordPress Theme for Digital Access Hub

![WCAG 2.1 Accessibility Standards Guide](https://louisvillegeek.com/wp-content/uploads/2025/05/wcag-21-web-accessibility-standards-guide.jpg)

A modern, highly accessible WordPress theme designed specifically for **Digital Access Hub** – a research and information organization focused on digital accessibility compliance (ADA, WCAG, AODA, Section 508, and more in North America).

This theme prioritizes WCAG 2.1 AA compliance out of the box, with features like:
- Semantic HTML and ARIA landmarks
- Keyboard navigation support
- Visible focus indicators
- Skip-to-content link
- High-contrast ready styles
- Responsive design for all devices

## Features

- Clean, professional blue-accented design suitable for informational/research sites
- Built-in support for Chart.js (for rendering accessibility stats and trends)
- Full menu support with accessibility-ready navigation
- Simple template hierarchy: `header.php`, `footer.php`, `page.php`, `index.php`, `single.php`
- Enqueued styles and scripts properly
- Ready for content import (see below)

## Installation Instructions

1. **Download and Create the Theme Folder**
   - Create a folder named `digitalaccesstheme` on your computer.
   - Inside it, create the following files with the exact code provided:
     - `style.css`
     - `functions.php`
     - `header.php`
     - `footer.php`
     - `page.php`
     - `index.php`
     - `single.php`
   - Zip the entire `digitalaccesstheme` folder into `digitalaccesstheme.zip`.

2. **Upload to WordPress**
   - Log in to your WordPress dashboard.
   - Go to **Appearance > Themes > Add New > Upload Theme**.
   - Upload `digitalaccesstheme.zip` and activate the theme.

3. **Import Content**
   - Save the provided XML content as `digital-access-hub-import.xml`.
   - Go to **Tools > Import > WordPress** (install the importer if needed).
   - Upload the XML file.
   - Assign posts to your admin user.
   - All pages (Home, About Us, Laws & Regulations, etc.) and a sample blog post will be imported.

4. **Post-Import Setup**
   - Go to **Settings > Reading**:
     - Set "Your homepage displays" to "A static page".
     - Select "Home" as the Homepage.
     - Optionally create a new page called "Blog" and set it as the Posts page.
   - Go to **Appearance > Menus**:
     - Create a new menu with all imported pages.
     - Assign it to the "Primary Menu" location.
   - Update image placeholders:
     - In each page (edit via Pages), replace `placeholder-*.jpg` with actual image URLs from your Media Library.
     - Recommended royalty-free images for placeholders:

5. **Enhance Functionality (Recommended Plugins)**
   - **Contact Form 7** or **WPForms**: For a functional contact form on the Contact page.
   - **Yoast SEO** or **Rank Math**: For better SEO.
   - **One Click Accessibility**: For additional toolbar features (optional).

## Visual Previews & Inspiration

Here are examples of accessible design elements and lawsuit trends that align with the site's content:

## Customization Tips

- Change colors in `style.css` (edit `--primary-color` for accents).
- Add more styles for tables, buttons, or sections as needed.
- For charts: Edit the inline `<script>` blocks in pages (uses Chart.js).
- Test accessibility with tools like WAVE or axe DevTools.

## License

GNU General Public License v2 or later. Feel free to modify and use for your projects.

Built with ❤️ for digital inclusion – January 2026

If you need help or further customizations, feel free to ask!
