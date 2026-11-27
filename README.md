<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/HotPluginReload/main/assets/icon.png" alt="Logo" width="80" height="80">
  <h3>HotPluginReload</h3>
  <p align="center">
    A plugin that automatically shuts down the server when the plugin files change!

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

- **What it does**
  - Watches the server's `plugins` directory and automatically shuts the server down when a plugin file is created,
    modified or deleted.
  - Players are transferred back to the server's address on shutdown, so they reconnect as soon as the server is up again
    (use it with a restart loop such as a start script).
- **Why it exists**
  - It's a bother to turn off the server every time you change the plugin code. Just use this plugin and the server
    restarts itself when the plugin file changes.

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `HotPluginReload.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` (PHP 8.x) is kept on
    the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/HotPluginReload/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### Notes

- Hidden files (starting with `.`) and backup files (ending with `~`) are ignored.
- The files are compared by their SHA-256 hash every `0.5` seconds, so only real content changes trigger a shutdown.
- The plugin only shuts the server down; to start it again, run the server in a loop (for example a start script that
  restarts the process after it exits).

---

### License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information.

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/HotPluginReload?display_name=tag&style=for-the-badge&label=VERSION

[release-badge]: https://img.shields.io/github/downloads/presentkim-pm/HotPluginReload/total?style=for-the-badge&label=GITHUB%20

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/HotPluginReload.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/HotPluginReload.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/HotPluginReload/stargazers

[releases-url]: https://github.com/presentkim-pm/HotPluginReload/releases

[issues-url]: https://github.com/presentkim-pm/HotPluginReload/issues

[license-url]: https://github.com/presentkim-pm/HotPluginReload/blob/main/LICENSE

[project-icon]: https://raw.githubusercontent.com/presentkim-pm/HotPluginReload/main/assets/icon.png
