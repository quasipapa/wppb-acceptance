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
- wp-plugin-base v0.4.1. `docs/using-the-base/known-alerts.md` lists the
  Dependabot alerts that the base cannot fix. An override removes `minimatch`
  9 from the development tools. `AGENTS.md` points to the single-source rule
  of the documentation policy.
- wp-plugin-base v0.5.0. `CHANGELOG.md` is the only changelog: it ships in
  the ZIP, and `readme.txt` shows the current release from it. The
  installation commands use `npm ci`.

## 0.2.0

- First release.
- The block supports text and background colors (FR-002).
- CI runs every Monday, also without changes.
- The PHP unit test no longer repeats the version number.
- Initial version, generated from
  [wp-plugin-base](https://github.com/quasipapa/wp-plugin-base).
