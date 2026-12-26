=== Travel Expense Report ===
Contributors: pascalzimmermann
Tags: travel, expense, report, pdf, dpsg
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Creates a travel expense report form with receipts, mileage allowances and PDF email delivery.

== Description ==

Creates a form for travel expense reports with dynamic items and mileage allowances. This plugin allows users to submit their travel expenses, including purchases, mileage, and train tickets, along with receipts. It generates a PDF report and sends it via email.

Features:
* Dynamic form with receipt uploads
* Automatic calculation of mileage and passenger allowances
* PDF generation with all receipts included
* Email delivery to admin and optionally to the user
* Configurable settings within WordPress admin
* Donation mode: waive reimbursement, IBAN and BIC are not required
* Donation note in all mails of a donation
* Required cost center number with optional link to a cost center list (PDF)
* Internationalization support

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Configure settings under Settings -> Travel Expense Report.
4. Add the shortcode `[travel_expense_report]` to any page or post.

== Frequently Asked Questions ==

= How do I use the shortcode? =
Simply place `[travel_expense_report]` on any page.

= Can people donate their expenses? =
Yes. With the donation checkbox no bank details are needed and every mail contains a donation note. Use the placeholder {donation_note} in the mail templates to choose where it appears; without it the note is appended.

= Is the cost center required? =
Yes. Under Settings -> General you can add a link to a cost center list (PDF) that is shown next to the field.

= Can I change the mileage rates? =
Yes, you can change the kilometer and passenger allowances in the plugin settings.

= How does the donation mode work? =
When the user ticks the donation checkbox, the IBAN and BIC fields are hidden and not required. The donation note (setting "Donation note") is added to every mail of the report. To place the note at a specific position, add the placeholder `{donation_note}` to the mail template. Without the placeholder, the note is appended at the end. For reports that are not donations, the placeholder is removed.

= Can I link a cost center list? =
Yes, enter the URL of a cost center list PDF in the setting "Cost center list (PDF URL)" (http or https only). A link "Cost center list (PDF)" is then shown next to the cost center field. The cost center number is required.

== Screenshots ==

1. The travel expense report form on the frontend.
2. Admin settings page.

== Changelog ==

= Unreleased =
* Added donation mode: IBAN and BIC are no longer required when donating.
* Added a donation note to all mails of a donation, with the `{donation_note}` placeholder to set its position.
* The cost center number is now required.
* Added the setting "Cost center list (PDF URL)" with a link next to the cost center field.

= 1.0.0 =
* Initial release.
