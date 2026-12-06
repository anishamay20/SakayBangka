# SakayBangka

SakayBangka helps passengers find boat schedules, island routes, port locations, and travel announcements.

## Website sections

- Home page and route highlights
- Boat schedule search
- Routes and destinations
- Port locations and maps
- Travel announcements
- Admin dashboard at `admin/login.php`

The passenger-facing pages share a dark, responsive layout inspired by the Figma route-card design. Admin tools for schedules, routes, ports, and announcements are available after login.

## Firebase setup

1. Install the PHP Firestore dependency with `composer install`.
2. Set `FIREBASE_PROJECT_ID` to your Firebase project ID.
3. Configure `GOOGLE_APPLICATION_CREDENTIALS` to point to a Firebase service-account JSON file. If it is unset, the app looks for `firebase-credentials.json` in the project root.
4. Keep service-account credentials out of Git and outside the public web root where your hosting setup allows it.

For hosting that does not provide Composer, run `composer install` locally and upload the generated `vendor` directory with the site. Verify that the hosting account's PHP version and required extensions are compatible with the Google Cloud Firestore PHP library.
