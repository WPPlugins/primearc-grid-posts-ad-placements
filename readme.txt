=== PrimeArc Grid – Responsive Posts and Ad Placements ===
Contributors: primearctech
Requires at least: 6.4
Requires PHP: 8.0
Tested up to: 7.2
Stable tag: 2.2.13
License: GPL-2.0-or-later

Build responsive post grids with device-specific designs, dynamic ad placements, AdSense, Google Ad Manager and AJAX pagination.

== Description ==

PrimeArc Grid – Responsive Posts and Ad Placements by Prime Arc Tech. Responsive post grids, content filters, card styling, device-specific ad placements and pagination.

== Installation ==

Back up your database. For upgrades from the old Smart Post Grid directory, disable uninstall data removal in Settings, back up the database, deactivate the old plugin, then upload and activate the renamed plugin. Do not activate both versions. Remove the old directory via your hosting file manager after verification (do not run its uninstall routine). Create a grid in Post Grid & Ads and copy its shortcode. Use a Shortcode block, the native PrimeArc Grid block, or Elementor's Shortcode widget.

== Configuration ==

Set columns, rows, breakpoints and pagination independently for each device. Select post filters and card design. Create ads in Ad Manager, then assign them to rows. Test mode is the default. AdSense needs a publisher ID and numeric slot; GAM needs a full unit path and comma-separated sizes. Custom HTML is sanitized; scripts are not supported. One AdSense publisher per page. Configure consent and provider policies before enabling live ads. Admin preview never requests live ads.

Optional consent integration: define window.PrimeArcGridAdConsent(provider) before the frontend scripts execute; return true only when delivery is allowed. This is not a CMP. After consent changes, reload the page. Without this hook the existing live-ad setting controls delivery.

== Data and compatibility ==

Existing settings and shortcodes are retained. Deactivation preserves data. Uninstall preserves data by default; opt in to deletion in Settings. Export grids before deletion. Imports may require remapping ad and taxonomy IDs. Public REST access and JavaScript are required for responsive pagination. Numbered pagination supports URL history; append modes do not reconstruct accumulated pages. Elementor uses its Shortcode widget. Translation support is partial.

== Changelog ==

= 2.2.13 =
* Update WordPress compatibility metadata to 7.2; no functional changes.

= 2.2.12 =
* Prefix admin template variables, verify request nonces locally, and align admin action hooks.

= 2.2.11 =
* Use a native WordPress Dashicon for the admin menu to prevent oversized image overlap.

= 2.2.10 =
* Resize the WordPress admin menu icon to 20 by 20 pixels to prevent overlapping adjacent menu items.

= 2.2.9 =
* Review compliance: prefixed storage and code, legacy data migration, structured ad configuration and enqueued responsive CSS.

= 2.2.8 =
* Update WordPress compatibility metadata to 7.1; no functional changes.
= 2.2.7 =
* Add readme short description, use automatic translation loading and sanitize read-only admin navigation.
* Remove query-string save notice in favor of a per-user transient.
= 2.2.6 =
* Avoid global activation function redeclarations and report legacy plugin conflicts.
= 2.2.5 =
* Replace short echo tags, escape template output and align translation domain with directory slug.
= 2.2.4 =
* Update display name and supplied logo; retain plugin slug and compatibility identifiers.

= 2.2.3 =
* Adopt distinctive PrimeArc Grid plugin name and slug; preserve existing data and shortcode identifiers.

= 2.2.2 =
* Rename plugin, directory and text domain; add supplied PrimeArc Tech logo.
* Retain existing option keys, shortcode, REST namespace and Gutenberg block identifier.

= 2.2.1 =
* Synchronized hexadecimal inputs and copy controls for all admin color pickers.

= 2.2.0 =
* Refresh all admin screens, add top and bottom grid save actions and searchable grid and advertisement libraries.

= 2.0.5 =
* Fix live advertisement wrapper CSS cascade, borders, backgrounds and floating label spacing.

= 2.0.3 =
* Five selectable advertisement wrappers with admin preview.

= 2.0.2 =
* Fix admin checkbox styling and clarify saved advertisement mode.

= 2.0.0 =
Release candidate hardening: bounded JSON imports, optional uninstall cleanup, version tracking, REST no-store response, reduced repeated ad option reads, first-image loading, numbered-only history and optional consent callback.
= 1.7.0 =
Real-post preview, Gutenberg block, import/export, shortcode copying.
= 1.6.0 =
Device pagination modes, breakpoints, skeletons and request cancellation.
= 1.5.0 =
AdSense, GAM and safe HTML delivery.
= 1.4.0 =
Multiple device-specific ad placements.
= 1.3.0 =
Post filters and card design controls.
= 1.2.0 =
Frontend shortcode and REST rendering.

== Validation ==

PHP and JavaScript syntax checks are not live integration tests. Verify on staging with Astra, Gutenberg, Elementor, multiple grids, all pagination modes, consent and real ad accounts before production use.

== External services ==

When live advertisements are enabled, Google AdSense and Google Ad Manager may load scripts from pagead2.googlesyndication.com and securepubads.g.doubleclick.net and transmit visitor IP addresses, browser information and ad identifiers to Google to deliver advertisements. No Google account is required for grid-only use. Configure appropriate consent before enabling live delivery.

Google privacy policy: https://policies.google.com/privacy
Google terms: https://policies.google.com/terms
AdSense terms: https://www.google.com/adsense/new/localized-terms

== Source code ==

The PHP, CSS and JavaScript source is included in this package; no build step is required.

== Frequently Asked Questions ==

= Can I use my existing shortcode? =

Yes. Existing smart_post_grid shortcodes and blocks remain supported. The primearcgrid shortcode is also available.

= Can I paste a Google ad snippet? =

Yes. Supported single-slot snippets are parsed into structured settings; the original script is not saved or executed. Edit the resulting provider settings directly.
