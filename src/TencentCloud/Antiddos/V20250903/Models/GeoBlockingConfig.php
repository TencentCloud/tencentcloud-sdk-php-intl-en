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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Region blocking configuration.
 *
 * @method array getGeoCode() Obtain <p>List of regions to block. Two-letter codes compliant with the <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2"> ISO 3166-1 alpha-2 </a> standard are used.</p>
 * @method void setGeoCode(array $GeoCode) Set <p>List of regions to block. Two-letter codes compliant with the <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2"> ISO 3166-1 alpha-2 </a> standard are used.</p>
 */
class GeoBlockingConfig extends AbstractModel
{
    /**
     * @var array <p>List of regions to block. Two-letter codes compliant with the <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2"> ISO 3166-1 alpha-2 </a> standard are used.</p>
     */
    public $GeoCode;

    /**
     * @param array $GeoCode <p>List of regions to block. Two-letter codes compliant with the <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2"> ISO 3166-1 alpha-2 </a> standard are used.</p>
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
        if (array_key_exists("GeoCode",$param) and $param["GeoCode"] !== null) {
            $this->GeoCode = $param["GeoCode"];
        }
    }
}
