<p align="center">
  <img src="https://raw.githubusercontent.com/ateleva/fotonic/main/.wordpress-org/icon-256x256.png" alt="Eleva CRM for Photographers" width="128">
</p>

# Eleva CRM for Photographers

**CRM and workflow manager for professional event photographers.**

A standalone WordPress plugin with a modern React-powered dashboard — no monthly fees, no external dependencies.

---

## Features

- **Customer Management**: store couples and individuals with multiple contacts per client, each with an optional gender; full search across all fields; each customer page shows a linked Works table with totals (count, total price, paid, unpaid)
- **Service Catalog** — define services and base prices; override price and notes per project
- **Works / Projects** — the central hub linking customers, services, files, and payment installments; Total Price tracked per project
- **Payment Tracking** — track deposits and balances; paid/partial/unpaid status assigned automatically
- **File Vault** — attach contracts and files to any project; protected storage with REST-gated downloads
- **Vault Security**: optional AES-256 encryption behind a master password and TOTP two-factor authentication; client details, event addresses, notes, the service catalog and the documents attached to your works are encrypted at rest
- **Dashboard** — annual revenue, upcoming events, unpaid balances, and the next five scheduled works
- **Quick Notes** — a WYSIWYG notes field on each Work for short reminders visible at a glance
- **Calendar Color** — assign an event color (12-color palette) to each Work
- **Monthly Calendar** — a full monthly calendar view showing all scheduled works as colored pills; click any entry for details
- **Memory Cards** — keep an inventory of your SD/CF cards with an auto-advancing status (Ready, In Use, Backed Up, Damaged); manage them from the sidebar or assign cards to a shoot inside the Work editor
- **Storage**: one page with three tabs: Memory Cards, Backup Locations (hard drives, NAS and cloud spaces where you keep your files) and Photo & Video History. Each work records where its backups are saved, how many photos you took and delivered, how much video you shot (GB and minutes), and one or more deliveries (date, link, expiry date, password, notes)
- **Fingerprint unlock**: optional, open the Vault with a touch (WebAuthn PRF, tested on Safari and Chrome on macOS); password and TOTP code stay as the fallback and the recovery path
- **Encrypted Backup** — download a single encrypted archive of all your CRM data and attached files from Settings, protected by your Vault password (minimum 8 characters, use a strong one: the archive is only as safe as that password); a standalone command-line decrypt tool ships with the plugin to open the archive on any machine and read your data and files
- **Restore a Backup**: bring a backup back from your computer, from a backup saved on this site or from Google Drive (with Pro), on the same site or a new one. The restore compares the backup with the site, adds what is missing, asks only about real differences, saves a safety copy first and can be undone; Replace everything is available too (no undo button, restore the safety copy to go back). A backup opens only with the Vault credentials of the day it was made (a backup made by this site opens without while the Vault is unlocked)

---

## Eleva CRM Pro

Eleva CRM Pro is a separate, optional paid add-on. Nothing in the free plugin is locked or hidden behind an upgrade prompt. It adds:

- **Quotes**: prepare numbered quotes for your clients, turn a confirmed quote into a booking in one click, and send it as a PDF by email or as a message for WhatsApp, Messenger or Instagram
- **VAT**: choose whether prices include VAT, exclude it or are shown without it, with your own rate
- **Company details**: your business name, address and tax details, printed on your quotes
- **Collaborators**: assign second shooters and team members to a booking and track what each one is owed
- **Kanban board**: move bookings through your own workflow stages
- **Analytics**: revenue, cost and owned-vs-commissioned reporting, with period comparison
- **Products & Suppliers**: manage physical products and the suppliers behind them
- **Google Calendar sync**: bookings and reminders pushed automatically to your Google Calendar
- **Automatic backups**: the same encrypted archive as the free plugin, pushed to your own Google Drive on a schedule, with retention

---

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher

## Installation

1. Download the plugin ZIP from WordPress.org.
2. Go to **Plugins › Add New › Upload Plugin** in your WordPress admin.
3. Upload the ZIP and click **Install Now**, then **Activate**.
4. Navigate to **CRM** in the WP Admin sidebar.
5. On first launch, set your Vault master password and scan the QR code with an authenticator app.
6. Enter your password and the current OTP code to unlock the CRM.

---

## FAQ

**Does this require ACF or WooCommerce?**
No. Eleva CRM for Photographers is fully standalone and has no third-party plugin dependencies.

**Where is my data stored?**
All data is stored in your own WordPress database. The plugin makes no external HTTP requests — your data never leaves your server.

**What is the Vault?**
The Vault is optional (you choose the first time, or later from Settings: what you already entered is encrypted then). It encrypts the personally identifiable information (names, emails, phone numbers, addresses), your notes, your service catalog and the documents attached to your works, file names included (with Eleva CRM Pro also collaborators, suppliers, products, expense notes and quote notes) with AES-256 before it is written to the database. You protect it with a master password and a TOTP authenticator app. The session key lives only in an HTTP-Only, SameSite=Strict cookie encrypted with AES-256-GCM, authenticated encryption that rejects any tampered cookie.

**Does it work on shared hosting?**
Yes, as long as the host meets the PHP 7.4+ and WordPress 6.0+ requirements.

---

## Privacy

Eleva CRM for Photographers collects no personal data, makes no external HTTP requests, and transmits nothing to external servers. All data is stored in your own WordPress database.

---

## Development

The full, non-compiled React/Vite source ships inside the plugin under `src/` and is also publicly maintained at [github.com/ateleva/fotonic](https://github.com/ateleva/fotonic). WordPress loads only the compiled output in `dist/`.

Build tools: Node.js 22 and npm.

```bash
cd src
npm install      # or: npm ci  (reproducible build from package-lock.json)
npm run build    # outputs compiled assets to dist/
```

See [`src/README.md`](src/README.md) for the full build guide and source→output mapping.

---

## Changelog

### 1.7.1

- **New:** on each client you can now note where they came from (Instagram, word of mouth, a supplier and so on), and for word of mouth, a supplier or Other also a name. The client list shows it in a new Source column, which replaces Main contact.
- **New:** if you leave a client, a work, a service, a memory card or a backup location with changes you did not save, a bar at the top of the screen asks whether to stay or leave anyway. With Eleva CRM Pro the same happens on quotes, collaborators, products, suppliers and expenses.
- **Change:** the name next to a client's source is encrypted by the Vault like your notes. After updating, unlock the Vault and let the short encryption finish.
- **Fix:** clicking in the notes of a work and moving with the arrow keys no longer counts as a change.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.7.2.

### 1.7.0

- **New:** restore a backup. In Settings, under Backups, choose a backup made on this site, saved on Google Drive (with Eleva CRM Pro) or uploaded as a .zip file, and bring your data back into Eleva CRM, on the same site or on a new one.
- **New:** before anything is written you see what is already on the site, what is missing and what is different, and you choose what to do with each difference. By default only what is missing is added. A safety copy of your data is saved first, and you can undo the restore until you choose to keep the result.
- **New:** Replace everything puts the backup in place of your current data. It cannot be undone with a button: to go back, restore the safety copy.
- **New:** a backup opens only with the Vault password, recovery code or recovery phrase that were valid on the day it was made. A backup made by this site opens without one while the Vault is unlocked.
- **New:** with Eleva CRM Pro active and its license valid, quotes with their PDF, expenses, suppliers, collaborators, products and tasks are restored too. Without Pro, or without a valid license, they are not offered and are listed as left out.
- **New:** the contracts and other documents you attach to a work are now kept in a private folder and encrypted by the Vault, file names included. Documents you had already uploaded are moved there when the Vault encrypts your existing data after the update; one that is used somewhere else (a quote logo, for example) stays where it is and is listed in Settings, under Vault.
- **New:** the titles of your clients, works and quotes are now encrypted by the Vault, like your notes. You see them and search them as always, accents and capitals ignored. Searching clients also finds the name, email and phone number of their people.
- **New:** a work whose customer is in the Bin, or no longer exists, shows a red sign in the Works list and a notice under the customer field, so you can restore that customer or choose another one.
- **Change:** when a customer or a service cannot be deleted, the window now lists every work (and, with Eleva CRM Pro, every quote) that still uses it, and each one opens with a click.
- **Change:** the search of works looks at titles only, not at the notes inside a work (they are encrypted).
- **Change:** for each work with Google sync on, Google Calendar now gets the title and all the addresses (one line each, in the description), plus date, time and colour. The location field and the quick notes are no longer sent. Addresses appear on each event the next time you save the work.
- **New:** the Bin. Each list (customers, works, quotes and so on) shows a small Bin button as soon as something of that kind is waiting there, and Settings has a Bin card too. The Bin page lists what is in it and in how many days each item disappears by itself, and lets you restore items or delete them for good, one by one or all together (deleting several asks you to type a word). An item still used by another record, such as a customer with works, cannot be deleted until that changes.
- **Fix:** in the notes of a work, the cursor no longer jumps while you type.
- **Fix:** the PDF preview of a document did not open on some hosting plans (the CRM showed Unable to render this PDF). It now opens everywhere; downloading always worked.
- **Change:** while Eleva CRM Pro is switched off, the backup card now warns that a backup made at that moment leaves out your Pro data (quotes, suppliers, collaborators, expenses and tasks), instead of the vague warning about missing fields.
- **Change:** restoring a backup from Google Drive now says that the CRM is asking Drive for the file, instead of looking frozen for a few seconds.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.7.0.

### 1.6.10

- **Fix:** on some hosting plans, turning on the Vault, creating the backup keys or making a backup ended in a critical error. These steps now work on every hosting plan.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.7.

### 1.6.9

- **Fix:** after an update, a page of the CRM could fail to open with the message Failed to fetch dynamically imported module, and clearing the cache did not always help. The CRM was loading a second, older copy of itself. It now loads one current copy, so an update takes effect at the first reload.
- **Change:** if a page of the CRM is missing right after an update, for example in a tab that was left open, the page now reloads by itself once instead of showing an error.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.7.

### 1.6.8

- **Change:** the CRM is easier to use on a phone or a small screen. The side menu is narrower, page titles and their buttons wrap onto their own rows, the calendar shows small coloured squares and opens an event as a card at the bottom of the screen, and floating cards stay inside the screen. A screen of 13 inches or more is still the most comfortable.
- **Change:** the Dashboard cards fit their numbers better, with each title on one line, and the card Payment types used is now called Payment types.
- **Change:** in Settings, under Vault, the box Unlock with fingerprint is always listed. When the browser does not treat the page as secure (for example a site address that starts with http), it says so and asks you to open the site with a trusted https address.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.7.

### 1.6.7

- **Fix:** on a new installation the Vault screens (the first question, the setup, the recovery kit and the unlock) could be taller than the window with no way to scroll, so the buttons could not be reached and the Vault could not be set up. They now fit the window and their buttons always stay in view.
- **Change:** the first screen, which asks whether to protect personal data, is wider and easier to read, and says that you can unlock the Vault with a fingerprint or face on devices that have one.
- **Change:** the Vault screens look more tidy, with icons and the colour of your WordPress theme.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.6.

### 1.6.6

- **New:** unlock the Vault with a touch. If your computer or phone has a fingerprint reader or face unlock, turn it on in Settings, under Vault, and open the Vault without typing the password and the code. Your password and code keep working, and you still need them to turn the feature on and if you lose the device. It is tested on Safari and Chrome on macOS: other browsers show the option only when they support it.
- **Security:** the fingerprint uses the check your device already has (fingerprint, face or device PIN), so anyone who can unlock the device can open the Vault from it, and passkeys saved in iCloud or Google can open it on your other devices. It works only on the address where you turned it on. Resetting or recovering the Vault removes the fingerprints; changing the Vault password keeps them. They are never part of a backup.
- **New:** Storage. The Memory Cards entry in the menu is now Storage, with three tabs: Memory Cards, Backup Locations and Shots History.
- **New:** Backup Locations. List the hard drives, NAS and cloud spaces where you keep your backups, with their type, size and a note. In each work, choose where its backups are saved, and open a location to see every work saved there.
- **New:** if you delete a backup location that a work uses, the work shows a red warning in the Works list, and a button above the list shows only the works to fix. Open the work and choose another location.
- **New:** Shots. In a work, write how many photos you took and how many you delivered. The Shots History tab lists them for every work, with the totals and a filter by year.
- **New:** Delivery. In a work, write how you delivered the photos: a title (for example Pixieset gallery), the link, the date the link expires, a gallery password and a note. The Copy message button prepares a message for your client with the link, the password and the expiry date, ready to paste into WhatsApp, a social app or an email. For a USB stick, write it in the title and leave the link empty.
- **New:** every page of the app names its browser tab (for example Works), so you can tell several open tabs apart. While the Vault is locked, the tab says so.
- **Change:** the Payments section of a work works differently. On each installment you write the part of the services price it covers; the installments must add up to the amount shown, and the total price is worked out from them. Works you saved before show a notice: check their installments the next time you open them.
- **New:** long lists are split into pages: 48 rows in Works and 24 in the other lists, with Previous and Next buttons.
- **New:** the fields where you pick a customer, a service, a memory card or a backup location now have a search box: type a few letters and choose. Before, the customer list in a work showed only the first 100 customers.
- **Fix:** the Works and Customers lists showed only the first 20 records, so with more than 20 the others could not be seen. They now show every record, page by page.
- **Security:** the notes of a backup location, the delivery notes and the gallery password of a work are encrypted by the Vault like your other notes. After updating, unlock the Vault and let the short encryption finish.
- **Change:** the buttons at the top of Works and Calendar now have the same size as in the other pages.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.6, which adds the same pages to the Pro lists.

### 1.6.5

- **New:** "What's new" after an update. A small star appears next to the sections that changed, and opening it explains the change in a few words. Close it and it does not come back.
- **New:** a Changelog page. Click the version number at the bottom of the menu to read what changed in every version.
- **New:** payment types open from a button at the top of the Works list, instead of a section at the bottom.
- **New:** the name and the base price of a service sit on the same row, and the arrows on a price change it by one whole euro.
- **Change:** fields and buttons have the same height everywhere, so forms look tidier.
- **Compatibility:** tested with the latest WordPress (7.1.x).
- **Compatibility:** works with Eleva CRM Pro 1.6.5, which adds reminders, Google Calendar updates both ways and the INPS surcharge.

### 1.6.4

- **New:** the Vault is now optional. The first time you open Eleva CRM you choose between protecting personal data with the Vault and "Not now", and you can turn the Vault on later from Settings. Sites that already have a Vault see no choice.
- **New:** when you turn the Vault on, or update with it already on, the data you had already entered is encrypted in small steps, with a progress screen, a pause button and a floating progress bar. Closing the tab loses nothing.
- **Security:** the notes of a work, the notes of a memory card or a service inside a work, and the titles, base prices and notes of your services are now encrypted by the Vault. Eleva CRM Pro adds collaborators, suppliers, products, expense notes and quote notes.
- **Security:** the Reset screen and the Vault texts now list everything that becomes unreadable after a reset.
- **Note:** the search no longer finds words inside encrypted notes, because the server cannot read them.
- **New:** every customer, work, service and memory card gets an internal identifier, groundwork for restoring backups later without duplicates.
- **Fix:** downloading an attached file works on a site without a Vault.
- **Fix:** a quote PDF downloads under its quote code (with the matching Eleva CRM Pro update).
- **Compatibility:** tested with the latest WordPress (7.1.x).

### 1.6.2

- **Security:** the Vault now locks everywhere. Before, pressing Lock, changing the Vault password or recovering with your phrase or code only cleared the cookie of the browser you were using, so a copy of that cookie, or a second computer left open, kept working until the WordPress login ended. Now each of those actions refuses every earlier session on every browser and device, the 24-hour limit is checked by the server too, and a page left open elsewhere shows the lock screen within 30 seconds. After updating, everyone unlocks the Vault once.
- **Security:** guessing the Vault password or a recovery code is much harder. Failed attempts are now counted for the whole Vault (5 failures in 15 minutes) and only one check runs at a time. Before, the count was kept per user and many requests sent at once could try more guesses than allowed.
- **Security:** the plugin's records (customers, services, works, memory cards and payment status) no longer have screens in the classic WordPress admin and can be reached only by administrators. Before, an Editor or Author could open those screens, because they followed WordPress default permissions. Everything is managed in the Eleva CRM app; other plugins and user roles are not touched.
- **Security:** private files are better protected. Backup file names now carry 32 random characters instead of 8, the protection files of the backups folder are put back if they go missing, and a new Site Health test ("Eleva CRM private files are protected") checks that your web server does not hand out the backups and Vault folders. On nginx servers, which ignore the .htaccess file that protects them on Apache, the test shows the rules to add. Nothing changes on Apache.
- **Security:** stored files can now carry a Vault encryption layer, which Eleva CRM Pro 1.6.3 uses for quote PDFs because they contain client names and addresses. Such files are decrypted only for you, with the Vault unlocked, and the offline backup tool removes the layer, so a backup gives you readable files. The Reset screen warns that these files become unreadable after a reset.
- **Fix:** the customer search could also match unrelated content, for example a draft page with a similar title. It now searches customers only.
- **Fix:** the backup texts said that the authenticator code protects the archive. It does not: the archive is protected by your Vault password alone, so a strong password matters. The Settings page, the readme and the offline tool guide now say so, and that the minimum length is 8 characters.
- **Fix:** a file that cannot be opened because the Vault was locked in another tab, window or device now explains that and what to do, instead of the generic "You do not have permission".
- **New:** every password field has a show/hide button, so a mistyped password can be checked, and the copy buttons for the recovery kit, the username and the authenticator key work in every browser.
- **Change:** the page text and the readme no longer suggest that a backup can be imported back into the plugin: importing is not available yet. The offline tool opens the archive and gives you your data as readable files. The plugin page description and FAQ also explain more clearly what Eleva CRM for Photographers does.
- **Compatibility:** tested with the latest WordPress (7.1.x). Update Eleva CRM Pro to 1.6.3 for encrypted quote PDFs.

### 1.6.0

- **New**: groundwork for Quotes in Eleva CRM Pro 1.6.0: a Quotes entry in the menu and the hooks Pro uses to prepare quotes, turn confirmed ones into works, add VAT to works and generate quote PDFs. Works created from a quote show "Created from quote" and the lead source; customers list the quotes made for them
- **New**: Gender (Male or Female, optional) on every person of a customer, with a Gender column in the Customers list; the Customer form now uses a compact grid
- **New**: email addresses must look like `name@example.com`; the Customer form highlights wrong fields in red and the server rejects invalid addresses with a clear error instead of silently emptying them
- **New**: Settings gains a Company details section, filled in by Pro and printed in the header of the quote PDFs
- Fix: personal data is protected from accidental loss. A form that cannot read a saved value (for example after the Vault key changed) no longer shows it as empty and then overwrites it on save; a locked Vault refuses to save personal details in plain text and asks you to unlock it; the classic editor screens no longer encrypt a value twice
- Fix: text with accents and backslashes was altered on save in customers, services, works and memory cards (for example `è` stored as `u00e8`); it is now saved exactly as typed
- Fix: the admin app's inline CSS (notice hiding, no outer scrollbar, hidden footer) was never printed; it is now applied
- Fix: a work must have an event date, without one it was saved but never appeared in the Works list
- Fix: browsers could keep serving an older build of the app after an update; the asset version now changes with every build
- Compatibility: tested with the latest WordPress (7.1.x). Quotes, VAT and PDF need **Eleva CRM Pro 1.6.0**; updating this plugin alone is safe

### 1.5.0

- **New**: Total Price is now calculated automatically from the work's service rows (plus any supplier referral fees, with Eleva CRM Pro) instead of being typed by hand, so it can never drift out of sync with what the services actually cost
- **New**: Work edit screen gains a Suppliers section (requires Eleva CRM Pro) for tracking referral fees owed to wedding planners, venues, and other suppliers who refer a job
- Fix: a work saved before this change, with a total price but no service rows, keeps its existing total instead of it being reset to zero. The work form shows a notice explaining that adding a service row lets the total be calculated automatically again
- Fix: the Calendar view could show a customer name with a wrongly HTML-encoded ampersand, and Kanban task reminders never appeared on the Calendar at all. Both were caused by this plugin and Eleva CRM Pro registering the same calendar endpoint; this plugin now steps aside when Pro is active
- i18n: new interface strings for this release are fully translated into Italian (it_IT)

### 1.4.1

- **New**: Work edit screen gains a Reminders section (requires Eleva CRM Pro) — set a date offset from the event date and it materializes as a Kanban task, with optional Google Calendar sync
- **New**: "Open Google Calendar" button on the Calendar page, shown once a Google Account is connected (requires Eleva CRM Pro 1.4.1+)
- Fix: Dashboard revenue now scopes each payment installment by its own date instead of its work's event date
- Fix: Google Calendar — removing an event from the Calendar view no longer appears to succeed when the request actually failed
- Fix: Settings page — the Vault and Backup sections' description text no longer renders in a narrow column with empty space beside it; text now fills the panel like every other section

### 1.4.0

- **New**: encrypted CRM backup — download a single archive of all your CRM data (customers, works, services, memory cards, and every attached file) from Settings, protected by your Vault password and authenticator code
- **New**: ships a standalone, dependency-free command-line decrypt tool (`tools/`) so a backup can be restored on any machine with just PHP
- Note: with Eleva CRM Pro connected to Google Drive, backups also run automatically on a schedule — see the Pro changelog

### 1.3.12

- Fix: Italian (it_IT) translation now covers the Customers, Services, and Works list screens, the Dashboard, and the Calendar view

### 1.3.11

- **New**: the Files section on a Work now accepts external links (Google Drive, Dropbox, etc.) alongside uploaded files, with an optional custom display label
- **New**: images and PDFs in the Files section open in a full-size in-browser preview (with zoom, page navigation and search for PDFs) instead of only downloading

### 1.3.10

- **New**: Customers, Services, Works and Memory Cards lists now show a clickable title link (WordPress admin theme color, underlined) to the record's edit page
- Fix: Dashboard "Recent Works" title links now use the WordPress admin theme color with a permanent underline instead of a hardcoded blue shown only on hover
- Fix: Work file downloads now use an authenticated request instead of a plain link
- Fix: the Notes field on a Work no longer appears to go blank after external re-renders

### 1.3.9

- Security: vault now re-locks on every WordPress login/logout instead of staying unlocked across sessions
- Fix: the Lock Vault button now locks immediately without a page refresh

### 1.3.8

- **Memory Cards**: new SD/CF card inventory with an auto-advancing status (Ready → In Use → Backed Up → Ready); manage from the sidebar or assign cards to a shoot inside the Work editor; in-use cards are protected from deletion
- **Vault recovery phrase**: optional phrase to reset a forgotten vault password, separate from the one-time recovery code for a lost authenticator
- **Vault**: credentials now save under a dedicated `crm-vault` password-manager username, keeping them separate from your WordPress login
- **Vault**: TOTP codes accepted within a ±60s window — fixes spurious "invalid code" errors from server/device clock drift
- **Vault**: auto-locks after 15 minutes of inactivity; silently re-opens on page refresh while unlocked
- Fix: sidebar title is now translatable (was always English); tidier sidebar lock button and version footer
- i18n: Italian (it_IT) updated to 100%, including all Memory Cards and recovery-phrase strings

### 1.3.7

- i18n: Italian (it_IT) completed to 100% — added the previously untranslated vault recovery-code and payment-type strings; corrected leftover pre-rebrand strings
- i18n: added a `load_plugin_textdomain()` fallback so bundled translations also load on WordPress 6.0–6.6

### 1.3.6

- WP.org compliance (guideline 4): full non-compiled React/Vite source now bundled in the plugin under `src/` (compiled `dist/` retained for runtime); source also remains public on GitHub
- Docs: expanded Development section with build-tool instructions (Node.js 22, npm, Vite); added `src/README.md` build guide
- Compatibility: tested up to WordPress 7.0
- Removed unreferenced Vite template assets

### 1.3.5

- WP.org compliance: plugin renamed to "Eleva CRM for Photographers"; slug changed to eleva-crm-for-photographers
- WP.org compliance: removed all Pro-gated code blocks from the free plugin — no locked features remain
- WP.org compliance: converted inline script/style tags in meta boxes to `wp_add_inline_script` / `wp_add_inline_style`
- Security: added REST nonce verification to vault file download permission callback
- Admin menu position changed to auto to avoid conflicting with core items

### 1.3.4

- Security: vault file download ownership check rewritten — exact integer match on the stored file list
- Security: PBKDF2 raised from 100,000 → 600,000 iterations (OWASP 2023)
- Security: customer search SQL filters scoped to `_ftnc_people` meta key only
- WP.org compliance: replaced `remove_all_actions()` on admin-notice hooks with CSS-only hiding
- Reliability: activator `deactivate_plugins()` argument fixed to the canonical plugin slug
- Performance: menu icon SVG cached in a static property
- i18n: translators comments added; `_n()` placeholders converted to positional form

### 1.3.3

- **Customer Works recap**: Customer edit page shows a table of all linked works with totals
- **GET /works `customer_id` filter**: REST endpoint now accepts `customer_id` to filter by customer
- i18n: Italian translations added for all new strings

### 1.3.2

- **Calendar view** included for all users — full monthly calendar showing all scheduled works
- **Calendar locale**: month names and date labels now use the WordPress site language
- **Vault description** added to Settings page
- **Layout**: WP admin footer hidden on plugin page; SPA height fills viewport correctly

### 1.3.1

- **Security**: vault session cookie upgraded to AES-256-GCM (authenticated encryption)
- **Security**: deterministic IV reuse fixed for email/phone fields (PHP and browser-side)
- **Security**: `v1d:` ciphertext format introduced — email/phone correctly round-trippable
- **Security**: REST nonce verification enforced in permission callback; file download IDOR fixed
- **Security**: vault audit logging added to WP error log
- Added `uninstall.php` for full data cleanup on plugin deletion
- CI: deny-all GITHUB_TOKEN permissions on deploy workflow

### 1.3.0

- Security: vault setup endpoint returns 409 if already configured
- Security: vault cookie server-secret now uses a random stored key
- Security: meta box save requires `manage_options`
- Compatibility: `wp_enqueue_script` updated to array-style args (WP 6.3+)

### 1.2.2

- WP admin theme color integration: sidebar nav and CTA buttons adapt to all admin color schemes
- Custom payment types: CRUD API and UI manager for installment types
- Payment status badge labels are now translatable
- Accessibility: keyboard focus ring restored on all interactive elements

### 1.2.1

- Consistent button design system: primary, secondary, and danger variants
- Full-width forms across WorkForm, CustomerForm, ServiceForm, and SettingsPage

### 1.2.0

- Sticky layout with independently scrollable sidebar and content area

### 1.1.0

- Quick Notes WYSIWYG field on Work edit screen
- Calendar Color picker (12-color palette) on Work edit screen
- Full i18n/l10n support; Italian (it_IT) translation at 100%

### 1.0.0

- Initial public release

---

## License

GPLv2 or later — see [LICENSE](https://www.gnu.org/licenses/gpl-2.0.html)
