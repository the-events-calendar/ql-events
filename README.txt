=== QL Events ===
Contributors: theeventscalendar, stellarwp, kidunot89
Tags: GraphQL, TEC, WPGraphQL, Events, Tickets
Requires at least: 6.7
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 0.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Maintained at: https://github.com/the-events-calendar/ql-events

== Description ==
Adds The Events Calendar and Event Tickets functionality to the WPGraphQL schema.

== Changelog ==

= 0.3.3 =
* Security: Strengthened security around the visibility of events, venues, and organizers in GraphQL queries.

= 0.3.2 =
* Security: Strengthened security around the GraphQL attendee mutations.

= 0.3.1 =
* Feature: Improved events filtering on the events query.
* Fix: Resolved an issue with the events query.

= 0.3.0 =
* Feature: Added a QL Events settings tab and reorganized the schema.
* Feature: Added Events Virtual support.
* Feature: Added Attendee interface, connections, and mutations, plus an Order interface.
* Feature: Implemented custom ticket field types and queries.

= 0.1.0 =
* Tweak: Updated testing and CI configuration (breaking change).
* Fix: Added support for WPGraphQL v1.8+.
* Fix: Removed extraneous comma to prevent a silent PHP error.
