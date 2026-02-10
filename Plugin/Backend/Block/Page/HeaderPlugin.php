<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\AdminBranding\Plugin\Backend\Block\Page;

use Hryvinskyi\AdminBranding\Api\ConfigInterface;
use Hryvinskyi\AdminBranding\Model\Config\Backend\Image;
use Magento\Backend\Block\Page\Header;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Plugin to replace the admin logo with custom branding images.
 */
class HeaderPlugin
{
    /**
     * @param ConfigInterface $config Admin branding configuration
     * @param RequestInterface $request HTTP request
     * @param StoreManagerInterface $storeManager Store manager for media URL
     */
    public function __construct(
        private readonly ConfigInterface $config,
        private readonly RequestInterface $request,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Replace the admin logo source with a custom uploaded image.
     *
     * @param Header $subject Header block instance
     * @return void
     * @throws NoSuchEntityException
     */
    public function beforeToHtml(Header $subject): void
    {
        if (!$this->config->isEnabled()) {
            return;
        }

        if ($this->isAuthPage()) {
            if ($this->config->isLoginLogoEnabled()) {
                $logo = $this->config->getLoginLogo();
                if ($logo) {
                    $subject->setData('logo_image_src', $this->getMediaUrl($logo));
                }
            }
        } else {
            if ($this->config->isMenuLogoEnabled()) {
                $logo = $this->config->getMenuLogo();
                if ($logo) {
                    $subject->setData('logo_image_src', $this->getMediaUrl($logo));
                }
            }
        }
    }

    /**
     * Bypass theme file resolution when the logo source is already a full URL.
     *
     * @param Header $subject Header block instance
     * @param string $fileId File identifier passed to getViewFileUrl
     * @param array<string, mixed> $params View file params
     * @return array{0: string, 1: array<string, mixed>}|null
     */
    public function beforeGetViewFileUrl(Header $subject, string $fileId, array $params = []): ?array
    {
        if ($subject->getShowPart() === 'logo' && str_starts_with($fileId, 'http')) {
            $subject->setData('branding_logo_url', $fileId);
        }

        return null;
    }

    /**
     * Return the media URL directly instead of a resolved theme file path.
     *
     * @param Header $subject Header block instance
     * @param string $result Resolved file URL
     * @return string
     */
    public function afterGetViewFileUrl(Header $subject, string $result): string
    {
        $brandingUrl = $subject->getData('branding_logo_url');
        if ($brandingUrl) {
            $subject->unsetData('branding_logo_url');

            return $brandingUrl;
        }

        return $result;
    }

    /**
     * Check if the current page is an admin auth page (login, forgot password).
     *
     * @return bool
     */
    private function isAuthPage(): bool
    {
        $fullActionName = $this->request->getFullActionName();

        return str_starts_with((string)$fullActionName, 'adminhtml_auth_');
    }

    /**
     * Build the full media URL for an uploaded branding image.
     *
     * @param string $file Relative file path within the upload directory
     * @return string
     * @throws NoSuchEntityException
     */
    private function getMediaUrl(string $file): string
    {
        $mediaUrl = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl . Image::UPLOAD_DIR . '/' . $file;
    }
}
