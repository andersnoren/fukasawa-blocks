=== Fukasawa Blocks ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A masonry blog theme for photographers and collectors, rebuilt from the classic Fukasawa theme as a block theme.

== Description ==

Fukasawa Blocks is a masonry blog theme for photographers and collectors, rebuilt from the classic Fukasawa theme as a block theme. It keeps the white sidebar, the boxed site title and the photos in their original proportions, and lets you edit every part of it in the Site Editor. The sidebar stays in view while you scroll, and a “Load more” button adds older posts to the page. It comes with seven color schemes, including three dark ones, and six sets of fonts that you can combine with any of them. It includes almost 30 patterns: five layouts for lists of posts, About and Contact pages, a photo essay, and sections for the sidebar and footer. Posts with the Aside, Gallery and Image formats have cards of their own, and single posts end with related posts from the same categories. Demo: https://fukasawa-blocks.andersnoren.se

== Installation ==

1. Make sure you’re running WordPress 7.2 or later.
2. Upload the theme.
3. Activate the theme.

== Frequently Asked Questions ==

= I’m switching from Fukasawa. What happens to my widgets? =
Block themes don’t have widget areas, so your Fukasawa widgets won’t show in Fukasawa Blocks. They aren’t deleted, though. WordPress keeps them, and they come back if you switch back to Fukasawa.

In Fukasawa Blocks, the sidebar and footer are template parts that you edit with blocks in the Site Editor (Appearance → Editor). The Widgets pattern category has more than a dozen ready-made sections for them, like recent posts, recent comments, tags, a calendar and an About box. There’s also a footer with three widgets, which you can choose under Design when the footer is selected.

= I’m switching from Fukasawa. Where are my gallery slideshows? =
Fukasawa Blocks doesn’t have a slideshow. In Fukasawa, posts with the Gallery format showed every image uploaded to the post, even if the images weren’t in the text. Fukasawa Blocks only shows what’s in the post. If images are missing from a post, add a Gallery block to it and pick them from the media library. They’re still there.

= Does Fukasawa Blocks support post formats? =
Yes. The Aside, Gallery and Image formats have cards of their own, and you can add cards for the other formats. You set a post’s format under Format in the post settings in the editor. The formats change how posts look in lists with cards:

* Aside: the card shows the whole post, without the title. It’s meant for short notes.
* Gallery: the image has a small icon in the corner, as a sign that there are more images in the post. This only works in the default list.
* Image: the card shows only the image, and the title appears on top of it when you hover over it.

The image is the post’s featured image, or the first image in the post if it doesn’t have one. If a Gallery post from Fukasawa doesn’t show an image, give it a featured image.

To change how the cards look, edit the template parts Post Preview: Aside, Post Preview: Gallery and Post Preview: Image in the Site Editor. The Site Editor shows the regular card for all posts in the list, but your site shows the right one for each format.

Posts with the other formats, like Video posts from Fukasawa, look like all other posts. To give a format its own card, create a template part in the Site Editor and name it Post Preview, followed by the name of the format in English, like Post Preview: Video. Your site uses it for all posts with that format in the default list.

= How do I use a logo? =
Open the Site Editor (Appearance → Editor), select the empty Site Logo block above the site title, and add your logo. To change the size of the logo, or to show it without the site title, choose “Edit original” in the sidebar. You can then change the settings of the Site Logo block, and remove the Site Title block below it.

= How do I change the colors? =
Open the Site Editor and go to Styles. There are seven color schemes, and you can change any of the colors. If you had your own accent color in Fukasawa, change the Accent color in the palette.

= Can visitors switch between light and dark colors? =
Yes, with my free plugin Lamplighter: https://wordpress.org/plugins/lamplighter/. It adds a Dark Mode Toggle block that switches between your site’s colors and the theme’s Dark color scheme. A good place for it is in the menu, or below the search field in the sidebar.

= How do I change the fonts? =
Open the Site Editor, go to Styles and choose “Browse styles”. There are six sets of fonts under Typography, and you can combine them with any of the color schemes:

* Hanken Grotesk, the default
* Instrument Serif in the titles, with Hanken Grotesk for the rest
* IBM Plex Sans
* Lato, the font in Fukasawa
* Source Serif in the text, with Hanken Grotesk for the rest
* Jost, a geometric font

Lato doesn’t have all the letters in some languages, like Czech, Hungarian, Romanian and Turkish. If you write in one of them, choose another set.

= How do I change how the posts are shown? =
Open the Site Editor, select the list of posts, and choose “Edit original” in the sidebar. Then select the Query Loop block, and choose “Change design” in the block toolbar. You can show the image first, last or as the background, show the title first, or leave out the excerpt.

= Why does a post without a featured image show an image? =
If a post doesn’t have a featured image, the lists show the first image in the post instead. To show another image, set a featured image for the post.

= Can I use page numbers instead of the “Load more” button? =
Yes. Open the Site Editor, select the list of posts, and choose “Edit original” in the sidebar. Then select the Pagination block below the posts, and change its style from “Load more” to “Default” under Styles in the block settings. You can then add the Page Numbers block to it.

= Where can I get support? =
Post your question in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/fukasawa-blocks/

= Where can I request a feature or report a bug? =
Open an issue in the Fukasawa Blocks GitHub repository: https://github.com/andersnoren/fukasawa-blocks

== Copyright ==

Fukasawa Blocks WordPress Theme, (C) 2026 Anders Norén.
Fukasawa Blocks is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Licenses ==

Fukasawa Blocks is derived from the Hemingway Blocks WordPress Theme, (C) 2026 Anders Norén, which is derived from the Twenty Twenty-Four WordPress Theme, (C) 2023 WordPress.org.

Fukasawa Blocks bundles the following resources:

Hanken Grotesk font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://github.com/marcologous/hanken-grotesk

IBM Plex Sans font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://github.com/IBM/plex

Instrument Serif font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Instrument+Serif

Jost font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Jost

Lato font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Lato

Source Serif 4 font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Source+Serif+4

Icons (assets/icons/)
Custom arrow, calendar, camera, chevron, comment, folder, gallery, image, location, plus, quotation mark and tag icons, made for Fukasawa Blocks and Hemingway Blocks by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

404 image (assets/images/404.svg)
The number 404, drawn with the Hanken Grotesk font.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Image placeholder (assets/images/placeholder.svg)
An image icon for posts without an image, made for Fukasawa Blocks.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Avatar placeholder image (assets/images/avatar.png)
A head and shoulders figure in a circle, made for Fukasawa Blocks.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

=== Images in screenshot.jpg ===

The images below are from the WordPress.org Photo Directory. Some of them also show as smaller, cropped images in the sidebar.
License: CC0 https://creativecommons.org/publicdomain/zero/1.0/

“Lisbon yellow tram – Eléctrico de Lisboa” by Marco Almeida
https://wordpress.org/photos/photo/164630c8cd/

A narrow, wet street between white buildings, by Imoto Hiroki
https://wordpress.org/photos/photo/66669d0b36/

A rock arch island off the coast of Nusa Penida, by Hardeep Asrani
https://wordpress.org/photos/photo/3767d3599a/

A stack of four books on a wooden desk, by Faisal Ahammad
https://wordpress.org/photos/photo/667aedd41a/

“Train seats” by Paal Joachim Romdahl
https://wordpress.org/photos/photo/47063503d6/

A wooden large format camera, by Nilo Velez
https://wordpress.org/photos/photo/911665fabb/

“An old typewriter” by Ivan Tsoma
https://wordpress.org/photos/photo/526651a304/

A pen on an open notebook, by David Chandra Purnama
https://wordpress.org/photos/photo/632620a981/

== Changelog ==

Version 0.9.2 (2027-01-01)
-------------------------
- The same fixes as in 1.0.1, which is waiting for its review on WordPress.org.
- Fixed: older featured images could be small and blurry after switching from another theme, like Fukasawa.
- Fixed: the theme could show the wrong menu after switching from a classic theme, on sites with more than one menu.
- Fixed: a long name or word in the comments could make the page scroll sideways on phones.
- Fixed: avatars that can’t be loaded no longer push the commenter’s name aside.
- Added: posts with the Aside format have a title for screen readers in the list of posts.

Version 0.9.1 (2026-12-29)
-------------------------
- Added five color schemes with more color in the backgrounds: Paper, Marigold, Blush, Forest and Midnight.
- Removed the Burnt Orange, Green and Plum color schemes. If your site uses one of them, it keeps its colors.

Version 0.9.0 (2026-12-29)
-------------------------
- Initial release.
- Pre-release on GitHub, ahead of 1.0.0 on WordPress.org.

== Upgrade Notice ==

= 0.9.2 =
Fixes for featured images and menus when switching from another theme, and for long names and avatars in comments.

= 0.9.1 =
Five new color schemes, which replace Burnt Orange, Green and Plum. If your site uses one of those, it keeps its colors.

= 0.9.0 =
Initial release.
