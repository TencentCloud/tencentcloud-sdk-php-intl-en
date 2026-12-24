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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAIGWMAG request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getMagId() Obtain <p>MAG ID</p>
 * @method void setMagId(string $MagId) Set <p>MAG ID</p>
 * @method string getName() Obtain <p>MAG name.</p>
 * @method void setName(string $Name) Set <p>MAG name.</p>
 * @method array getModelNames() Obtain <p>List of model names.</p>
 * @method void setModelNames(array $ModelNames) Set <p>List of model names.</p>
 * @method string getDescription() Obtain <p>MAG description.</p>
 * @method void setDescription(string $Description) Set <p>MAG description.</p>
 * @method array getAllowedModels() Obtain <p>Model and provider details.</p>
 * @method void setAllowedModels(array $AllowedModels) Set <p>Model and provider details.</p>
 */
class ModifyAIGWMAGRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MAG ID</p>
     */
    public $MagId;

    /**
     * @var string <p>MAG name.</p>
     */
    public $Name;

    /**
     * @var array <p>List of model names.</p>
     */
    public $ModelNames;

    /**
     * @var string <p>MAG description.</p>
     */
    public $Description;

    /**
     * @var array <p>Model and provider details.</p>
     */
    public $AllowedModels;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $MagId <p>MAG ID</p>
     * @param string $Name <p>MAG name.</p>
     * @param array $ModelNames <p>List of model names.</p>
     * @param string $Description <p>MAG description.</p>
     * @param array $AllowedModels <p>Model and provider details.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("MagId",$param) and $param["MagId"] !== null) {
            $this->MagId = $param["MagId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }
    }
}
