# Notepad

A WordPress journal that looks like a spiral notebook laid open on a wooden desk. The photographs, coffee cup, and paper textures are part of the original design.

![Notepad in Persian, with paper tabs, a spiral binding, and a sidebar on a wooden desk](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Setup

Download the repository ZIP. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, then activate **Notepad**. The theme was tested with WordPress 7.2 and PHP 8.5 and requires PHP 8.2 or later.

If you are replacing an older installation, back up the site and keep the existing theme folder name. WordPress uses it to associate saved theme settings and menu assignments with the theme.

Set the site name, tagline, logo, and site icon in WordPress. Assign a primary menu and add optional widgets to **Sidebar**. The `navigation` menu location from older copies still works.

Posts support categories, tags, featured images, and threaded comments. Use the block editor or the classic editor. If another plugin handles descriptions, you can disable the theme’s meta description with the `notepad_meta_description` filter.

## Demo

Import [`demo/content.xml`](demo/content.xml) on a test site with **Tools → Import → WordPress**. Set the home page to **Your latest posts** and assign the sample pages to your primary menu. Choose **فارسی** to match the screenshot.

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. The theme follows the site’s reading direction and translates interface labels. To add a language, start with [`languages/notepad.pot`](languages/notepad.pot). Translate your menu labels and content in WordPress.

## About this theme

Analytics, advertising, and personal account links from the private copy were removed. The site’s existing media, posts, menus, and sidebar widgets remain yours to manage.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [GNU General Public License v3.0](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [ClassicWeb](https://github.com/arazgray/classicweb)
