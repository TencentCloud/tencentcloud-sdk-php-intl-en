<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Workspace system disk configuration
 *
 * @method string getDiskType() Obtain System disk type. For restrictions on system disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <ul><li>LOCAL_BASIC: local disk</li><li>LOCAL_SSD: local SSD disk</li><li>CLOUD_BASIC: basic cloud disk</li><li>CLOUD_SSD: SSD cloud disk</li><li>CLOUD_PREMIUM: premium cloud disk</li><li>CLOUD_BSSD: general-purpose SSD cloud disk</li><li>CLOUD_HSSD: enhanced SSD cloud disk</li><li>CLOUD_TSSD: ultra-fast SSD cloud disk</li></ul>Default value: the disk type currently in stock.
 * @method void setDiskType(string $DiskType) Set System disk type. For restrictions on system disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <ul><li>LOCAL_BASIC: local disk</li><li>LOCAL_SSD: local SSD disk</li><li>CLOUD_BASIC: basic cloud disk</li><li>CLOUD_SSD: SSD cloud disk</li><li>CLOUD_PREMIUM: premium cloud disk</li><li>CLOUD_BSSD: general-purpose SSD cloud disk</li><li>CLOUD_HSSD: enhanced SSD cloud disk</li><li>CLOUD_TSSD: ultra-fast SSD cloud disk</li></ul>Default value: the disk type currently in stock.
 * @method integer getDiskSize() Obtain System disk size, in GB. Default value: 50.
 * @method void setDiskSize(integer $DiskSize) Set System disk size, in GB. Default value: 50.
 */
class SpaceSystemDisk extends AbstractModel
{
    /**
     * @var string System disk type. For restrictions on system disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <ul><li>LOCAL_BASIC: local disk</li><li>LOCAL_SSD: local SSD disk</li><li>CLOUD_BASIC: basic cloud disk</li><li>CLOUD_SSD: SSD cloud disk</li><li>CLOUD_PREMIUM: premium cloud disk</li><li>CLOUD_BSSD: general-purpose SSD cloud disk</li><li>CLOUD_HSSD: enhanced SSD cloud disk</li><li>CLOUD_TSSD: ultra-fast SSD cloud disk</li></ul>Default value: the disk type currently in stock.
     */
    public $DiskType;

    /**
     * @var integer System disk size, in GB. Default value: 50.
     */
    public $DiskSize;

    /**
     * @param string $DiskType System disk type. For restrictions on system disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <ul><li>LOCAL_BASIC: local disk</li><li>LOCAL_SSD: local SSD disk</li><li>CLOUD_BASIC: basic cloud disk</li><li>CLOUD_SSD: SSD cloud disk</li><li>CLOUD_PREMIUM: premium cloud disk</li><li>CLOUD_BSSD: general-purpose SSD cloud disk</li><li>CLOUD_HSSD: enhanced SSD cloud disk</li><li>CLOUD_TSSD: ultra-fast SSD cloud disk</li></ul>Default value: the disk type currently in stock.
     * @param integer $DiskSize System disk size, in GB. Default value: 50.
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }
    }
}
