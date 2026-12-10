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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Asset tag query result (element of the Items list of the GetAssetTags API)
 *
 * @method string getAssetType() Obtain Asset type. It corresponds to Items[].AssetType returned by SearchAsset.
 * @method void setAssetType(string $AssetType) Set Asset type. It corresponds to Items[].AssetType returned by SearchAsset.
 * @method string getAssetGuid() Obtain Asset global ID. It corresponds to Items[].AssetGuid returned by SearchAsset.
 * @method void setAssetGuid(string $AssetGuid) Set Asset global ID. It corresponds to Items[].AssetGuid returned by SearchAsset.
 * @method array getTags() Obtain List of asset-level tags mounted on the asset
 * @method void setTags(array $Tags) Set List of asset-level tags mounted on the asset
 */
class AssetTagsResult extends AbstractModel
{
    /**
     * @var string Asset type. It corresponds to Items[].AssetType returned by SearchAsset.
     */
    public $AssetType;

    /**
     * @var string Asset global ID. It corresponds to Items[].AssetGuid returned by SearchAsset.
     */
    public $AssetGuid;

    /**
     * @var array List of asset-level tags mounted on the asset
     */
    public $Tags;

    /**
     * @param string $AssetType Asset type. It corresponds to Items[].AssetType returned by SearchAsset.
     * @param string $AssetGuid Asset global ID. It corresponds to Items[].AssetGuid returned by SearchAsset.
     * @param array $Tags List of asset-level tags mounted on the asset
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
        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new AssetTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
