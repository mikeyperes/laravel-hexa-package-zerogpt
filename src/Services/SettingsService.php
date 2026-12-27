<?php

declare(strict_types=1);

namespace hexa_package_zerogpt\Services;

use hexa_core\Library\ServiceSettings\ServiceSettings;

/** ZeroGPT's settings: how to get its key, its two switches and its connection test, kept by Core's shared settings. */
final class SettingsService extends ServiceSettings
{
    /** Names the service, what it needs and its test. */
    public function __construct(ZeroGptService $zerogpt)
    {
        parent::__construct(
            slug: 'zerogpt',
            title: 'ZeroGPT',
            intro: 'Says how much of a text AI wrote. While it is on, it is included in pipeline AI detection scans.',
            test: $zerogpt->testConnection(...),
            credential: ['key' => 'api_key', 'label' => 'ZeroGPT API Key', 'help' => 'Get your API key from the ZeroGPT dashboard after subscribing to an API plan.'],
            extraView: 'zerogpt::settings.links',
            steps: [
                'Create an account at [zerogpt.com](https://www.zerogpt.com/my-account?register=true).',
                'Subscribe to an API plan at [Pricing](https://www.zerogpt.com/pricing#api) and add funds. Pay-as-you-go: from $0.034/1000 words. No free API tier (free web UI only).',
                'Copy your API key from the dashboard.',
            ],
            switches: ['debug_mode' => ['label' => 'Debug Mode', 'help' => 'Sends only first 3 sentences to save API credits.']],
        );
    }
}
