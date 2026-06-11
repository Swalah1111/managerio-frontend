# G82K Storefront Child Theme - Handover

This theme provides a clean, ultra-premium solution for the G82K automotive ecommerce website, replacing the previous "patch" plugins with a proper theme layer.

## Deliverable
- **File**: `g82k-theme-v1.zip`
- **Base Theme**: Storefront (Must be installed)

## Installation Instructions
1. **Upload Theme**: In WordPress Admin, go to **Appearance > Themes > Add New > Upload Theme**. Select `g82k-theme-v1.zip` and install.
2. **Activate**: Activate the **G82K Storefront Child** theme.
3. **Deactivate Patch Plugins**: Once the theme is active, you can safely deactivate and delete the following plugins:
   - G82K Bootstrap Flat
   - G82K Design Polish
   - G82K Visual Fix
   - G82K Ultra Premium Fix
4. **Clear Cache**: Clear the LiteSpeed Cache to ensure all new styles are loaded.

## Changes & Improvements
- **Premium Aesthetic**: Implemented a dark, technology-focused visual style inspired by high-end automotive brands.
- **Clean Header**: Created a compact, sticky header with a utility bar, integrated search, and AJAX-ready cart.
- **Homepage Template**: Built a dedicated `front-page.php` template that includes:
  - Ultra-premium hero section with clear CTA.
  - "Shop by Specialist Category" grid.
  - "Find the right part" compatibility help section.
  - Featured product section (ready for published products).
- **WooCommerce Styling**: Custom-styled the Shop, Product, Cart, Checkout, and Account pages to match the brand identity.
- **Mobile Responsive**: Fully optimized for mobile, tablet, and desktop views.
- **Draft Product Safety**: All 145 imported products are preserved as drafts. The "Add to Cart" text has been changed to "View Details" to encourage review before purchase.

## Next Steps for G82K
1. **Payments**: Configure payment gateways (e.g., Stripe, PayPal) in WooCommerce settings.
2. **Shipping & Tax**: Set up shipping zones and tax rates based on your business location.
3. **Product Review**:
   - Verify prices and stock levels for the 145 draft products.
   - Add high-quality images where missing.
   - Assign "Featured" status to products you want to highlight on the homepage.
4. **Publishing**: Change product status from "Draft" to "Publish" when ready for sale.
5. **SEO**: Install an SEO plugin (like Yoast or RankMath) to optimize product titles and meta descriptions for automotive locksmith keywords.
6. **Redirects**: If you have old URLs from a previous site, ensure 301 redirects are configured to maintain SEO value.
7. **Logo/Favicon**: Upload the official G82K logo and favicon via **Appearance > Customize > Site Identity**.
