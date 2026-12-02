=== MyTop Notification Bar – Sticky Bar, Announcement & Countdown Timer ===
Contributors: jumedeenkhan
Donate link: https://buymeacoffee.com/jumedeenkhan
Tags: notification bar, announcement bar, top bar, sticky bar, countdown timer
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.6
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a notification bar at the top or bottom to display announcement, promotion, coupon code, news, sticky message, notice and countdown timer.

== Description ==

MyTop Notification Bar is the best WordPress notification bar plugin to display announcements, promotions, offers, sticky notices and countdown timers at the top or bottom of your website.

Create and customize your notification bar directly from the WordPress dashboard and control where, when, and to whom it appears. No coding is required.

= Features =

* **Notification Bar** – Display a notification bar at the top or bottom of your website.
* **Call to Action** – Add a text link, filled button, or outline button.
* **Sticky Bar** – Keep the bar visible while visitors scroll.
* **Countdown Timer** – Display a customizable countdown to a specific date and time.
* **Scheduling** – Set start and end dates for automatic display.
* **Display Rules** – Show the bar sitewide, on the homepage, or on specific pages and posts.
* **User Visibility** – Target guests, logged-in users, or specific user roles.
* **Dismissible Bar** – Allow visitors to close the bar permanently or temporarily.
* **Auto Close** – Automatically close the bar after a specified time.
* **Scroll Trigger** – Display the bar after visitors scroll down the page.
* **Entrance Animations** – Choose from fade, slide, and drop effects.
* **Mobile Visibility** – Hide the bar on smaller screens.
* **Design Customization** – Choose ready-made themes or customize the bar's appearance.
* **Custom ID and Class** – Apply your own CSS styling.
* **Import & Export** – Easily back up and transfer plugin settings.
* **Shortcode & Block** – Display the bar within posts and pages using the `[mytop_bar]` shortcode or the Notification Bar block.

= What Can I do with MyTop Bar? =

My Top Bar is ideal for displaying important messages, promoting offers, boosting conversions, and keeping your visitors informed.

* Website announcements and important notices.
* Promotional banners and discount offers.
* Sale countdowns and limited-time deals.
* Free shipping notifications.
* Product launches and upcoming events.
* Welcome messages and seasonal greetings.

= Third-Party Libraries =

MyTop Bar uses lightweight CSS and vanilla JavaScript on the frontend, with a script size of less than 5 KB. It does not depend on jQuery or any third-party libraries.

= External Services =

My Top Notification Bar is self-contained and does not rely on external services or make external requests. All plugin settings are stored locally in the WordPress database.

A functional cookie is used to remember when a visitor dismisses the notification bar. No personal data is collected or used for tracking.

= Documentation & Support =

[Official Website](https://www.mytopbar.com/) | [Documentation](https://www.mytopbar.com/docs/) | [Support](https://www.mytopbar.com/support/) | [Contact Us](https://www.mytopbar.com/contact/)

== Installation ==

1. Go to Plugins > Add New in your WordPress dashboard.
2. Search for "MyTop Notification Bar".
3. Install and activate the plugin.
4. Open the Notification Bar settings screen.
5. Configure your message, customize the bar, and enable it.

Alternatively, upload the plugin ZIP file through Plugins > Add New > Upload Plugin.

== Frequently Asked Questions ==

= Where do I configure the notification bar? =

After activation, open MyTop Bar from your WordPress admin menu to configure and enable the bar.

= Does MyTop Bar work with any WordPress theme? =

Yes. MyTop Bar uses the standard WordPress `wp_body_open` and `wp_footer` hooks, so it works with any theme that implements them.

= Can I display the bar only on specific pages? =

Yes. Choose "Specific pages & posts" under the display settings and enter the page IDs separated by commas.

= Can I schedule the notification bar? =

Yes. Set the start and end dates to automatically control when the notification bar appears and disappears.

= Can I add a countdown timer to my notification bar? =

Yes. Enable the countdown timer, set an end date and time, and customize its appearance. It is ideal for limited-time offers, flash sales, product launches, and upcoming events.

= Can I display the bar inside a post or page? =

Yes. Use the `[mytop_bar]` shortcode or insert the Notification Bar block in the WordPress block editor.

The inline bar uses the same message, button, and countdown settings without the close button, scroll trigger, auto-close, or reopen functionality.

Place the shortcode on its own line or inside a Shortcode block rather than within a sentence.

= Will MyTop Bar slow down my website? =

The frontend loads one small CSS file and one small script of under 5 KB, with no jQuery and no external requests.

= Why is my notification bar not showing? =

Make sure the bar is enabled and that the display rules, user visibility, schedule, and mobile settings allow it to appear on the current page.

Clear your website cache if necessary.

= Does the plugin collect or share any user data? =

No. The plugin does not track visitors, collect personal data, or send anything to external services.

= Are my settings deleted when I uninstall the plugin? =

By default, your settings are retained. Enable "Delete data on uninstall" in the plugin settings to remove them when the plugin is deleted.

== Screenshots ==

1. Ready-made notification bar themes with live preview and custom color schemes.
2. Notification message, call-to-action settings, and display controls.
3. Notification bar and call-to-action button style customization.
4. Behavior settings – sticky bar, scroll triggers, and entrance animations.
5. Scheduling, countdown timer settings, and timer boxes style customization.

== Changelog ==

= 1.0.6 =

* Design tab size fields show px and stay within their limits.
* Bar height shows an auto hint when the field is left empty.
* Auto-close starts again when a dismissed bar is reopened from its button.

= 1.0.5 =

* A damaged dismissal cookie no longer stops the bar's script.
* Auto-close runs again after the bar is reopened.
* Schedules longer than about 25 days now end on time too.
* A save that fails to write now shows an error.
* Uninstall also cleans networks with more than 100 sites.

= 1.0.4 =

* Empty button link shows text; relative links and anchors work.
* Countdown shows up once you pick its end date.
* Saving works without JS and no longer reports false errors.
* Schedules no longer block saving the other settings.
* Typing during a save no longer marks your edits as saved.
* Pages with the bar can be cached again.
* The bar closes when its time is up, even on an open page.
* Outline button and inline countdown no longer disappear into the bar.
* Uninstall clears data on every site of a multisite network.

= 1.0.3 =

* Fixed the bar flash for visitors who already dismissed it.
* The bar hides after its end date on cached pages too.
* Fixed schedule and countdown dates with seconds being dropped.
* Auto-close, mobile width and scroll offset values stay within their limits.
* Settings screen: labels and focus fixed; Save button appears only with JavaScript.

= 1.0.2 =

* Fixed the top bar behavior on themes without the wp_body_open hook.
* Padding and radius fields now accept 0 and plain pixel numbers.
* Settings import now works on hosts that block the filesystem API.
* Set the forever dismissal behavior to last one year.
* Reopen button label is now translatable.

= 1.0.1 =

* Settings saved notice behavior improved.
* Green check for success, red icon and color for errors.
* Settings screen colors now come from --mytop-bar-* tokens.
* Fixed settings notice colors in dark mode.
* Dark mode now covers the settings page background.
* Dismissals now follow the announcement, so a new message shows again.
* Fixed countdown timer that kept running after it ended.

= 1.0.0 =

* Initial release.
* Added top and bottom notification bars.
* Added call-to-action buttons and links.
* Added sticky bar and countdown timer.
* Added start and end date scheduling.
* Added page-specific display and user role visibility.
* Added dismiss, reopen, and auto-close options.
* Added scroll triggers and entrance animations.
* Added mobile visibility control.
* Added ready-made themes and design customization.
* Added custom CSS ID and class support.
* Added settings import and export.
* Added `[mytop_bar]` shortcode and Notification Bar block.

== Upgrade Notice ==

= 1.0.6 =

Design tab size fields show px and their limits. Auto-close works after reopening the bar. No settings to update.

= 1.0.5 =

Cookie, auto-close, schedule, save and uninstall fixes. No setup needed.

= 1.0.4 =

Countdown, schedule, save and cache fixes. No settings to update.

= 1.0.3 =

Dismissal, schedule and settings fixes, plus small accessibility improvements. No settings to update.

= 1.0.2 =

The top bar now stays at the top on every theme, and padding and radius fields accept 0.

= 1.0.1 =

Settings saved notice is clearer, and dismissals now follow the announcement.

= 1.0.0 =

Initial release.
