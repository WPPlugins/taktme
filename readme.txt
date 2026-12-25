=== taktme ===
Contributors: taktme
Tags: sign up, signup sheet, waiting list, registration, class booking
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show a sign-up card with dates and free spots for your class, group or event. Spots and the waiting list update by themselves.

== Description ==

taktme (freibuchen.de in German) is a free online sign-up list for classes, training sessions, groups and events. You set a number of spots, share one link, and people sign up themselves. When the list is full, new sign-ups go to the waiting list. If someone cancels, the first person on the waiting list gets the spot and an email.

This plugin brings your list onto your WordPress site:

* **Card with dates and free spots** – shows the title, the next dates and how many spots are left. It changes by itself: "Spots available", "3 of 12 spots left", "Fully booked – join the waiting list".
* **Button** – a simple sign-up button that leads to your list or to your page with everything you offer.
* **Block and shortcode** – use the block "Sign-up list (taktme / freibuchen)" or the shortcode `[taktme]` (also `[freibuchen]`).
* **Ten quiet colours or your own** – text colour is chosen automatically for good contrast.
* **No script on your site** – the card is a link around one image. It sets no cookies and loads no JavaScript on your pages.

You create and manage the lists on [taktme.com](https://taktme.com/en) (English, French, Italian, Spanish) or [freibuchen.de](https://freibuchen.de) (German). Creating lists, sharing them and signing up is free. Participants need no app and no password.

= Good for =

* Yoga, Pilates, dance and fitness classes
* Sports clubs, training sessions and trial lessons
* Courses with several dates, workshops, dog training groups
* Volunteer shifts, school and club events

= Shortcode =

`[taktme url="https://taktme.com/en/your-list"]`

Options:

* `type="button"` – a button instead of the card
* `color="#2C5D68"` – six-character colour code
* `label="Book a spot"` – button text
* `alt="…"` – image description for screen readers (card)
* `hide_brand="1"` – hides the line "via taktme.com" on the card, if Plus is switched on in your account

== Installation ==

1. Install and activate the plugin.
2. Create a list, group or course on [taktme.com](https://taktme.com/en/neu) or [freibuchen.de](https://freibuchen.de/neu) and copy its link.
3. Add the block "Sign-up list (taktme / freibuchen)" to a page and paste the link. Or use the shortcode `[taktme url="…"]`.

== Frequently Asked Questions ==

= Do I need an account? =

Only on taktme.com or freibuchen.de, to create your list. You sign in with your email address and a 4-digit code; there is no password. The plugin itself needs no settings and no API key.

= Does the card update by itself? =

Yes. The card is drawn by the server each time it is loaded, so new dates, free spots and a full list show up without touching the page.

= What happens when the list is over or deleted? =

When a list or course is over, a click on the card leads to the organiser's page with the current dates. When it has been deleted, the card says so instead of showing a broken image.

= Does it work with a page for all my offers? =

Yes. Paste the link of your organiser page. It shows the button, because a page with several offers has no single card.

= Is it free? =

Creating lists, sharing them and signing up is free. Only online payments (PRO, planned for January 2027) cost a small fee per payment with a monthly cap. The plugin is free.

== External services ==

This plugin shows content from taktme.com or freibuchen.de, the service where you create and manage your sign-up lists. Both addresses belong to the same service, run by Ivan Smakov in Germany.

* **What is loaded and when:** when a visitor opens a page with the card, the visitor's browser loads one image (`…/karte.svg`) from taktme.com or freibuchen.de. With the button, nothing is loaded until the visitor clicks it.
* **What data is sent:** like any image from another server, the request carries the visitor's IP address and browser information. The plugin sends no referrer (it uses `referrerpolicy="no-referrer"`), sets no cookies and runs no script on your site. When a visitor clicks the card or the button, they go to your list on taktme.com or freibuchen.de.
* **In the block editor:** the preview loads the same image while you edit.

Terms of use: [taktme.com](https://taktme.com/en/nutzungsbedingungen), [freibuchen.de](https://freibuchen.de/nutzungsbedingungen)
Privacy policy: [taktme.com](https://taktme.com/en/datenschutz), [freibuchen.de](https://freibuchen.de/datenschutz)

== Screenshots ==

1. The card on a website: title, dates and free spots.
2. The block in the editor with its settings.
3. The card changes by itself: spots available, almost full, fully booked.

== Changelog ==

= 1.0.0 =
* First release: block, shortcodes `[taktme]` and `[freibuchen]`, card and button, ten colours or your own.
