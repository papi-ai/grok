<?php

/*
 * This file is part of PapiAI,
 * A simple but powerful PHP library for building AI agents.
 *
 * (c) Marcello Duarte <marcello.duarte@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

use PapiAI\Core\Effort;
use PapiAI\Core\Exception\ConfigurationException;
use PapiAI\Core\Factory\ComposerDiscovery;
use PapiAI\Core\Http\Timeouts;
use PapiAI\Grok\GrokProvider;
use PapiAI\Grok\GrokProviderFactory;

describe('GrokProviderFactory', function () {
    beforeEach(function () {
        $this->factory = new GrokProviderFactory();
        $this->property = fn (object $provider, string $name): mixed => (fn () => $this->{$name})->call($provider);
    });

    it('is named after its package', function () {
        expect($this->factory->name())->toBe('grok');
        expect($this->factory->package())->toBe('papi-ai/grok');
    });

    it('is declared in composer.json, where discovery looks for it', function () {
        $manifest = json_decode((string) file_get_contents(__DIR__ . '/../../composer.json'), true);

        expect($manifest['name'])->toBe($this->factory->package());
        expect($manifest['type'])->toBe(ComposerDiscovery::PACKAGE_TYPE);
        expect($manifest['extra']['papi']['factory'])->toBe(GrokProviderFactory::class);
    });

    it('takes what the constructor takes', function () {
        expect(array_map(fn ($setting) => $setting->name, $this->factory->settings()))->toBe(['api_key', 'model', 'max_tokens', 'effort', 'connect_timeout', 'timeout', 'stream_idle_timeout']);
    });

    it('builds the provider from its settings', function () {
        $provider = $this->factory->create([
            'api_key' => 'k',
            'model' => 'custom-model',
            'max_tokens' => 1024,
            'effort' => 'high',
        ]);

        expect($provider)->toBeInstanceOf(GrokProvider::class);
        expect(($this->property)($provider, 'apiKey'))->toBe('k');
        expect(($this->property)($provider, 'defaultModel'))->toBe('custom-model');
        expect(($this->property)($provider, 'defaultMaxTokens'))->toBe(1024);
        expect(($this->property)($provider, 'defaultEffort'))->toBe(Effort::High);
    });

    it('leaves what it is not given to the provider\'s own defaults', function () {
        $provider = $this->factory->create(['api_key' => 'k']);

        expect(($this->property)($provider, 'defaultModel'))->toBe(GrokProvider::MODEL_GROK_4_7);
    });

    it('takes its timeouts from the settings, in seconds', function () {
        $provider = $this->factory->create(['api_key' => 'k', 'connect_timeout' => 5, 'timeout' => 120, 'stream_idle_timeout' => 30]);

        expect(($this->property)($provider, 'timeouts'))->toEqual(new Timeouts(connect: 5, total: 120, idle: 30));
    });

    it('keeps the usual timeouts when none is set', function () {
        expect(($this->property)($this->factory->create(['api_key' => 'k']), 'timeouts'))->toEqual(new Timeouts());
    });

    it('refuses to build without its required settings', function () {
        expect(fn () => $this->factory->create([]))
            ->toThrow(ConfigurationException::class, 'Provider "grok" needs the "api_key" setting');
    });
});
