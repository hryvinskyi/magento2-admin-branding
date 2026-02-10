<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\AdminBranding\ViewModel;

use Hryvinskyi\AdminBranding\Api\ConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * ViewModel providing admin login page branding data to templates.
 */
class LoginBranding implements ArgumentInterface
{
    /**
     * @param ConfigInterface $config Admin branding configuration
     */
    public function __construct(
        private readonly ConfigInterface $config
    ) {
    }

    /**
     * Check if the module is enabled.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    /**
     * Check if additional text should be displayed on the login page.
     *
     * @return bool
     */
    public function isAdditionalTextEnabled(): bool
    {
        return $this->config->isEnabled() && $this->config->isAdditionalTextEnabled();
    }

    /**
     * Get the additional text HTML content.
     *
     * @return string|null
     */
    public function getAdditionalText(): ?string
    {
        return $this->config->getAdditionalText();
    }

    /**
     * Check if demo credentials should be displayed on the login page.
     *
     * @return bool
     */
    public function isDemoCredentialsEnabled(): bool
    {
        return $this->config->isEnabled() && $this->config->isDemoCredentialsEnabled();
    }

    /**
     * Get the demo login username.
     *
     * @return string|null
     */
    public function getDemoLogin(): ?string
    {
        return $this->config->getDemoLogin();
    }

    /**
     * Get the demo login password.
     *
     * @return string|null
     */
    public function getDemoPassword(): ?string
    {
        return $this->config->getDemoPassword();
    }
}
