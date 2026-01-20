# UCP PHP SDK

**Official PHP library for the Universal Commerce Protocol (UCP).**

## Overview

This repository contains the PHP SDK for the [Universal Commerce Protocol (UCP)](https://ucp.dev). It provides PHP models and utilities for UCP schemas, making it easy to build UCP-compliant applications in PHP.

## Installation

Install the SDK using Composer:

```bash
composer require lorenzomar/ucp-php-sdk
```

## Requirements

- PHP 8.1 or higher

## Usage

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use UCP\Models\Capability;

// Example: Working with UCP models
// More examples coming soon as models are generated
```

## Development

### Prerequisites

- PHP 8.1 or higher
- Composer

### Installing Dependencies

```bash
composer install
```

### Running Tests

```bash
composer test
```

## Features

- **Type-Safe Models:** Strongly-typed PHP classes for all UCP schemas
- **PSR-4 Autoloading:** Standard PHP autoloading for easy integration
- **Well Documented:** Comprehensive documentation and examples
- **Actively Maintained:** Regular updates to match UCP specification changes

## Key Capabilities

The SDK supports all UCP capabilities:

- **Checkout:** Facilitates checkout sessions including cart management and tax calculation
- **Identity Linking:** OAuth 2.0-based authorization flows
- **Order:** Webhook-based order lifecycle event handling
- **Payment Token Exchange:** Secure payment token and credential exchange

## Documentation

For comprehensive documentation about the Universal Commerce Protocol:

- 📚 [UCP Documentation](https://ucp.dev)
- 📋 [UCP Specification](https://ucp.dev/specification/overview)
- 🎬 [Sample Implementations](https://github.com/Universal-Commerce-Protocol/samples)
- 🧪 [Conformance Tests](https://github.com/Universal-Commerce-Protocol/conformance)

## Contributing

We welcome community contributions! Please see the [UCP Contribution Guide](https://github.com/Universal-Commerce-Protocol/ucp/blob/main/CONTRIBUTING.md) for details.

## License

UCP is an open-source project under the [Apache License 2.0](LICENSE).

## Support

- 💬 [GitHub Discussions](https://github.com/Universal-Commerce-Protocol/ucp/discussions)
- 🐛 [Issue Tracker](https://github.com/lorenzomar/ucp-php-sdk/issues)
- 📖 [Documentation](https://ucp.dev)

## Related Projects

- [UCP Specification](https://github.com/Universal-Commerce-Protocol/ucp)
- [UCP Python SDK](https://github.com/Universal-Commerce-Protocol/python-sdk)
- [UCP JavaScript SDK](https://github.com/Universal-Commerce-Protocol/js-sdk)