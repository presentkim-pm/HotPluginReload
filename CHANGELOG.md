# Changelog

## 3.0.0 (2026-12-01)

### ⚠️ Breaking changes
- Players are no longer transferred by this plugin. Install
  [AutoRejoin](https://github.com/presentkim-pm/AutoRejoin) `2.1.0` or higher, which transfers them while the server
  shuts down and lets you set the address for servers behind a domain or a proxy. A notice is logged when it is not
  installed.

### ✨ Features
- `config.yml` with `check-interval` (default `1.0` seconds, was a fixed `0.5`) and `quiet-period` (default `3.0`
  seconds).

### 🐛 Fixes
- The server could restart in the middle of an upload, as soon as the first part of the file was written. It now
  restarts only after the files stay unchanged for the quiet period (3 seconds by default), and a change that is
  reverted within that time does not restart it.
- Disabling the plugin waited for the current check to finish; the watching thread now wakes up as soon as it is shut
  down.

### 🔄 Changes
- Only the files whose size or modification time changed are hashed again, instead of hashing every file in the
  plugins directory on every check.

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/HotPluginReload/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.

### 🔄 Changes
- `composer.json` added (Composer is only used for development and testing); `plugin.yml` has
  `src-namespace-prefix` and the sources are flattened into `src/`.
- PHPUnit tests for `FileHash` / `FileUpdate`, and CI / release workflows.

### 🐛 Fixes
- Players could not be transferred when the external IP could not be resolved (`Internet::getIP()` returns `false`);
  it falls back to localhost.
- Disabling the plugin before it was fully enabled threw an error because `notifierId` was uninitialized.
- Hashing a file that was removed while scanning raised a warning, and a directory removed while scanning discarded the
  hashes collected so far.
- A second wake-up of the sleeper notifier after the thread was released threw an error.
