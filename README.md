# PapiAI Grok Provider

[![CI](https://github.com/papi-ai/grok/workflows/CI/badge.svg)](https://github.com/papi-ai/grok/actions?query=workflow%3ACI) [![Latest Version](https://img.shields.io/packagist/v/papi-ai/grok.svg)](https://packagist.org/packages/papi-ai/grok) [![Total Downloads](https://img.shields.io/packagist/dt/papi-ai/grok.svg)](https://packagist.org/packages/papi-ai/grok) [![PHP Version](https://img.shields.io/packagist/php-v/papi-ai/grok.svg)](https://packagist.org/packages/papi-ai/grok) [![License](https://img.shields.io/packagist/l/papi-ai/grok.svg)](https://packagist.org/packages/papi-ai/grok)

Grok (xAI) provider for [PapiAI](https://github.com/papi-ai/papi-core) - A simple but powerful PHP library for building AI agents.

## Installation

```bash
composer require papi-ai/grok
```

## Usage

```php
use PapiAI\Core\Agent;
use PapiAI\Grok\GrokProvider;

$provider = new GrokProvider(
    apiKey: $_ENV['XAI_API_KEY'],
);

$agent = new Agent(
    provider: $provider,
    instructions: 'You are a helpful assistant.',
);

$response = $agent->run('Hello!');
echo $response->text;
```

## Available Models

```php
GrokProvider::MODEL_GROK_4_7  // 'grok-4.7' (default, flagship)
GrokProvider::MODEL_GROK_4_6  // 'grok-4.6'
GrokProvider::MODEL_GROK_4_5  // 'grok-4.5'
GrokProvider::MODEL_GROK_4_3  // 'grok-4.3'
```

The `MODEL_GROK_2`, `MODEL_GROK_3` and `MODEL_GROK_3_MINI` constants are still shipped but deprecated. Grok 2 is retired, and the Grok 3 pair was retired on 15 May 2026: requests silently redirect to `grok-4.3` and bill at its rates, so pin a live model explicitly.

## Endpoint

Chat, streaming and tool calling go through xAI's Responses API (`POST /v1/responses`), which xAI recommends; Chat Completions is legacy there. Each request carries the full conversation (`store: false`).

## Features

- Tool/function calling
- Vision/multimodal support
- Structured output (JSON mode)
- Streaming support

## Timeouts

A call is given up on after 10 seconds without a connection, or 600 seconds in all. A stream has
no total: it is given up on after 300 seconds of silence instead, so a long answer is never cut for
being long. Either way the provider throws `PapiAI\Core\Exception\TimeoutException`, a
`ProviderException`.

```php
use PapiAI\Core\Http\Timeouts;
use PapiAI\Grok\GrokProvider;

$provider = new GrokProvider(
    apiKey: $apiKey,
    timeouts: new Timeouts(connect: 5, total: 120, idle: 60),
);
```

By name, the settings are `connect_timeout`, `timeout` and `stream_idle_timeout`, in seconds.

The requests themselves go through core's `TransportInterface`. Pass `transport:` to the constructor
to stand in for the network in a test; see
[The Transport](https://github.com/papi-ai/papi-core#the-transport) in papi-core.

## Creating It by Name

An application that picks its provider from configuration can build this one without naming
its class:

```php
use PapiAI\Core\Factory\ComposerDiscovery;
use PapiAI\Core\Factory\ProviderRegistry;

$registry = new ProviderRegistry(new ComposerDiscovery());

$provider = $registry->create('grok', [
    'api_key' => $_ENV['XAI_API_KEY'],
]);
```

It takes `api_key` (required), `model`, `max_tokens` and `effort`. Anything it is not given falls
back to the constructor's defaults, and a missing or unknown setting throws `ConfigurationException`
before any request is made.

## License

MIT
