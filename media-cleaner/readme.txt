=== Media Cleaner: Delete Unused Images & Clean Your Media Library ===
Contributors: TigrouMeow
Tags: clean, images, media, media library, unused images
Donate link: https://www.patreon.com/meowapps
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 7.5.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find and delete unused images and media files, fix broken entries, with a trash to undo anything. A lighter, faster WordPress! 💕

== Description ==

Media Cleaner is a powerful plugin that helps you clean up your WordPress media library by deleting unused media entries and files, as well as fixing broken entries. With an internal trash feature, you can remove unused images and media without worry: preview and confirm changes before permanently deleting anything. Plus, Media Cleaner uses smart analysis to ensure compatibility with specific plugins and themes. 

Use it alongside [Database Cleaner](https://wordpress.org/plugins/database-cleaner/) for the ultimate clean-up experience.

Media Cleaner is like a ninja assassin for your Media Library - it'll stealthily take out all the unnecessary media and broken entries that are cluttering up the place. Just make sure you have a **solid backup plan** in place before you let this bad boy loose. 

To learn more about compatibility, features, and the Pro version, check out the [tutorial](https://meowapps.com/media-cleaner/tutorial/) on the [official website](https://meowapps.com/media-cleaner/).

[youtube https://www.youtube.com/watch?v=N3s5U7A5KtU]

=== AI ASSISTANTS (MCP) ===

Media Cleaner can be driven by an AI assistant, through the MCP server of [AI Engine](https://wordpress.org/plugins/ai-engine/). Enable MCP in the Media Cleaner settings, and your assistant (Claude, ChatGPT, and the others) is able to run a scan, read the results, explain why a media was reported, ignore the false positives, and clean up. It is not a black box: the tools tell the assistant which builders and plugins are supported on your site, which ones are not, and what the scan cannot see, so it can warn you and check the doubtful cases instead of trusting the results blindly. Deleted files still go to the trash, and a permanent deletion always requires your explicit confirmation.

=== COMPATIBILITY ===

This plugin is compatible with all media types, including retina and WebP versions. It has been tested on a wide range of WordPress versions, including the latest version with Gutenberg, as well as on various themes with a large community of users. It also supports WooCommerce. For users with more complex plugins for handling website content, the Pro version may be necessary for optimal compatibility. We are constantly working to increase compatibility with other plugins.

=== PRO VERSION ===

[Media Cleaner Pro](https://meowapps.com/media-cleaner/) adds extra features to the free version of Media Cleaner:

* Filesystem Analysis: Scans your physical /uploads directory and matches it against the Media Library.
* Similar Images: The Duplicates scan also lets you compare and clean images that look alike without being the same file (resized, cropped or re-saved). The free version counts them.
* Extra support for complex plugins, such as ACF, Metabox, Divi Builder, Fusion Builder (Avada), WPBakery Page Builder, Visual Composer, Elementor, Beaver Builder, Brizy Builder, Oxygen Builder, Slider Revolution, Justified Image Grid, Avia Framework, and many more!
* WP-CLI support: Allows you to run the plugin at a higher speed or automatically with direct server access (via SSH).

== Installation ==

1. Upload the plugin to WordPress.
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Meow Apps -> Cleaner in the sidebar and check the appropriate options.
4. Go to Media -> Cleaner.

== Screenshots ==

1. After a scan, Media Cleaner lists the media your content doesn't use, with a preview, the reason it was flagged and its size.
2. The References tab shows where each file is used, so you can see why it was kept.
3. Deleted files go to a trash first. Recover them in one click, or empty the trash when you're sure.
4. Parsers teach Media Cleaner how plugins like Yoast SEO, MetaSlider and Meow Gallery store their media.
5. Files you want to keep can be ignored, so they never come back in the results.

== Changelog ==

= 7.5.0 (2027/01/01) =
* Add: Support for A WP Life galleries (thanks Jim), Envira Gallery (thanks Sheryl) and Formidable Forms (thanks Marla), including their files in the uploads scan.
* Add: Search now also finds media by title.
* Update: The AVIF and WebP copies made by Modern Image Formats and the favicons of RealFaviconGenerator are now kept (thanks Jörg).
* Update: Recover All and Empty Trash are hidden during a search, and Trash All now always warns when it covers a large share of the library.
* Fix: Export Results, Scan Details, the folder picker and the Storage tab now work on sites with plain addresses (?p=1).

= 7.4.2 (2026/12/29) =
* Add: Parsers: ProfilePress (user avatars, default avatar, form uploads, covers), PublishPress Authors, and LoginPress.
* Add: Files linked from any navigation menu are now detected as used, not only with Max Mega Menu.
* Update: Dashboard: shows "media to check" when Images Only or Attached Images narrows the scan, and clearer empty search wording.
* Update: Deep Check banner can show only the files it marked in To Review, and its count no longer follows the search.
* Update: Removed the last mentions of the Live Site Scan.
* Fix: Uploads scan: AVIF copies are kept like the WebP ones, and themes can use the wpmc_excluded_dirs filter (thanks Jörg).
* Fix: Layout: Deep Check buttons wrap on narrow windows, and the Title & Path column is no longer squashed on narrow windows or in the trash.

= 7.4.1 (2026/12/15) =
* Add: Deep Check: an optional second pass that reads the database as plain text for mentions of files in To Review, tags them as possibly used, adds Trash Unmarked, and saves a report for support.
* Add: Storage is now a tab of the Media Cleaner page, showing what the site weighs, its largest entries, and recommendations as cards.
* Update: Dashboard is now a tab with a new look: a scan box showing what is being checked, live counters, an activity wave, loading placeholders, and Expert Mode steps next to the scan.
* Update: Scan button is smaller and opens into a Scan or Resume pill; a finished scan no longer opens a dialog, and scan details replace the results.
* Update: A paused scan locks the scan method until it is resumed, started over or discarded.
* Update: Settings now holds Advanced and a new Logs section, and Dashboard and Settings are back in the header.
* Update: Stats wave mixes blue and orange dots in proportion to the files to review; rows can be selected by clicking them and the large-share warning can be dismissed.
* Update: Buttons say Trash instead of Delete, unless Skip Trash is on.
* Update: The uploads folder scan skips protected download folders (EDD, Download Monitor, and any folder closed to the web).
* Fix: Scan: shortcodes now render against the post being analyzed, so a [gallery] without ids no longer counts every unattached image as used; dashboard and WP-CLI results match.
* Fix: Deep Check refuses to start without enough memory, stops with a clear message on a row too large to read, and warns when the database size is unknown.
* Fix: Dashboard: narrow window layout, empty toolbar hidden during a scan, Discard no longer locks the method when the scan was cancelled elsewhere, links open a tab the user can see, and the wave pauses on hidden tabs.
* Fix: Meow Apps tile no longer says No scan yet next to older results, the dashboard stopped repeating whose results are shown, the empty state opens Database Cleaner when installed, and Storage reports a failed load.

= 7.4.0 (2026/12/12) =
* Add: Impreza support, images set in Additional Settings are detected as used.
* Update: Divi parser now reads all potential URLs instead of hardcoded meta keys, and detects images used in CSS.
* Update: Items per page can go above 100, and the selector moved to the top right of the table.
* Update: Clearer wording and logs when a batch completes.
* Fix: Bricks: images used only in a draft or a site version are detected as used.
* Fix: Yoast: improved detection of referenced images.
* Fix: Media types now include webm, and URLs found in CSS are registered as references.
* Fix: A leftover file in the trash no longer blocks cleanup of a missing size, and changed-since-scan errors now show the file name.
* Fix: Searching references now matches the file name for references stored by ID.

= 7.3.9 (2026/12/07) =
* Add: Scan: shortcodes that crash while rendering are now counted per run and shown as a warning on the dashboard and in the MCP results, instead of failing the scan.
* Update: Dashboard: the header buttons are back to the shared Meow Apps order.
* Fix: Scan: a scan-once parser running out of time over a large table now pauses and resumes from its last checkpoint instead of failing.
* Fix: Parsers: MetaSlider images detected as used, Elementor icon attachments, ACF aspect ratio crop URLs, and Newsletter originals kept at the uploads root.
* Fix: Clearer logs when the database schema is wrong.

= 7.3.8 (2026/11/22) =
* Add: References: the Origin Type column can now be filtered server-side, across every page of the results.
* Add: Newsletter: images used in the emails are detected as used, both the plugin's thumbnails and the Media Library originals they were resized from.
* Add: WooCommerce: attribute swatch images (on attribute terms and per product) and Composite Products component images are detected as used.
* Add: BeBuilder: the parser also reads mfn-page-items-seo and the legacy mfn-page-items, not only mfn-page-object.
* Add: WPBakery: additional background image keys are detected as used.
* Update: Header: Dashboard and Settings (now labelled) sit together on the right, with Storage and Tutorial first.
* Update: Scan Details stays compact while the scanner runs, collapses after a successful scan, and can be collapsed or expanded by hand.
* Update: Repair Mode now only applies to the Filesystem scan, so it no longer shows a Repair column under the other scan methods.
* Fix: Switching the scan type no longer snaps back to the previous one; settings saves now send only the option that changed.
* Fix: The wpmc_allow_usage filter alone is now enough to run a scan from the dashboard.
* 🎵 Discuss with others about Media Cleaner on [the Discord](https://discord.gg/bHDGh38).
* 🌴 Keep us motivated with [a little review here](https://wordpress.org/support/plugin/media-cleaner/reviews/). Thank you!
* 🥰 If you want to help us, check our [Patreon](https://www.patreon.com/meowapps). Thank you!

= 7.3.7 (2026/11/10) =
* Add: Duplicates Scan is now available in the free version, with similarity detection remaining a Pro feature.
* Update: Reworked the duplicates compare modal.
* Update: Reworked the select sizes modal and clarified its wording to avoid misunderstandings.
* Update: Synced the Meow Apps common library.

= 7.3.6 (2026/11/03) =
* Add: Duplicate scan now finds visually similar images using perceptual hashing (dHash), with a sensitivity setting.
* Add: Comparison tool to view duplicates side by side before deleting them.
* Add: Support for BeBuilder.
* Update: Error modals now include a link to the related documentation.

= 7.3.5 (2026/10/30) =
* Add: Storage page showing where the site's space goes and what can be cleaned.
* Add: Parser for Eventin.
* Add: The free version now shows how many files in the uploads folder are not in the Media Library.
* Add: Warning when a scan lists a large share of the Media Library, and one extra confirmation before Delete All.
* Add: Option to list the original files kept next to scaled images.
* Update: Optimize Thumbnails now keeps the sizes your theme or plugins still register.
* Update: The header shows the installed version, and how to update or renew when a newer one is available.
* Update: Settings is now the wrench at the end of the header.
* Update: Meow Apps → Media Cleaner now opens the Dashboard, and the Storage page has a proper title.
* Update: Tidied the advanced tools, Reset Options now asks for confirmation, and results coming from another scan method are clearer.
* Fix: Cleaning a media entry no longer moves or deletes files that another attachment still uses.
* Fix: Invalid URLs and unclean text no longer block the whole scan.

= 7.3.4 (2026/10/24) =
* Add: Divi 4 parser now detects testimonial portrait images.
* Update: The scan's Finished dialog names the page builders only Pro can read, and clicking a locked scan method explains what Pro would do.
* Update: The Ignore button is now disabled instead of hidden when cleanup is not allowed.
* Update: Pro badges now link to the Media Cleaner page, and a Pro install that is not activated yet is shown as Pro.
* Update: Clearer License tab that explains Pro to free users and invites Pro buyers to activate.
* Fix: Old scans are now fully cleaned up, so the database tables no longer grow with every scan.

= 7.3.3 (2026/10/20) =
* Fix: Images set in the Customizer are now detected in every theme's settings, so they are no longer flagged as unused.
* Fix: Scans now run on SQLite installs such as WordPress Playground and Studio, and recovering a file no longer relies on MySQL-only SQL.
* Fix: Closing a dropdown no longer drops the dashboard's colors.

= 7.3.2 (2026/10/19) =
* Update: Scans now run many times faster by processing several batches per request.
* Update: Reworded the buffer settings and the overload hint, since a request now covers several batches instead of one.
* Update: The dashboard is calmer for first-time users.
* Update: The free version now names the page builders it cannot read and points to Pro.
* Update: The Free badge and logo in the plugin header now link to the Pro page.
* Update: Expired licenses now get a grace period with retries, license keys are normalized, and an Activate License notice was added.
* Update: Pro links inside Media Cleaner now indicate where they were clicked from.
* Fix: Start Over now works after an interrupted scan.
* Fix: Scans are no longer interrupted when something triggers a redirect.
* Fix: Results from a scan made with the free version no longer unlock deletions after switching to Pro.

= 7.3.1 (2026/10/10) =
* Add: A Scan button directly in the notice shown when deleting requires a new scan.
* Add: Hook tracing and reporting to analyze performance during long cleanup requests.
* Update: Scan error messages are clearer and suggest using smaller buffers and a delay when the server times out.
* Fix: Trash deletion now uses your file buffer setting instead of a placeholder value.
* Fix: Timeouts during a scan are now handled by the scanner itself instead of surfacing as raw errors.

= 7.3.0 (2026/10/03) =
* Update: Debug logs are now enabled by default; existing settings are kept.
* Update: Scans now skip the CSS posts generated by Jetpack Boost.
* Update: The time allowed per item now comes from PHP's own execution limit instead of a fixed 24 second budget.
* Fix: Cleanup and trash recovery no longer fail when the host alters file details, such as size or modification time, on its own.

= 7.2.9 (2026/09/26) =
* Add: Live Logs panel on the scan dashboard showing scan, trash and delete activity in real time.
* Add: Detailed timing and error tracking for the deletion process.
* Add: Log history linked to the support ID in the Support Bundles section.
* Update: Multilingual references are now resolved in their own scan step instead of during the references extraction.
* Update: Failed items during deletion are now grouped in a single summary instead of opening an error modal right away.
* Update: The license screen now explains the exact reason a license check failed.
* Fix: A server that cannot reach the license server no longer freezes the admin for minutes.
* Fix: Temporary errors while processing a media file no longer cause an endless retry loop.
* Fix: Attachment lookup for multilingual references is faster on large sites.
* Fix: SiteOrigin Page Builder parser no longer registers the same reference several times.
* Fix: Meta Box parser now collects term meta in the scan once step using the paged parser.

= 7.2.8 (2026/09/14) =
* Fix: Resolved a PHP warning that could appear during scans.
* 🎵 Discuss with others about Media Cleaner on [the Discord](https://discord.gg/bHDGh38).
* 🌴 Keep us motivated with [a little review here](https://wordpress.org/support/plugin/media-cleaner/reviews/). Thank you!
* 🥰 If you want to help us, check our [Patreon](https://www.patreon.com/meowapps). Thank you!

= 7.2.7 (2026/09/07) =
* Add: "Inspect" button for duplicates to compare and resolve issues from a unified view.
* Add: Unlock Scan maintenance tool.
* Add: Soliloquy parser.
* Fix: Duplicates scan skips unreadable files instead of stopping, and duplicates are no longer protected from checks.
* Fix: Loading bar now completes on each batch.
* Fix: Force Clean Trash handles the trash inventory and checks both physical and database leftovers.
* Update: SiteOrigin parser supports the gallery widget and extracts HTML content.
* Update: Divi parser handles base64-encoded JSON references.

= 7.2.6 (2026/08/17) =
* Add: Support for SiteOrigin Page Builder.
* Add: Auto Buffer helper that sets the advanced buffer value from server tests, with warnings for slow items.
* Add: Plugin board and AI site analysis to the dashboard.
* Fix: Query handling and logging for unbounded database queries.
* Fix: MCP tools were initialised before the plugin load check.
* Update: Minimum PHP version is now 8.1.

= 7.2.5 (2026/07/25) =
* Fix: Document size validation no longer stops scans, and the size limit is now configurable.
* Add: Force Clean Trash option in the settings for trash items that cannot be removed normally.
* Add: Dashboard warning when the manifest contains unsafe entries.
* Update: Error messages for failed items are now grouped in scan results.
* Update: Files are marked as unsafe instead of aborting the scan when fingerprinting fails.

= 7.2.4 (2026/07/18) =
* Fix: Stopped a single oversized media reference from aborting the whole scan.
* Update: Moved the unsupported plugins warning into the free version box as a compact note next to the Pro button.

= 7.2.3 (2026/07/16) =
* Fix: Trash recovery no longer requires a scan — recovered files are always available regardless of scan state.
* Add: Dashboard now shows a cleanup status message explaining when a fresh scan is needed.
* Update: Trash buttons are hidden while a scan is staged, preventing actions the server would refuse.
* Fix: Background images set in the Site Editor are now detected during scans.
* Fix: Hotfix — Results created before the scan-runs system are now properly adopted on update and reactivation, restoring cleanup and trash previews.
* Fix: MCP trashing no longer deletes files when the trash setting is skipped, and no longer reports unsaved progress.
* Update: Trash previews are now restricted to raster images.
* Update: Deleting results from an older scanner version now requires a fresh scan first.

= 7.2.2 (2026/07/15) =
* Add: MCP tools so an AI assistant can scan, review and clean up through AI Engine
* Add: Parser for background images stored in core block attributes
* Update: Reworked the references view into four meaningful columns with media titles, missing media markers, and fixed post titles and thumbnails
* Fix: References search returning no results because of an ambiguous column in the query
* Update: Replaced the browser broken image icon with a placeholder when a thumbnail cannot be loaded

= 7.2.1 (2026/07/13) =
* Fix: Hotfix — Restored shortcode analysis and lenient upload URL matching to fix false positives introduced in 7.2.0.
* 🎵 Discuss with others about Media Cleaner on [the Discord](https://discord.gg/bHDGh38).
* 🌴 Keep us motivated with [a little review here](https://wordpress.org/support/plugin/media-cleaner/reviews/). Thank you!
* 🥰 If you want to help us, check our [Patreon](https://www.patreon.com/meowapps). Thank you!

= 7.2.0 (2026/07/12) =
* Add: Resumable, checkpointed scan runs with staged results that publish only after complete analysis.
* Add: Private quarantine storage, file identity validation, and idempotent cleanup operations.
* Fix: Graceful handling of timeouts, transient server failures, stalled cursors, and parser compatibility queries.
* Fix: Durable keyset pagination for large compatibility-parser datasets.

= 7.1.1 (2026/05/30) =
* Update: Full Cornerstone Parser coverage with URL references and improved data parsing.
* Update: Refactored URL detection to work with relative URLs.
* Add: Confirmation prompt before deleting the Cleaner database.
* Fix: Sped up file deletion by replacing directory scanning with a lazy emptiness check.
* Update: Made it clearer when viewing settings versus the dashboard.

= 7.1.0 (2026/05/17) =
* Add: In-results banner and tooltip clarifying that files marked as "not found in content" may still be used dynamically by builders, templates, or external sites.
* Fix: Memory overflow on large sites (1M+ media) by replacing in-memory array counting with SQL count queries.
* Fix: Added check for existing table before deleting attachment-related data.

= 7.0.9 (2026/05/09) =
* Fix: Meow Gallery parser now correctly applies WPLR filters on galleries and parses JSON HTML format.
* Add: Support for Meow Gallery's collections with WPLR integration.
* Add: Support for WP Download Manager plugin.
* Add: Filter "wpmc_affect_html_from_builder" for page builders that store their own content, allowing other parsers to still work alongside them.
* Update: Search now works across all reference fields.
* 🎵 Discuss with others about Media Cleaner on [the Discord](https://discord.gg/bHDGh38).
* 🌴 Keep us motivated with [a little review here](https://wordpress.org/support/plugin/media-cleaner/reviews/). Thank you!
* 🥰 If you want to help us, check our [Patreon](https://www.patreon.com/meowapps). Thank you!

= 7.0.8 (2026/04/25) =
* Update: Renamed internal origin references for clarity.
* Update: Path descriptions now use 'thumbnails' instead of 'files' for clarity.
* Fix: Image URLs in the metabox are now only added when actually present.
* Update: Improved UI/UX for better user experience. We hope you'll love it! 🥰

= 7.0.7 (2026/04/15) =
* Add: New "References Buffer" option to split and flush reference processing to reduce memory errors on large datasets.
* Fix: Improved base64 handling to better cope with malformed edge cases and prevent related issues.
* Add: More detailed timeout debugging for reference extraction to make diagnosing performance issues easier.
* Fix: Removed base64 content from HTML before URL parsing to prevent regex timeouts on complex pages.
* Update: Replaced cached references with a unique hash-based system and limited media ID lookups to multilingual URLs for faster and cleaner reference handling.

= 7.0.6 (2026/03/27) =
* Fix: Hotfix to resolve a security issue that could allow SSRF attacks through embedded iframes.

= 7.0.5 (2026/03/09) =
* Fix: Ensure plugin checks run after all required options are initialized.
* Add: Introduce LayerSlider compatibility and update Enfold theme integration.
* Update: Improve origin handling so the plugin can work with sources that don't use numeric IDs.
* Add: Include more direct documentation links in error popups.
* Add: Provide ACF-specific filters for URLs and IDs to give developers more precise control over field handling.

For older releases, see [changelog.txt](https://plugins.svn.wordpress.org/media-cleaner/trunk/changelog.txt).

