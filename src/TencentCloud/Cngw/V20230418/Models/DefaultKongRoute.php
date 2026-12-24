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
 * Default Kong route. Currently, it is used only in LLM ModelAPI-related interfaces.
 *
 * @method string getName() Obtain <p>Service name.</p>
 * @method void setName(string $Name) Set <p>Service name.</p>
 * @method string getID() Obtain <p>Service ID.</p>
 * @method void setID(string $ID) Set <p>Service ID.</p>
 * @method array getMethods() Obtain <p>HTTP Method</p>
 * @method void setMethods(array $Methods) Set <p>HTTP Method</p>
 * @method array getPaths() Obtain <p>Http Path</p>
 * @method void setPaths(array $Paths) Set <p>Http Path</p>
 */
class DefaultKongRoute extends AbstractModel
{
    /**
     * @var string <p>Service name.</p>
     */
    public $Name;

    /**
     * @var string <p>Service ID.</p>
     */
    public $ID;

    /**
     * @var array <p>HTTP Method</p>
     */
    public $Methods;

    /**
     * @var array <p>Http Path</p>
     */
    public $Paths;

    /**
     * @param string $Name <p>Service name.</p>
     * @param string $ID <p>Service ID.</p>
     * @param array $Methods <p>HTTP Method</p>
     * @param array $Paths <p>Http Path</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Methods",$param) and $param["Methods"] !== null) {
            $this->Methods = $param["Methods"];
        }

        if (array_key_exists("Paths",$param) and $param["Paths"] !== null) {
            $this->Paths = $param["Paths"];
        }
    }
}
