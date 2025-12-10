# Adding Certifications

1. Add the certificate image to `assets/` using a descriptive filename.
2. Open `js/certifications.js` and append a new object to the `data` array with:
   - `title`
   - `organization`
   - `date` (readable string)
   - `credentialId` (optional)
   - `verifyUrl` (optional)
   - `image` (path in `assets/`)
3. The component renders automatically on page load and matches existing styling.
4. When more than six items are queued in the data array, a Load More button appears.
5. To add verification links, set `verifyUrl`. The button will show only when provided.
6. Images are observed by the existing lazy-loading logic. No extra changes are needed.

Example entry:
```
{
  title: 'Example Title',
  organization: 'Issuer Name',
  date: 'Jan 1, 2026',
  credentialId: 'ABC-123',
  verifyUrl: 'https://verify.example.com/ABC-123',
  image: 'assets/Example Title.png'
}
```
