<p align="center">
  <img src="./aceviewport-logo.svg" alt="AceViewport" width="220">
</p>

<h3 align="center">More code. Less scrolling.</h3>

<p align="center">
  Dynamic viewport sizing and automatic word wrap for Ace editors<br>
  in MODX Revolution, keeping your Manager tree and toolbar always accessible.
</p>

<p align="center">
  Designed and developed by
  <a href="https://metododisegno.com">Andrea Pettirossi</a>
</p>

---

<h2 align="center">Same screen. Four times the code.</h2>

<p align="center">
  <img src="./aceviewport-before-after.gif"
       alt="AceViewport before and after comparison in MODX Revolution"
       width="100%">
</p>

<p align="center">
  <em>From 12 to 48 visible lines of code in this example.
  Same viewport, same editor, same workflow.</em>
</p>

---

## Install or upgrade

Release candidate 1.0.0-rc1 targets MODX Revolution 3 with the Ace Extra and a modern browser. Ace is a separate installation. The previous beta was tested with MODX 3.2.0 and Ace 1.9.8-pl. Test this candidate on staging first.

1. Back up your staging site and note any custom settings. Disable manual editor sizing plugins. Keep an existing AceViewport package installed for an upgrade.
2. In Extras → Installer, select Upload a package and choose `aceviewport-1.0.0-rc1.transport.zip`. Alternatively, copy the intact archive to `core/packages/` and select Search Locally for Packages.
3. Check the version and choose Install. Clear the MODX cache and reopen the form.

## Configure

Filter System Settings by the namespace `aceviewport`. Clear the cache and reopen the editor after changes.

| Key after the namespace | Default | Effect |
|---|---|---|
| enabled | Yes | Enable managed editors |
| word_wrap | Yes | Wrap long lines visually. No follows the native Ace preference |
| template_enabled | Yes | Templates |
| chunk_enabled | Yes | Chunks |
| snippet_enabled | Yes | Snippets |
| plugin_enabled | Yes | Plugins |
| tv_enabled | Yes | Ace Template Variables on resource forms |
| element_offset | 100 | CSS pixels reserved on element forms |
| tv_offset | 180 | CSS pixels reserved on resource forms |

Increase an offset for a shorter editor. The minimum height follows the viewport minus the offset, with a 160px floor. Taller native editors can stay taller. Multiple TVs stack vertically. AceViewport leaves Ace settings and source line breaks intact.

## Verify the candidate

- Upgrade from beta 2 with a custom element offset of 150. Verify one plugin and nine settings in three groups. Check that the offset stays at 150.
- On a fresh installation check both default offsets, all five editor types, hidden TV tabs, window resizing and entering and leaving fullscreen.
- Check settings in English, Italian and Spanish. Toggle chunk support independently. Test word wrap with the native preference off. Save and reopen a disposable chunk to check line breaks.
- To restore native editing, turn off AceViewport and reload after clearing cache. For full removal, use Uninstall in the Installer and verify the plugin, namespace, settings and component files are gone. Keep a backup for restoring prior settings.

Include MODX and Ace versions, browser, zoom and reproduction steps when reporting a problem. Redact private code and site details from screenshots.

## Build

Run `php build.php /path/to/modx` from this directory using CLI PHP with ZIP support and a disposable MODX 3 development installation. The builder embeds fit.js in plugin.php and packages the lexicons and migration. It replaces existing build output with the same signature in the active workspace packages directory.

[Release history](CHANGELOG.txt) · [MIT License](LICENSE) · © 2026 Andrea Pettirossi

## Related projects

[**modSaveState**](https://github.com/andreapettirossi/modSaveState) — Know when it's saved.

A visual save status indicator for MODX Revolution, providing immediate feedback on unsaved changes, saving progress and successful saves across the Manager.
