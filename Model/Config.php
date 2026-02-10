<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\AdminBranding\Model;

use Hryvinskyi\AdminBranding\Api\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Admin branding configuration.
 */
class Config implements ConfigInterface
{
    public const ENABLED = 'admin/hryvinskyi_admin_branding/enabled';
    public const LOGIN_LOGO_ENABLED = 'admin/hryvinskyi_admin_branding/login_logo_enabled';
    public const LOGIN_LOGO = 'admin/hryvinskyi_admin_branding/login_logo';
    public const MENU_LOGO_ENABLED = 'admin/hryvinskyi_admin_branding/menu_logo_enabled';
    public const MENU_LOGO = 'admin/hryvinskyi_admin_branding/menu_logo';
    public const ADDITIONAL_TEXT_ENABLED = 'admin/hryvinskyi_admin_branding/additional_text_enabled';
    public const ADDITIONAL_TEXT = 'admin/hryvinskyi_admin_branding/additional_text';
    public const DEMO_CREDENTIALS_ENABLED = 'admin/hryvinskyi_admin_branding/demo_credentials_enabled';
    public const DEMO_LOGIN = 'admin/hryvinskyi_admin_branding/demo_login';
    public const DEMO_PASSWORD = 'admin/hryvinskyi_admin_branding/demo_password';

    /**
     * @param ScopeConfigInterface $scopeConfig Scope configuration reader
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * @inheritDoc
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            static::ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @inheritDoc
     */
    public function isLoginLogoEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            static::LOGIN_LOGO_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @inheritDoc
     */
    public function getLoginLogo(): ?string
    {
        $value = $this->scopeConfig->getValue(
            static::LOGIN_LOGO,
            ScopeInterface::SCOPE_STORE
        );

        return $value ? (string)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function isMenuLogoEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            static::MENU_LOGO_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @inheritDoc
     */
    public function getMenuLogo(): ?string
    {
        $value = $this->scopeConfig->getValue(
            static::MENU_LOGO,
            ScopeInterface::SCOPE_STORE
        );

        return $value ? (string)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function isAdditionalTextEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            static::ADDITIONAL_TEXT_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @inheritDoc
     */
    public function getAdditionalText(): ?string
    {
        $value = $this->scopeConfig->getValue(
            static::ADDITIONAL_TEXT,
            ScopeInterface::SCOPE_STORE
        );

        return $value ? (string)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function isDemoCredentialsEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            static::DEMO_CREDENTIALS_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @inheritDoc
     */
    public function getDemoLogin(): ?string
    {
        $value = $this->scopeConfig->getValue(
            static::DEMO_LOGIN,
            ScopeInterface::SCOPE_STORE
        );

        return $value ? (string)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function getDemoPassword(): ?string
    {
        $value = $this->scopeConfig->getValue(
            static::DEMO_PASSWORD,
            ScopeInterface::SCOPE_STORE
        );

        return $value ? (string)$value : null;
    }
}
