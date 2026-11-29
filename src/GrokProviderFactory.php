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

namespace PapiAI\Grok;

use PapiAI\Core\Contracts\ProviderInterface;
use PapiAI\Core\Factory\AbstractProviderFactory;
use PapiAI\Core\Factory\Setting;
use PapiAI\Core\Factory\SettingValues;

/**
 * Builds a GrokProvider from plain settings, so an application can select it by name.
 */
final class GrokProviderFactory extends AbstractProviderFactory
{
    public function name(): string
    {
        return 'grok';
    }

    public function package(): string
    {
        return 'papi-ai/grok';
    }

    public function settings(): array
    {
        return [
            new Setting('api_key', true, 'xAI API key'),
            new Setting('model', false, 'Default model, used when a request names none'),
            new Setting('max_tokens', false, 'Default output ceiling, used when a request sets none'),
            new Setting('effort', false, 'Default reasoning effort, used when a request sets none'),
            ...$this->timeoutSettings(),
        ];
    }

    protected function build(SettingValues $values): ProviderInterface
    {
        return new GrokProvider(...$this->argumentsGiven([
            'apiKey' => $values->string('api_key'),
            'defaultModel' => $values->stringOrNull('model'),
            'defaultMaxTokens' => $values->intOrNull('max_tokens'),
            'defaultEffort' => $values->effort(),
            'timeouts' => $values->timeouts(),
        ]));
    }
}
