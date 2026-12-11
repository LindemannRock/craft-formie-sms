![Formie SMS](docs/images/hero.webp)

# Formie SMS Plugin for Craft CMS

[![Latest Version](https://img.shields.io/packagist/v/lindemannrock/craft-formie-sms.svg)](https://packagist.org/packages/lindemannrock/craft-formie-sms)
[![Craft CMS](https://img.shields.io/badge/Craft%20CMS-5.12.6%2B-orange.svg)](https://craftcms.com/)
[![Formie](https://img.shields.io/badge/Formie-4.2.1%2B-purple.svg)](https://verbb.io/craft-plugins/formie)
[![SMS Manager](https://img.shields.io/badge/SMS%20Manager-5.19.1%2B-green.svg)](https://github.com/LindemannRock/craft-sms-manager)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net/)
[![License](https://img.shields.io/packagist/l/lindemannrock/craft-formie-sms.svg)](LICENSE.md)

A Craft CMS plugin that integrates Verbb's Formie with SMS Manager, enabling SMS notifications on form submission with multi-provider support and language filtering.

## ⚠️ Pre-Release

This plugin is in active development and not yet available on the Craft Plugin Store. Features and APIs may change before the initial public release.

## Features

- **SMS on submission** — send a text message every time a Formie form is submitted
- **Hold notices** — see applicable sending holds beneath Sender ID when SMS Manager's status API is available
- **Sender selection** — pick a sender ID per form, grouped by provider, or follow the SMS Manager default
- **Dynamic recipients** — text static numbers or pull them from form fields with variables
- **Personalized messages** — build the message from submission data using Formie variables
- **Language filtering** — only send for submissions from a specific site language
- **Multi-provider** — sends through any provider configured in SMS Manager
- **Logs & analytics** — attempted sends appear in SMS Manager's SMS Logs and Analytics when enabled

## Requirements

- Craft CMS 5.12.6 or greater
- PHP 8.2 or greater
- [Formie](https://verbb.io/craft-plugins/formie) 4.2.1+ (required by Composer; install in CP)
- [SMS Manager](https://github.com/LindemannRock/craft-sms-manager) 5.19.1+ (required by Composer; install in CP)
- [LindemannRock Plugin Base](https://github.com/LindemannRock/craft-plugin-base) 5.41.1+ (required by Composer)

## Installation

### Via Composer

```bash
composer require lindemannrock/craft-formie-sms
```

```bash
php craft plugin/install formie-sms
```

### Using DDEV

```bash
ddev composer require lindemannrock/craft-formie-sms
```

```bash
ddev craft plugin/install formie-sms
```

## Documentation

Full documentation is available in the [docs](docs/) folder.

## Support

- **Issues**: [GitHub Issues](https://github.com/LindemannRock/craft-formie-sms/issues)
- **Email**: [support@lindemannrock.com](mailto:support@lindemannrock.com)

## License

This plugin is licensed under the MIT License. See [LICENSE.md](LICENSE.md) for details.

---

Developed by [LindemannRock](https://lindemannrock.com)

Built for use with [Formie](https://verbb.io/craft-plugins/formie) by Verbb and [SMS Manager](https://github.com/LindemannRock/craft-sms-manager)
