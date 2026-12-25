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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Notification asset scope
 *
 * @method integer getAssetRange() Obtain <p>Asset scope type (aligned with NotifyAssetRange)<br>Enumeration values:<br>1: All hosts (removable)<br>2: Selected hosts<br>3: Select by tag</p>
 * @method void setAssetRange(integer $AssetRange) Set <p>Asset scope type (aligned with NotifyAssetRange)<br>Enumeration values:<br>1: All hosts (removable)<br>2: Selected hosts<br>3: Select by tag</p>
 * @method array getInstanceIds() Obtain <p>List of selected host QUUIDs. It takes effect only when AssetRange=2.</p>
 * @method void setInstanceIds(array $InstanceIds) Set <p>List of selected host QUUIDs. It takes effect only when AssetRange=2.</p>
 * @method array getExcludedInstanceIds() Obtain <p>List of excluded host QUUIDs. It takes effect only when AssetRange=1</p>
 * @method void setExcludedInstanceIds(array $ExcludedInstanceIds) Set <p>List of excluded host QUUIDs. It takes effect only when AssetRange=1</p>
 * @method array getTagIds() Obtain <p>Security center tag ID list. It takes effect only when AssetRange=3.</p>
 * @method void setTagIds(array $TagIds) Set <p>Security center tag ID list. It takes effect only when AssetRange=3.</p>
 * @method array getCloudTags() Obtain <p>Tencent Cloud tag list. It takes effect only when AssetRange=3<br>Input limit: When AssetRange=3, TagIds and CloudTags cannot be empty at the same time</p>
 * @method void setCloudTags(array $CloudTags) Set <p>Tencent Cloud tag list. It takes effect only when AssetRange=3<br>Input limit: When AssetRange=3, TagIds and CloudTags cannot be empty at the same time</p>
 * @method array getProjectIds() Obtain <p>Project ID</p>
 * @method void setProjectIds(array $ProjectIds) Set <p>Project ID</p>
 */
class WebhookAssetScope extends AbstractModel
{
    /**
     * @var integer <p>Asset scope type (aligned with NotifyAssetRange)<br>Enumeration values:<br>1: All hosts (removable)<br>2: Selected hosts<br>3: Select by tag</p>
     */
    public $AssetRange;

    /**
     * @var array <p>List of selected host QUUIDs. It takes effect only when AssetRange=2.</p>
     */
    public $InstanceIds;

    /**
     * @var array <p>List of excluded host QUUIDs. It takes effect only when AssetRange=1</p>
     */
    public $ExcludedInstanceIds;

    /**
     * @var array <p>Security center tag ID list. It takes effect only when AssetRange=3.</p>
     */
    public $TagIds;

    /**
     * @var array <p>Tencent Cloud tag list. It takes effect only when AssetRange=3<br>Input limit: When AssetRange=3, TagIds and CloudTags cannot be empty at the same time</p>
     */
    public $CloudTags;

    /**
     * @var array <p>Project ID</p>
     */
    public $ProjectIds;

    /**
     * @param integer $AssetRange <p>Asset scope type (aligned with NotifyAssetRange)<br>Enumeration values:<br>1: All hosts (removable)<br>2: Selected hosts<br>3: Select by tag</p>
     * @param array $InstanceIds <p>List of selected host QUUIDs. It takes effect only when AssetRange=2.</p>
     * @param array $ExcludedInstanceIds <p>List of excluded host QUUIDs. It takes effect only when AssetRange=1</p>
     * @param array $TagIds <p>Security center tag ID list. It takes effect only when AssetRange=3.</p>
     * @param array $CloudTags <p>Tencent Cloud tag list. It takes effect only when AssetRange=3<br>Input limit: When AssetRange=3, TagIds and CloudTags cannot be empty at the same time</p>
     * @param array $ProjectIds <p>Project ID</p>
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
        if (array_key_exists("AssetRange",$param) and $param["AssetRange"] !== null) {
            $this->AssetRange = $param["AssetRange"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("ExcludedInstanceIds",$param) and $param["ExcludedInstanceIds"] !== null) {
            $this->ExcludedInstanceIds = $param["ExcludedInstanceIds"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("CloudTags",$param) and $param["CloudTags"] !== null) {
            $this->CloudTags = $param["CloudTags"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }
    }
}
