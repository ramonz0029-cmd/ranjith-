# PERIGEE — WordPress Block Theme (openlanding-perigee)

- **Industry:** Astrophysics & Deep Space Telemetry
- **Live Reference:** https://www.openlanding.page/templates/perigee
- **Theme Slug / Text Domain:** `openlanding-perigee`
- **License:** MIT (https://opensource.org/licenses/MIT)

## 1. Upload & Activate as a WordPress Block Theme (WordPress 6.6+)

1. In WordPress Admin, open **Appearance > Themes > Add New Theme > Upload Theme**.
2. Upload this `.zip` archive (`openlanding-perigee.zip`) and click **Install Now**, then **Activate**.
3. Open **Appearance > Editor** (Site Editor) to customize `theme.json` v3 global colors, fonts, spacing, and each `patterns/section-*.php` block pattern.

## 2. Import the Bundled Elementor Template JSON

This package also includes `elementor/perigee-elementor.json` (Elementor `0.4` Flexbox Container schema):

1. Open **Templates > Saved Templates > Import Templates** in WordPress Admin.
2. Upload `elementor/perigee-elementor.json`.
3. Edit a page with Elementor, set **Page Layout** to `elementor_canvas`, and insert the imported template from **My Templates**.

## 3. WordPress MCP Adapter Workflow

Connect **OpenLanding MCP** alongside **`WordPress/mcp-adapter`** to inspect tokens and sections programmatically:
- `get_wordpress_manifest({ slug: "perigee" })`
- `get_wordpress_section({ slug: "perigee", sectionId: "section-1" })`
- `get_elementor_template({ slug: "perigee" })`
