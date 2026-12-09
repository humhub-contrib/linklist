Changelog
=========

0.10.0 (Unreleased)
-------------------
- Enh: The links of the sidebar widget scroll natively instead of with jQuery NiceScroll, which the core removes in 1.20
- Fix: The link controls and icons take the muted text colour instead of the disabled grey (humhub/humhub#8752)
- Enh: Dark mode: hard-coded greys and light backgrounds became colour tokens of the core (humhub/humhub#8710)
- Enh: Colour tokens of the core 1.20 instead of the deprecated ones (humhub/humhub#8707)
- Enh: Tabler icons (incl. link glyph, no dot separator), `humhub\widgets\menu\MenuLink` instead of the deprecated `ui\menu\MenuLink`

0.9.3 (Unreleased)
------------------
- Enh #87: Add stream visibility settings for new links globally and in spaces and profiles, with a checkbox for each link

0.9.2 (October 13, 2026)
------------------------
- Fix: Refined link form handling
- Fix #86: Delete links with a soft deleted category; Require POST for delete actions; Allow profile owners to open the configuration; Fix double encoded tooltip

0.9.1 (March 20, 2026)
----------------------
- Fix #79: Fix asset bundle
- Fix #80: Remove deprecations
- Fix #84: Fix broken UI

0.9.0 (September 12, 2025)
--------------------------
- Fix #65: Update module resources path
- Enh #76: Migration to Bootstrap 5 for HumHub 1.18

0.8.6 (November 14, 2024)
-------------------------
- Enh #73: Fix for assets 

0.8.5 (November 14, 2024)
-------------------------
- Enh #69: Use PHP CS Fixer
- Enh #70: Reduce translation message categories
- Fix #73: Asset not being loaded

0.8.4 (July 30, 2024)
---------------------
- Fix #64: Fix visibility of the method `Controller::getAccessRules()`
- Fix #37: Fix for scrollbar missing on ajax requests

0.8.3 (August 26, 2023)
-----------------------
- Fix #62: Initialize module content class
- Fix #63: Replace ModalConfirm usages

0.8.2 (May 30, 2023)
--------------------
- Fix: Compatibility with the new "Reaction" module

0.8.1 (May 15, 2023)
--------------------
- Fix #56: Fix visibility of soft deleted records

0.8.0 (May 1, 2023)
-------------------
- Fix #55: Hard delete records on disable module

0.7.3 (November 18, 2022)
------------------
- Removed deprecated `$space->isModuleEnabled()` calls

0.7.2 (November 18, 2022)
-------------------------
- Refactored old container setting usage

0.7.1 (April 26, 2022)
----------------------
- Enh #4823: Remove CHTML/CActiveForm usages

0.7.0 (April 26, 2020)
------------------------
- Enh #4751: Hide separator between content links
- Fix #42: Fix permissions

0.6.0 (November 4, 2020)
------------------------
- Enh #38: Wall Stream Layout Migration for HumHub 1.7+

0.5.9 (February 19, 2020)
---------------------------
- Fix #36: XSS vulnerability in link url
- Enh: Translation updates

0.5.8 (October 14, 2018)
---------------------------
- Fix: Added menu icon
- Enh: Translation updates
