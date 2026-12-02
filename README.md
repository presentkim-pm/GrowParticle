<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <h3>GrowParticle</h3>
  <p align="center">
    A plugin that shows particles as blocks grow!

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

## About The Project

✔️ Shows the crop growth particle (like using bone meal) whenever a crop, sapling or other plant grows.
<br> ✔️ Each player can turn the particle on / off for themselves with `/growparticle`.
<br> ✔️ The setting is saved per player and kept across restarts.

##

-----

## Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  1) Download `GrowParticle.phar` from [GitHub Releases][releases-url]
  2) Move the downloaded `.phar` file to the server's **/plugins/** folder
  3) Restart the server
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` is kept on
    the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/GrowParticle/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

##

-----

## Commands

| Command         | Description                                      | Permission         |
|-----------------|--------------------------------------------------|--------------------|
| `/growparticle [on\|off]` | Turn the grow particle on or off for yourself; toggles when `on` / `off` is omitted (in-game only) | `growparticle.cmd` (default: everyone) |
| `/feedbacksound [on\|off\|volume <0~1>]` | Turn the feedback sounds of plugins on or off for yourself, or set their volume (shared by every plugin that uses play-sound-utils; registered once) | |

The command is autocompleted in the Bedrock client. Toggling shows the new state on the action bar and plays a click
sound to you. The sound follows your `/feedbacksound` setting (on/off and volume).

## Languages

Messages and the command description are shown in each player's own language: English (`eng`) and Korean (`kor`).
Other languages fall back to English. Add a language by adding `resources/locale/<code>.ini`.

## Data

The players who turned the particle off are saved to `plugins/GrowParticle/disable_players.json` when the plugin is
disabled. Players are identified by their XUID, or by their name when the server runs in offline mode (no XUID).

##

-----

## License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information

##

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/GrowParticle?display_name=tag&style=for-the-badge&label=VERSION

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/GrowParticle.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/GrowParticle.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/GrowParticle/stargazers

[releases-url]: https://github.com/presentkim-pm/GrowParticle/releases

[issues-url]: https://github.com/presentkim-pm/GrowParticle/issues

[license-url]: https://github.com/presentkim-pm/GrowParticle/blob/main/LICENSE
