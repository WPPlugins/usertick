=== Usertick: Website Surveys and Feedback ===
Contributors: usertick
Tags: survey, feedback, nps, woocommerce, customer feedback
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show Usertick surveys on your WordPress site, and ask WooCommerce customers right after they buy.

== Description ==

Usertick is a survey and feedback platform. You build a survey in Usertick, choose who sees it and when, and read every answer with an AI reading of what it means. This plugin connects your WordPress site to Usertick with your site ID, so you don't need to edit your theme or add a code plugin.

* **One field to fill in.** Paste your site ID, or the whole install code from Usertick, under Settings, Usertick. Usertick then loads on every page of your site.
* **Surveys open where you choose.** The surveys you publish in Usertick decide the pages, the moment (on load, after a delay, on scroll or on exit intent) and how often a visitor sees them. Nothing else changes on your site.
* **Ask right after a purchase.** With WooCommerce, the order confirmation page sends Usertick the event `purchase_completed` with the order total and currency. A survey set to open on that event asks how the purchase went while it is fresh, and the total can pick which survey opens, for example only for orders of 100 or more.
* **Light on your pages.** The plugin adds one script that loads in the background, from Usertick's own file for your site.

Usertick has a free plan. You need a Usertick account to use this plugin.

== Installation ==

1. In the WordPress admin, go to Plugins, Add New Plugin, search for Usertick, then install and activate the plugin.
2. In Usertick, go to Settings, then Sites, add your website if it isn't there yet, open it and copy the code under Install code.
3. In WordPress, go to Settings, Usertick, paste the code or the site ID alone, and select Save Changes.
4. Open a page of your site. Usertick shows the site as Connected once the widget has loaded on it.

To ask after a purchase, create a survey in Usertick with the trigger "Custom event" and the event name `purchase_completed`, and publish it.

== Frequently Asked Questions ==

= Where do I find my site ID? =

In Usertick, go to Settings, then Sites, and open your site. The install code under Install code holds the site ID; you can paste the whole code, and the plugin reads the ID from it.

= Does the plugin slow down my site? =

The widget's script loads in the background (async), so the page doesn't wait for it.

= What does the WooCommerce event send? =

The event name `purchase_completed`, the order total and the order currency. It carries no name, email address or postal address, and it is sent once per order, only to the person who placed it, on the order confirmation page. The widget uses it in the browser to decide whether a survey opens. You can turn it off under Settings, Usertick.

= Does it work with page caching? =

Yes. The script is the same on every page, so cached pages keep it. WooCommerce doesn't cache the order confirmation page.

= Do I need to change my cookie banner? =

The Usertick widget keeps a few first-party values in the visitor's browser, such as a random visitor ID, visit counters and which surveys the visitor answered or closed. Usertick's documentation lists every one in "Cookies and consent", with how to load the widget only after consent: https://docs.usertick.com/installation/cookies-and-consent

== External services ==

This plugin connects your site to Usertick, a survey and feedback service provided by Usertick Ltd, to show your surveys and collect the answers.

* **What it loads and when:** on every page of your site, once a site ID is saved, the visitor's browser loads your site's widget script from Usertick's CDN (https://cdn.usertick.com/s/<your site ID>.js). The widget then asks Usertick which surveys to show.
* **What is sent:** when a visitor answers a survey, the widget sends Usertick the answers with the page address, the device and browser, the browser's language, the random visitor ID and anything your site passes to the widget. On WooCommerce's order confirmation page, the plugin adds the event `purchase_completed` with the order total and currency, which the widget uses in the browser to decide whether a survey opens.
* Usertick's terms of service: https://usertick.com/terms
* Usertick's privacy notice: https://usertick.com/privacy

== Screenshots ==

1. Settings, Usertick: paste the site ID or the install code.

== Changelog ==

= 1.0.0 =
* First release: the site ID setting, the widget on every page and the WooCommerce purchase event.
