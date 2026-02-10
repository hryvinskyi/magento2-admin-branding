<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\AdminBranding\Model\Config\Backend;

use Magento\Config\Model\Config\Backend\Image as MagentoImage;

/**
 * Backend model for admin branding image upload.
 */
class Image extends MagentoImage
{
    public const UPLOAD_DIR = 'hryvinskyi_admin_branding';

    /**
     * Return path to directory for upload file.
     *
     * @return string
     */
    protected function _getUploadDir(): string
    {
        return $this->_mediaDirectory->getAbsolutePath(
            $this->_appendScopeInfo(self::UPLOAD_DIR)
        );
    }

    /**
     * Add scope info to the upload directory path.
     *
     * @return bool
     */
    protected function _addWhetherScopeInfo(): bool
    {
        return true;
    }

    /**
     * Get allowed file extensions for upload.
     *
     * @return array<int, string>
     */
    protected function _getAllowedExtensions(): array
    {
        return ['jpg', 'jpeg', 'gif', 'png', 'svg'];
    }
}
