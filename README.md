# Notepad

The original wooden desk, spring binding, paper tabs, and sidebar.

## Screenshots

### English (LTR)

![Notepad in English on WordPress 7.2](docs/restored-en.png)

### فارسی (RTL)

![Notepad in Persian on WordPress 7.2](docs/restored.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `notepad` directory name so WordPress retains the theme’s saved settings.

Assign a menu to **Navigation Menu** and add widgets to **Sidebar**. The pen-desk artwork uses the theme’s bundled images. Choose a site logo to replace the portrait shown beside the notebook.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

### Compatibility and original design

- Published the classic theme from the original local source.
- Restored the desk artwork and the original portrait. WordPress's Site Logo can override the bundled portrait.
- Removed the old advertising and tracking code and the dependency on unavailable image URLs.
- The footer caches its word count and clears it when posts are saved or deleted.
- Registered the navigation menu and sidebar with WordPress. Added document titles, site icons, feeds, descriptions, and core comment forms and replies.

### English and Persian

- Localized search, the author bio, dates, copyright, and navigation arrows. Persian mode uses Persian digits for the blog statistics.
- The tabs and page links read in the site’s direction. The spring and portrait stay in place as parts of the desk artwork; the sidebar sits below the notebook on phones.

### Screenshots and packaging

- Added English and Persian demo imports and fresh captures on WordPress 7.2 and PHP 8.5. The original screenshot is kept in `docs/`.
- Added version and requirement headers, Araz Gray’s author details, and the `notepad/` folder in the installable ZIP.

[Restoration #1](https://github.com/arazgray/notepad/pull/1) · [Bilingual demos #2](https://github.com/arazgray/notepad/pull/2)

## Notes

The portrait fallback comes from the archived original site. The layout no longer depends on the old site’s unavailable image URLs, advertising, or tracking scripts.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [ClassicWeb](https://github.com/arazgray/classicweb)
