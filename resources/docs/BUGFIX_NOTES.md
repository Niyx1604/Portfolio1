# Bug Fix Summary

Date: 2025-11-14

## Issues Found

- Missing certificate images referenced in `index.html` and `js/certifications.js` caused 404s.
- Duplicate `handleSubmit` function definitions in `js/script.js` risked confusion and inconsistent behavior.
- Images lacked robust error handling and diagnostics, making failures silent in some cases.

## Fixes Implemented

1. Added graceful image fallback and diagnostics:
   - Global `window` error listener swaps failed images to `assets/cert-placeholder.svg` and logs the error.
   - Enhanced lazy loader attaches `onerror` to images.
   - Added native `loading="lazy"` and `decoding="async"` to all images.
   - Dev-only `verifyImages()` sends `HEAD` requests in local env to flag missing assets.

2. Removed duplicate `handleSubmit` (kept the enhanced version).

3. Introduced `assets/cert-placeholder.svg` so cards always render cleanly when an image is missing.

4. Certification cards now render via `js/certifications.js` and automatically show a Verify button only when `verifyUrl` is provided.

## Follow-up Recommendations

- Store actual certificate images under `assets/` using kebab-case names without spaces.
- Keep file names and `src` paths exactly matched in case for Linux servers.
- Provide verification URLs where available to enable the Verify button.
- During development, keep the dev server logs open to catch 404s early.
