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

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/notepad.pot`](languages/notepad.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

- Restored the desk artwork and the original portrait. WordPress's Site Logo can override the bundled portrait.
- Removed the old advertising and tracking code and the dependency on unavailable image URLs.
- The footer caches its word count and clears it when posts are saved or deleted. Persian mode uses Persian digits for the blog statistics.
- Registered the navigation menu and sidebar with WordPress and switched to core comment forms and replies.

[Restoration PR #1](https://github.com/arazgray/notepad/pull/1)

## Notes

The portrait fallback comes from the archived original site. The layout no longer depends on the old site’s unavailable image URLs, advertising, or tracking scripts.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [ClassicWeb](https://github.com/arazgray/classicweb)
