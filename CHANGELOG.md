# Changelog

## 0.33.1 — 2026-12-12

### Changed

- The changelog shown in Joomla’s update manager now comes from GitHub and is always current.
- Update information for the JSprocket Pro add-on is published in the `updates/` folder of this repository.

## 0.33.0 — 2026-12-12

### Added

- Portfolio: new theme “Slider”. Projects slide in rows, with filter and pop-up like the grid.
- Portfolio Grid and Slider: “Text position” – below the picture as a card, or on the picture (always visible or when hovering). The designs Light, Dark and Custom show on the cards below the picture.

### Changed

- Filter buttons follow the design Dark (Portfolio, Mosaic, Slider).
- Clearer option names and help texts for the portfolio text position.

## 0.32.3 — 2026-12-11

### Changed

- Ready for future Joomla versions: request data is read the way Joomla 6 recommends.
- Layout and design previews in the backend are embedded as plain SVG.
- Every PHP file carries the GPL licence header. The package passes the official JED Checker without findings.

## 0.32.2 — 2026-12-11

Changes since 0.30.0.

### Security

- Articles in a category whose parent category is unpublished are no longer delivered.
- Publishing a widget requires the permission “Edit State”, also when saving the form.
- Stricter handling of external content, e-mail addresses and picture addresses.

### Added

- Every widget now uses one of three designs: Light, Dark or Custom.
- Common option “Heading” for entry titles: H1 to H6.
- Icon picker: choose icons from a searchable list instead of typing class names.
- Slideshow: field behind the text with its own colour and opacity.
- Progress, Tabs and Timeline: switch for the background.

### Changed

- Clearer Tables with a highlighted plan; Video shows video and text in one card; Mosaic is now for cards, Gallery for pictures.
- Themes that looked the same were removed. Widgets that used one of them switch to the matching theme.
- Options are shown only where they have an effect; times are entered in seconds; filters look the same in all layouts.
- Documentation completely revised, with new pictures for every theme.

### Fixed

- Portfolio: the pop-up opens again for entries that link to another website.
- Progress rings: long texts fit into the ring. Headlines: the date is hidden on phones.
- Invalid requests show “page not found” instead of an error.

## 0.25.1 — 2026-12-08

### Added

- 23 content layouts for Joomla 5 and 6, with own entries and image folders as free content sources.
- Current layout designs and colour controls for Lists, Tabs, Tables, Quotes, Counter, Events, Portfolio and Strips.
- Updated user documentation with all layout references and installation instructions.

### Changed

- First release in the Ewando Software Solution LLC repository; publisher details are Ewando LLC and jsprocket.com.
- The Free package installs the component, module and content plugin together and uses the public Joomla update feed on jsprocket.com.

### Notes

- Requires Joomla 5.0 or newer, or Joomla 6, and PHP 8.2 or newer.
- JSprocket Pro content-source plugins are a separate paid add-on and are not included in this Free download.

