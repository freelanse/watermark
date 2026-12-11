# Khilinski Watermark

**Version: 2.0.3**

**Водяные знаки для WordPress / Advanced image and text watermarking for WordPress.**

- Автор / Author: khilinski
- Сайт / Website: https://khilinski.com
- YouTube: https://www.youtube.com/@khilinski
- Text domain: `watermark-khilinski`
- PHP: 7.0+
- WordPress: 5.8+
- License: GPL-3.0-or-later

## Русский

Khilinski Watermark добавляет графические и текстовые водяные знаки к изображениям WordPress. Плагин поддерживает автоматическую обработку при загрузке, пакетное нанесение и восстановление оригиналов, индивидуальное исключение файлов, а также сохранение решения о водяном знаке при редактировании и обрезке изображений в Gutenberg и медиатеке.

Дополнительно доступны WebP и AVIF, если серверная библиотека GD поддерживает чтение и запись соответствующего формата. Для WebP и AVIF можно независимо настроить качество выходного изображения.

Полное описание, инструкции и список изменений находятся в `readme.txt`.

## English

Khilinski Watermark adds image and text watermarks to WordPress media. It supports automatic watermarking on upload, bulk apply/restore tools, per-image exclusions, and preservation of the original watermark decision when images are edited or cropped in Gutenberg and the Media Library.

WebP and AVIF are enabled when the server's GD library supports decoding and encoding the relevant format. Output quality can be configured independently for each format.

See `readme.txt` for the full feature list, installation instructions, FAQ and changelog.

## 2.0.2

- Fixed reliable registration of the internal `watermark` post type on every request, independently of PHPDoc hook discovery.
- Added safe watermark-count handling to prevent undefined `publish` status warnings in the dashboard and metaboxes.


## 2.0.3

- Added complete bundled Russian translation files.
- Ensured all plugin UI strings use the `watermark-khilinski` text domain.
- Fixed dynamic translated labels and plural strings.
