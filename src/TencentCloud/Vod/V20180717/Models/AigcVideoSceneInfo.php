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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Scenario-based AIGC image generation configuration.
 *
 * @method string getType() Obtain AI video generation scenario type. Valid values:
- product_showcase: 360-degree product showcase.
 * @method void setType(string $Type) Set AI video generation scenario type. Valid values:
- product_showcase: 360-degree product showcase.
 * @method ProductShowcaseConfig getProductShowcaseConfig() Obtain Product showcase parameters.
 * @method void setProductShowcaseConfig(ProductShowcaseConfig $ProductShowcaseConfig) Set Product showcase parameters.
 * @method CharacterSceneConfig getCharacterSceneConfig() Obtain <p>Character scenario parameter configuration.</p>
 * @method void setCharacterSceneConfig(CharacterSceneConfig $CharacterSceneConfig) Set <p>Character scenario parameter configuration.</p>
 */
class AigcVideoSceneInfo extends AbstractModel
{
    /**
     * @var string AI video generation scenario type. Valid values:
- product_showcase: 360-degree product showcase.
     */
    public $Type;

    /**
     * @var ProductShowcaseConfig Product showcase parameters.
     */
    public $ProductShowcaseConfig;

    /**
     * @var CharacterSceneConfig <p>Character scenario parameter configuration.</p>
     */
    public $CharacterSceneConfig;

    /**
     * @param string $Type AI video generation scenario type. Valid values:
- product_showcase: 360-degree product showcase.
     * @param ProductShowcaseConfig $ProductShowcaseConfig Product showcase parameters.
     * @param CharacterSceneConfig $CharacterSceneConfig <p>Character scenario parameter configuration.</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("ProductShowcaseConfig",$param) and $param["ProductShowcaseConfig"] !== null) {
            $this->ProductShowcaseConfig = new ProductShowcaseConfig();
            $this->ProductShowcaseConfig->deserialize($param["ProductShowcaseConfig"]);
        }

        if (array_key_exists("CharacterSceneConfig",$param) and $param["CharacterSceneConfig"] !== null) {
            $this->CharacterSceneConfig = new CharacterSceneConfig();
            $this->CharacterSceneConfig->deserialize($param["CharacterSceneConfig"]);
        }
    }
}
