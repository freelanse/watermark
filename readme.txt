=== Khilinski Watermark ===
Contributors: khilinski
Tags: watermark, image watermark, text watermark, photo protection, media library, webp, avif, bulk edit
Requires at least: 5.8
Requires PHP: 7.0
Stable tag: 2.0.3
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Languages: English (default), Russian (ru_RU)

Advanced image and text watermarking for WordPress. Protect uploaded images automatically or manually, preserve original files, and keep watermark settings when images are cropped or edited.

Расширенный плагин водяных знаков для WordPress. Автоматически защищайте изображения при загрузке или добавляйте водяные знаки вручную, сохраняйте оригиналы и настройки при обрезке и редактировании фотографий.

== Description ==

= English =

Khilinski Watermark helps protect images in your WordPress Media Library with image and text watermarks. Configure one or more watermarks, control their placement and appearance, apply them automatically during upload, or process existing images in bulk.

Key features:

* Image watermarks in JPG, PNG and GIF formats.
* Text watermarks with font, size, color, opacity and rotation controls.
* Watermark position, alignment, offsets and scaling modes.
* Automatic watermarking during image upload, with an upload-level on/off choice.
* Per-image exclusion: disable automatic watermarking for selected attachments.
* Watermark decisions are preserved when images are cropped or edited in the WordPress Media Library and Gutenberg, including REST-based edits.
* Optional original-image backups and restore tools.
* Apply or restore watermarks in bulk.
* Configure which image sizes, MIME types and post types are processed.
* Role-based permissions for creating, editing and applying watermarks.
* WebP and AVIF processing when the server's GD library supports both reading and writing the respective format, with separate output-quality controls.
* Developer filter: `watermark-khilinski/should_apply_auto_watermark`.

The plugin requires the PHP GD extension. WebP and AVIF availability depends on the GD build installed on your server.

Website: https://khilinski.com
YouTube: https://www.youtube.com/@khilinski

= Русский =

Khilinski Watermark защищает изображения в медиатеке WordPress с помощью графических и текстовых водяных знаков. Можно настроить положение, размер, прозрачность и масштабирование, автоматически добавлять водяной знак при загрузке или обрабатывать уже существующие изображения пакетно.

Основные возможности:

* Графические водяные знаки в форматах JPG, PNG и GIF.
* Текстовые водяные знаки: шрифт, размер, цвет, прозрачность и угол поворота.
* Настройка позиции, выравнивания, отступов и режима масштабирования.
* Автоматическое нанесение водяного знака при загрузке с возможностью отключить его для конкретной загрузки.
* Индивидуальное исключение изображений: для выбранных файлов можно полностью отключить автоматическое нанесение.
* Выбор «ставить / не ставить» сохраняется при обрезке и редактировании изображений в медиатеке и Gutenberg, в том числе через REST API.
* Резервные копии оригиналов и восстановление исходных изображений.
* Пакетное нанесение и восстановление водяных знаков.
* Выбор размеров изображений, MIME-типов и типов записей для обработки.
* Разграничение прав пользователей на создание, редактирование и применение водяных знаков.
* Поддержка WebP и AVIF, если установленная на сервере библиотека GD умеет читать и записывать соответствующий формат; отдельные настройки качества для каждого формата.
* Фильтр для разработчиков: `watermark-khilinski/should_apply_auto_watermark`.

Для работы необходим PHP GD. Поддержка WebP и AVIF зависит от комплектации GD на сервере.

Сайт: https://khilinski.com
YouTube: https://www.youtube.com/@khilinski

== Installation ==

1. Make a backup of your site and the current plugin directory.
2. If you are upgrading from a previous installation, deactivate the previous plugin before activating this package. Do not delete the Media Library or backup directory.
3. Upload the `watermark-khilinski` folder to `/wp-content/plugins/`.
4. Activate **Khilinski Watermark** in the WordPress Plugins screen.
5. Open **Tools → Khilinski Watermark** and review the existing watermark settings.

The plugin requires PHP 7.0 or newer, WordPress 5.8 or newer, and the PHP GD extension.

== Frequently Asked Questions ==

= Does the plugin modify the original image? =

The plugin can create an original-image backup before applying watermarks. Keep the backup option enabled if you need to restore the original image later.

= Will an image uploaded without a watermark receive one after cropping? =

No. The upload decision is inherited by derivative images created through supported WordPress editing flows. The per-image exclusion setting is inherited as well.

= Can I prevent watermarking for one image only? =

Yes. Open the image details in the Media Library and enable **Do not apply automatic watermarks to this image**.

= Does the plugin support WebP and AVIF? =

Yes, provided that the server's GD installation has both the decoder and encoder functions for the relevant format. The formats are detected automatically; unsupported formats are not enabled.

= Can I apply watermarks to images that were uploaded earlier? =

Yes. Use the bulk tools on **Tools → Khilinski Watermark → Tools** or apply a watermark from the attachment edit screen.

= Can I restore the original image? =

Yes, if a backup was created before the watermark was applied. Use the restore action on the attachment edit screen or the bulk restore tool.

= Is the plugin compatible with PHP 7 and PHP 8? =

The code targets PHP 7.0 and newer and avoids syntax that requires PHP 8. PHP runtime tests should still be performed on the exact PHP version and GD build used by the hosting provider.

== Changelog ==

= 2.0.3 =
* Added complete Russian translation catalog and bundled PO/MO language files.
* Added the plugin text domain to all translated UI strings.
* Fixed untranslated dynamic accessibility labels in the watermarks dashboard.
* Added gettext context and plural translations for Russian.


= 2.0.2 =
* Fixed reliable registration of the internal `watermark` post type on every request, independently of PHPDoc hook discovery.
* Added safe watermark-count handling to prevent undefined `publish` status warnings in the dashboard and metaboxes.

= 2.0.1 =
* Fixed WordPress 6.7+ early translation loading notices by deferring translated plugin initialization until `init`.
* Prevented secondary header warnings caused by early translation output.



= 2.0.0 =

* Rebranded as Khilinski Watermark.
* Added a self-contained PSR-4 autoloader and internal singleton base; removed the external runtime packages.
* Added per-image exclusion from automatic watermarking.
* Per-image exclusion and upload watermark choice are inherited by edited and cropped copies.
* Added conditional WebP and AVIF processing when supported by GD, including independent output-quality settings.
* Updated the minimum PHP requirement to 7.0 and WordPress requirement to 5.8.
* Added Russian and English plugin descriptions and updated project links.
* Preserved legacy settings, watermark metadata and internal identifiers for upgrade compatibility.

= 1.0.13 =

* Fixed watermark decision inheritance when editing images from the Gutenberg editor.
* Derived attachments inherit the original image's automatic watermark setting.

= 1.0.12 =

* Fixed automatic watermark selection and image-size processing for WordPress 7.2 client-side uploads.
