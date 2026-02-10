<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\AdminBranding\Api;

/**
 * Admin branding configuration interface.
 */
interface ConfigInterface
{
    /**
     * Check if the module is enabled.
     *
     * @return bool
     */
    public function isEnabled(): bool;

    /**
     * Check if login logo replacement is enabled.
     *
     * @return bool
     */
    public function isLoginLogoEnabled(): bool;

    /**
     * Get the login logo filename.
     *
     * @return string|null
     */
    public function getLoginLogo(): ?string;

    /**
     * Check if menu logo replacement is enabled.
     *
     * @return bool
     */
    public function isMenuLogoEnabled(): bool;

    /**
     * Get the menu logo filename.
     *
     * @return string|null
     */
    public function getMenuLogo(): ?string;

    /**
     * Check if additional text is enabled on the login page.
     *
     * @return bool
     */
    public function isAdditionalTextEnabled(): bool;

    /**
     * Get the additional text content.
     *
     * @return string|null
     */
    public function getAdditionalText(): ?string;

    /**
     * Check if demo credentials display is enabled.
     *
     * @return bool
     */
    public function isDemoCredentialsEnabled(): bool;

    /**
     * Get the demo login username.
     *
     * @return string|null
     */
    public function getDemoLogin(): ?string;

    /**
     * Get the demo login password.
     *
     * @return string|null
     */
    public function getDemoPassword(): ?string;
}
