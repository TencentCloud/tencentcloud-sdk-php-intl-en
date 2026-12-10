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
 * ExportYaml response
 *
 * @method string getYamlContent() Obtain <p>YAML</p>
 * @method void setYamlContent(string $YamlContent) Set <p>YAML</p>
 * @method string getAssetType() Obtain <p>Type.</p>
 * @method void setAssetType(string $AssetType) Set <p>Type.</p>
 * @method string getAssetName() Obtain <p>Name.</p>
 * @method void setAssetName(string $AssetName) Set <p>Name.</p>
 */
class ExportYamlRsp extends AbstractModel
{
    /**
     * @var string <p>YAML</p>
     */
    public $YamlContent;

    /**
     * @var string <p>Type.</p>
     */
    public $AssetType;

    /**
     * @var string <p>Name.</p>
     */
    public $AssetName;

    /**
     * @param string $YamlContent <p>YAML</p>
     * @param string $AssetType <p>Type.</p>
     * @param string $AssetName <p>Name.</p>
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
        if (array_key_exists("YamlContent",$param) and $param["YamlContent"] !== null) {
            $this->YamlContent = $param["YamlContent"];
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("AssetName",$param) and $param["AssetName"] !== null) {
            $this->AssetName = $param["AssetName"];
        }
    }
}
