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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPlatformMiddlewareEnvs request structure.
 *
 * @method string getZoneId() Obtain Site ID. It must be explicitly specified and contain at least one non-whitespace character.
 * @method void setZoneId(string $ZoneId) Set Site ID. It must be explicitly specified and contain at least one non-whitespace character.
 * @method array getEnvs() Obtain Complete list of target environment variables, with a maximum of 64 entries. Pass an empty array to clear all variables.
 * @method void setEnvs(array $Envs) Set Complete list of target environment variables, with a maximum of 64 entries. Pass an empty array to clear all variables.
 */
class ModifyPlatformMiddlewareEnvsRequest extends AbstractModel
{
    /**
     * @var string Site ID. It must be explicitly specified and contain at least one non-whitespace character.
     */
    public $ZoneId;

    /**
     * @var array Complete list of target environment variables, with a maximum of 64 entries. Pass an empty array to clear all variables.
     */
    public $Envs;

    /**
     * @param string $ZoneId Site ID. It must be explicitly specified and contain at least one non-whitespace character.
     * @param array $Envs Complete list of target environment variables, with a maximum of 64 entries. Pass an empty array to clear all variables.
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = [];
            foreach ($param["Envs"] as $key => $value){
                $obj = new PlatformMiddlewareEnvItem();
                $obj->deserialize($value);
                array_push($this->Envs, $obj);
            }
        }
    }
}
