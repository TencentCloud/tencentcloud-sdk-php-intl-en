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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateStorage request structure.
 *
 * @method integer getSubAppId() Obtain <b>Video-on-demand (VOD) Professional Edition [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method void setSubAppId(integer $SubAppId) Set <b>Video-on-demand (VOD) Professional Edition [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method string getStorageRegion() Obtain Storage region must be a region supported by the system.
You can query ALL storage regions and regions of the storage bucket that have already been enabled via the [DescribeStorageRegions](https://www.tencentcloud.com/document/product/266/72480?from_cn_redirect=1) API.
 * @method void setStorageRegion(string $StorageRegion) Set Storage region must be a region supported by the system.
You can query ALL storage regions and regions of the storage bucket that have already been enabled via the [DescribeStorageRegions](https://www.tencentcloud.com/document/product/266/72480?from_cn_redirect=1) API.
 * @method string getStorageName() Obtain Storage name.
<li>Only lowercase letters, digits, hyphens "-" and their combinations are supported;</li>
<li>Storage naming cannot begin or end with "-".</li>
<li>The maximum length of a storage name is 64 characters.</li>
 * @method void setStorageName(string $StorageName) Set Storage name.
<li>Only lowercase letters, digits, hyphens "-" and their combinations are supported;</li>
<li>Storage naming cannot begin or end with "-".</li>
<li>The maximum length of a storage name is 64 characters.</li>
 */
class CreateStorageRequest extends AbstractModel
{
    /**
     * @var integer <b>Video-on-demand (VOD) Professional Edition [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     */
    public $SubAppId;

    /**
     * @var string Storage region must be a region supported by the system.
You can query ALL storage regions and regions of the storage bucket that have already been enabled via the [DescribeStorageRegions](https://www.tencentcloud.com/document/product/266/72480?from_cn_redirect=1) API.
     */
    public $StorageRegion;

    /**
     * @var string Storage name.
<li>Only lowercase letters, digits, hyphens "-" and their combinations are supported;</li>
<li>Storage naming cannot begin or end with "-".</li>
<li>The maximum length of a storage name is 64 characters.</li>
     */
    public $StorageName;

    /**
     * @param integer $SubAppId <b>Video-on-demand (VOD) Professional Edition [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     * @param string $StorageRegion Storage region must be a region supported by the system.
You can query ALL storage regions and regions of the storage bucket that have already been enabled via the [DescribeStorageRegions](https://www.tencentcloud.com/document/product/266/72480?from_cn_redirect=1) API.
     * @param string $StorageName Storage name.
<li>Only lowercase letters, digits, hyphens "-" and their combinations are supported;</li>
<li>Storage naming cannot begin or end with "-".</li>
<li>The maximum length of a storage name is 64 characters.</li>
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("StorageRegion",$param) and $param["StorageRegion"] !== null) {
            $this->StorageRegion = $param["StorageRegion"];
        }

        if (array_key_exists("StorageName",$param) and $param["StorageName"] !== null) {
            $this->StorageName = $param["StorageName"];
        }
    }
}
