# Changelog

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/GrowParticle/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.
- On servers without XUID authentication (offline mode), players are now identified by their name instead of all
  sharing one setting. Their entries in `disable_players.json` are saved as `name:<lowercase name>`.

### 🔄 Changes
- `composer.json` added (Composer is only used for development and testing); `plugin.yml` has
  `src-namespace-prefix`, and the sources moved from `src/kim/present/growparticle/` to `src/`.
- The particle packet is built with the BedrockProtocol 64 `SpawnParticleEffectPacket::create()`.
- The player settings moved into a testable `ViewerSettings` class. `disable_players.json` now stores XUIDs as strings
  (the old numeric form is still read).
- PHPUnit tests for the settings and the particle packet, plus a class load test.
- A `README.md` and this changelog were added.

### 🐛 Fixes
- Offline mode servers: every player has an empty XUID, so one player toggling the particle changed it for all of them.
- `disable_players.json` containing values other than strings / numbers was passed to `array_fill_keys()` unchecked
  (an array to string conversion warning); such a file is now reported as unreadable and is not overwritten.
