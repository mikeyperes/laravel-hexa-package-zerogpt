<?php

declare(strict_types=1);

namespace hexa_package_zerogpt\Http\Controllers;

use hexa_core\Library\ServiceSettings\ServiceSettingsController;
use hexa_package_zerogpt\Services\SettingsService;

/** ZeroGPT's settings page, saving and test button: Core's shared ones, with ZeroGPT's settings. */
final class SettingsController extends ServiceSettingsController
{
    /** Gives Core's page ZeroGPT's settings. */
    public function __construct(SettingsService $settings)
    {
        parent::__construct($settings);
    }
}
