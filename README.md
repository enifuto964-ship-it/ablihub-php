# `ablihub/ablihub` — Official PHP SDK for AbliHub (`abli-1`)

Zero-dependency PHP Composer library for **[AbliHub](https://abliteratedhub.com)** — anonymous, zero-log OpenAI-compatible inference powered by **`abli-1` (Abli-1 Uncensored Core)** with refusal vectors removed directly at the weight level (*Abliteration*).

* **Official Website & 1-Click API Token:** https://abliteratedhub.com
* **API Documentation (`/v1/chat/completions` & `/v1/responses`):** https://abliteratedhub.com/docs
* **Native Desktop IDE (Windows / macOS / Linux):** https://abliteratedhub.com/client
* **LLM Token & KV Cache Cost Calculator:** https://abliteratedhub.com/token-calculator
* **SillyTavern Setup Guide:** https://abliteratedhub.com/sillytavern

## Installation

```bash
composer require ablihub/ablihub
```

## Quickstart

```php
<?php
require 'vendor/autoload.php';

use AbliHub\AbliHubClient;

$client = new AbliHubClient('ah-live-YOUR_TOKEN');

// Check remaining USD balance
print_r($client->balance());

// Run uncensored reasoning & code auditing
echo $client->chat('Audit this PHP PDO wrapper for SQL injection and race conditions.');
```

## Features
- **Weight-Level Abliteration (`abli-1`):** Deep Reasoning, Tool Calling, and Multimodal Vision without false-positive safety refusals.
- **Zero Registration & Zero Data Retention:** 1-click cryptographic token (`ah-live-...`) — no email, no phone, no KYC, zero prompt logging.
- **Pay-As-You-Go:** Non-expiring balance starting from $2 with automatic 70% KV prompt cache savings.

## License
MIT
