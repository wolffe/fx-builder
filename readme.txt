=== FX Builder ===
Contributors: butterflymedia
Donate link: https://buymeacoffee.com/wolffe
Tags: page builder, drag, drop, sortable, columns
Requires at least: 6.2
Requires CP: 2.5
Tested up to: 2.7.4
Requires PHP: 7.4
Stable tag: 1.7.8
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A simple page builder plugin. The one you can actually use.

== Description ==

**FX Builder** is a page builder plugin that provides visual columns in the post editor without using shortcodes. From the settings page, you can enable it for posts, pages, and custom post types.

Find more tools at [ClassicPress Plugins](https://getbutterfly.com/classicpress-plugins/).

== Changelog ==

= 1.7.8 =
* Fix backslashes being removed from the content and the Custom CSS on every save, and when a revision is restored
* Fix the content of password-protected posts being shown before the password is entered

= 1.7.7 =
* Confirm compatibility with ClassicPress 2.7.4 and PHP 8.6 (the PHP 7.4 minimum is unchanged)
* Fix Custom CSS being HTML-escaped on output, which broke child selectors (`.a > .b`) and quoted values
* Fix wpautop staying disabled for later posts in a loop after an FX Builder post was rendered
* Fix an active builder post with no rows returning an empty value from the_content instead of the post content
* Fix column gaps saved without a unit producing invalid CSS (the unit now defaults to px)
* Fix the line-height TinyMCE plugin URL being hard-coded to the `fx-builder` folder name
* Fix release archives including `.github` and `.gitignore` (the Git attributes file was misnamed)
* Remove every plugin option on uninstall (breakpoints, fonts, API key, output cleanup)
* Skip revision rows in the save handlers and check the user's capability on the Tools import endpoint
* Load the admin stylesheet and web fonts only on the editor and FX Builder screens instead of every admin page
* Remove the unused Theme setting, the unused `content_raw()` helper, the legacy font-provider cleanup and the duplicated post-type lookup
* Fill rows saved by older versions with defaults before rendering

= 1.7.6 =
* Confirm compatibility with ClassicPress 2.7.3.

= 1.7.5 =
* Confirm compatibility with ClassicPress 2.7.2.
* Add links to ClassicPress Plugins and the donation page.
* Standardize the installable plugin ZIP included with each GitHub release.

= 1.7.4 =
* Add Modules settings tab with optional bundled modules (disabled by default)
* Add FX Builder Image Controls module: TinyMCE modal for image border radius, padding, margin, loading, and fetchpriority
* Add row option to remove bottom spacing
* Fix line height applying to inner span instead of the paragraph
* Add column background in the editor preview so iframe text is readable on transparent or dark rows
* Improve iframe appearance inside columns

= 1.7.3 =
* Add fullwidth row option to keep nested content at page width (background only stretches edge to edge)
* Add Stretch vertical align option for equal-height columns
* Move column vertical align from inline styles to CSS classes (fxb-col-align-*)
* Widen row settings modal to 600px
* Centralize row layout definitions; reduce duplicated meta loading and content traversal code
* Skip re-sanitizing stored builder meta on front-end reads (sanitize on save and admin bootstrap only)
* Build post_content from sanitized save data without a database round-trip
* Include custom CSS disable flag in post revisions
* Remove dead code (unused nonces, AJAX export endpoint, legacy CSS/JS)
* Fix akar-icons stylesheet path
* Fix fatal error from duplicate content_raw() method

= 1.7.2 =
* Remove custom updater
* Fix admin UI stylesheet being enqueued on the front-end

= 1.7.1 =
* Add background image option to rows
* Fix empty paragraphs when using FX Shortcodes
* Preserve row/item data when deactivating FX Builder, restoring layout on reactivation

= 1.7.0 =
* Fix font dropdown not saving content due to tail.select library conflict
* Add aspect ratio support to shortcode attributes
* Add tail.select library for Google Fonts and Bunny Fonts selectors
* Modernize code and speed up routines
* Update and consolidate brand colours; replace dynamic admin colour variable with CSS custom property (--fxb-accent-color)
* Move [cover] and [sticky] shortcodes to the dedicated FX Shortcodes plugin (https://getbutterfly.com/classicpress-plugins/fx-shortcodes/). [sticky] continues to work as before via FX Shortcodes' back-compat shortcode; [cover] should be migrated to the [element type="cover"] form (parameters: image -> background, overlay-color -> overlay, text-color -> text, valign -> vertical-align, fullscreen="1" -> width="full")
* Remove [buttons]/[button] shortcodes; use FX Shortcodes' [element type="button"] instead
* Remove global_admin_color() function and $fxb_admin_color global variable

= 1.6.0 =
* Switch front-end layout from Flexbox to CSS Grid for more reliable column sizing and no 50% wrap issues
* Add Design tab with Responsive Breakpoints (Small/Medium/Large), range sliders, and linked behavior so Small < Medium < Large
* Add "Frequently used widths" reference list (480, 768, 1024, 1280, 1920 px) in Design tab
* Add FX Builder column to post list screen (Posts, Pages, and other supported post types) to show which items use FX Builder
* Add Update URI plugin header for ClassicPress and custom updaters
* Normalize update API response: set requires_cp from requires when missing for ClassicPress compatibility
* Fix Tools and Custom CSS modals: Cancel button now closes the modal

= 1.5.1 =
* Fix fonts being enqueued even when no fonts are selected
* Fix row and column dragging issues with Sortable.js (invalid selector error)
* Add overflow: hidden to fixed height rows to prevent content overflow
* Add Cancel button to Edit Content and Row Settings modals for better user control
* Enqueue Akar icons in admin interface

= 1.5.0 =
* Fix modal content scrolling when settings exceed modal height
* Remove jQuery dependency (replace with vanilla JavaScript for better performance)
* Add new Cover shortcode for creating hero sections with background images, overlays, and customizable styling
* Add new Buttons shortcode for creating styled button groups with customizable colors, borders, and alignment
* Add row background color setting in Row Settings modal
* Add column padding setting in Row Settings modal (useful for boxed content)
* Add contextual help tooltips for all Row Settings fields
* Change modal close button text from "Apply" to "Close" for better clarity
* Remove redundant content processing
* Update JavaScript to modern syntax and best practices

= 1.4.4 =
* Fix compatibility issue with PHP 8.5 (props @xxsimoxx)

= 1.4.3 =
* Add section duplication feature
* Improve outer section inserter
* Remove rogue console.log

= 1.4.2 =
* Fix undefined array key "row_html_height_unit"
* Fix SCF/ACF outline overlapping the FX column wrapper
* Convert FX switcher to vanilla JavaScript (from jQuery)

= 1.4.1 =
* Fix bottom column selector being displayed as block instead of Flex

= 1.4.0 =
* Fix unescaped variable
* Fix typo in readme.txt
* Add new Settings and Typography options panel
* Add Google fonts and Bunny fonts functionality to TinyMCE's `fontformats` array
* Add translatable strings to the Settings page
* Add admin stylesheet
* Update readme.md with helpful links and a short description
* Update ZIP release workflow
* Switch more elements from floats to Flex CSS
* Replace deprecated "resize" function with "resize" event
* Clean up old settings panel (alpha)
* Remove unused filter
* Remove tabbing capability in textarea element

= 1.3.1 =
* Add line height controls
* Add column vertical alignment
* Add 5-column layout
* Add section height controls to create spacers
* Various UI improvements

= 1.3.0 =
* Remove jQuery UI Sortable dependency and replace with SortableJS
* Remove old, unused files
* Update plugin branding to be consistent with "FX Builder"

= 1.2.3 =
* Fix author link
* Add system fonts to TinyMCE

= 1.2.2 =
* Fix undefined variable
* Add image styling to wraps to make sure images are not wider than content
* Remove "Wide" content width, as it's not relevant, and can be added as a class

= 1.2.1 =
* Add font size presets, custom font size and font weigh to TinyMCE
* Clean up row and item templates
* Clean up front-end styles
* Clean up readme.txt

= 1.2.0 =
* First public release for ClassicPress

= 1.0.2 - 13 Ags 2017 =
* Fix bug: WP 4.8 compat (thanks to nick6352683)

= 1.0.1 - 06 Jan 2017 =
* Fix bug: wp preview remove FX Builder data
* Fix CSS Bug: Tools & CSS button position
* Store _fxb_active in revisions
* Hide "Preview Changes" button in "Publish" meta box when FX Builder is active
* Fix "save_post" hook to fix fatal error bug

= 1.0.0 - 09 Dec 2016 =
* First stable Release

= 1.0.0.beta - 12 Oct 2016 =
* Browser compatibility (Tested with: Firefox, Chrome, IE11, Edge, Android Phone, Tablet)
* Use Admin Color
* UI and UX Improvement
* RTL Support
* Use HTML Class for Front End Output + Update Front CSS

= 1.0.0.alpha3 - 29 Sep 2016 =
* Revision: Revert to Revision now also revert to FX Builder data
* Remove disable editor feature. Simpler Settings
* Change settings option name. You need to re-configure settings
* Page is enabled by default
* Introduce Tools: Export / Import FX Builder data
* Auto focus to editor when open editor modal
* Fix Custom CSS textarea line break
* Fix several small-screen accessibility issue in modal box

= 1.0.0.alpha2 - 23 Sep 2016 =
* Add row with thumbnail for each layoout
* Welcome notice with link to admin page
* Improve overall builder design
* Fix overflow in editor modal
* Add post class "fx-builder-entry" when active
* Reset undo in editor modal
* Custom CSS for each posts
* Other small fixes and improvements

= 1.0.0.alpha - 21 Sep 2016 =
* Initial alpha release
