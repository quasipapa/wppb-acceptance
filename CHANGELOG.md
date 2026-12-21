---
scope: project
---

# Changelog — WPPB Acceptance

## Unreleased

- wp-plugin-base v0.3.0. The plugin requires WordPress 6.6 and is tested up
  to 7.2. A WordPress E2E test covers FR-001 and FR-002 in the complete gate
  and in the new minimum lane.
- wp-plugin-base v0.4.0. Plugin Check warnings fail the gate. The constants
  are named `WPPB_ACCEPTANCE_VERSION` and `WPPB_ACCEPTANCE_PLUGIN_DIR`
  instead of `WPPBACCEPTANCE_*`, and `readme.txt` no longer has the tag
  `wordpress`.

## v0.2.0

First release.

- The block supports text and background colors (FR-002).
- CI runs every Monday, also without changes.
- The PHP unit test no longer repeats the version number.
- Initial version, generated from
  [wp-plugin-base](https://github.com/quasipapa/wp-plugin-base).
