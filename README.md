<p align="center">
  <picture>
    <source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset=".github/assets/loop-dark-still.webp">
    <source media="(prefers-reduced-motion: reduce)" srcset=".github/assets/loop-light-still.webp">
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/loop-dark.webp">
    <img src=".github/assets/loop-light.webp" alt="Looping 3D animation: blocks turn between plain letters and French letters with accents" width="480">
  </picture>
</p>

<h1 align="center">French language pack for f-commerce</h1>

<p align="center">Français for the whole shop and the admin, down to the order statuses, countries and regions.</p>

<p align="center">
  <a href="https://github.com/fossasoft/f-commerce-french/releases/latest"><img src="https://img.shields.io/github/v/release/fossasoft/f-commerce-french?style=flat-square&label=release&color=171717&labelColor=52525b" alt="Latest release"></a>
  <a href="https://f-commerce.io"><img src="https://img.shields.io/badge/f--commerce-2.1.0%20or%20newer-171717?style=flat-square&labelColor=52525b" alt="f-commerce: 2.1.0 or newer"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/licence-GPL--3.0-171717?style=flat-square&labelColor=52525b" alt="licence: GPL-3.0"></a>
</p>

<p align="center">
  <a href="https://f-commerce.io">f-commerce.io</a> ·
  <a href="https://docs.f-commerce.io/languages">Documentation</a> ·
  <a href="https://github.com/fossasoft/f-commerce-french/releases/latest">Download</a> ·
  <a href="https://github.com/fossasoft/f-commerce-french/issues">Report a problem</a> ·
  <a href="https://fossasoft.com">Fossasoft</a>
</p>

```sh
php fc package github https://github.com/fossasoft/f-commerce-french
```

## What it does

| | |
|---|---|
| **The shop** | Every page, message and email your customers see |
| **The admin** | Every screen, for you and your team |
| **Shop data** | French names for order statuses, countries, zones, stock statuses and the rest |
| **Side by side** | Keep English, or any other language, next to it. Visitors switch with the flag menu. |
| **Updates** | Follows the releases of f-commerce, and updates like an extension |

## Install

A new f-commerce shop starts in English. Install this pack to add French.

**In the admin**

1. Open **Extensions > Installer > Add from GitHub** and paste:

   ```text
   https://github.com/fossasoft/f-commerce-french
   ```

2. Open **Extensions > Extensions > Languages** and press **Install** beside French.

**From a file:** download `french.fcmod.zip` from the [languages page](https://docs.f-commerce.io/languages) or from the [latest release](https://github.com/fossasoft/f-commerce-french/releases/latest) and upload it in **Extensions > Installer**.

To open the shop in French first, choose it as the default language in **System > Settings**. More about languages: [docs.f-commerce.io/languages](https://docs.f-commerce.io/languages).

## Update

**Extensions > Installer > Check** looks for a new release here, then press **Update**. To update by itself, turn on **Automatic updates** for the package and schedule this from the shop's folder:

```sh
php fc package auto-update
```

## Found a wrong word?

[Open an issue](https://github.com/fossasoft/f-commerce-french/issues) with the page and the text you would write. The words themselves are here, in [`french`](french), and pull requests are welcome.

## For developers

The texts are in [`french`](french). The tool that checks and builds the pack is in the f-commerce repository. Clone both next to each other, then:

```sh
cd f-commerce
node tools/language-pack/pack.mjs check ../f-commerce-french/french   # lists texts that are still missing
node tools/language-pack/pack.mjs build ../f-commerce-french/french   # makes dist/french.fcmod.zip
```

The pack gets the version of that f-commerce. Publish `french.fcmod.zip` and its `.sha256` in a release here, with the same version as the tag.

To make a pack for another language, see [Make a language pack](https://docs.f-commerce.io/languages).

## More for your shop

| | |
|---|---|
| Payments | [Piraeus Bank](https://github.com/fossasoft/f-commerce-piraeus-bank) · [myPOS](https://github.com/fossasoft/f-commerce-mypos) |
| Couriers | [ACS Courier](https://github.com/fossasoft/f-commerce-acs-courier) · [ELTA Courier](https://github.com/fossasoft/f-commerce-elta-courier) |
| Marketplaces and feeds | [Skroutz](https://github.com/fossasoft/f-commerce-skroutz) · [BestPrice](https://github.com/fossasoft/f-commerce-bestprice) · [Product Feeds](https://github.com/fossasoft/f-commerce-product-feeds) |
| Analytics and ads | [Google Analytics and Ads](https://github.com/fossasoft/f-commerce-google) · [Meta Pixel](https://github.com/fossasoft/f-commerce-meta) · [TikTok Pixel](https://github.com/fossasoft/f-commerce-tiktok) |
| Search | [Smart Search](https://github.com/fossasoft/f-commerce-smart-search) |
| Alerts | [Telegram Alerts](https://github.com/fossasoft/f-commerce-telegram) |

The extensions that come with the shop are in the [catalog](https://f-commerce.io/marketplace).

## Licence

[GNU GPL version 3](LICENSE.md). The pack is made by Fossasoft. The words of the text editor are from CKEditor. The notice about the legal guarantee is the official one of [Regulation (EU) 2025/1960](https://eur-lex.europa.eu/eli/reg_impl/2025/1960/oj), © European Union.

---

<p align="center">
  Made by <a href="https://fossasoft.com">Fossasoft</a> for <a href="https://f-commerce.io">f-commerce</a>, the free, open source shop you host yourself.<br>
  <a href="https://github.com/fossasoft/f-commerce">Source code</a> · <a href="https://docs.f-commerce.io">Documentation</a> · <a href="https://demo.f-commerce.io">Live demo</a> · <a href="https://discord.gg/4hR8AMYH6">Discord</a>
</p>
