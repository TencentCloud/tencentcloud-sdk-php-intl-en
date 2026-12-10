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
 * Range partition.
 *
 * @method string getName() Obtain Partition name
 * @method void setName(string $Name) Set Partition name
 * @method Literal getLower() Obtain Lower bound.
 * @method void setLower(Literal $Lower) Set Lower bound.
 * @method Literal getUpper() Obtain Upper bound.
 * @method void setUpper(Literal $Upper) Set Upper bound.
 * @method array getProperties() Obtain Attribute.
 * @method void setProperties(array $Properties) Set Attribute.
 */
class RangePartition extends AbstractModel
{
    /**
     * @var string Partition name
     */
    public $Name;

    /**
     * @var Literal Lower bound.
     */
    public $Lower;

    /**
     * @var Literal Upper bound.
     */
    public $Upper;

    /**
     * @var array Attribute.
     */
    public $Properties;

    /**
     * @param string $Name Partition name
     * @param Literal $Lower Lower bound.
     * @param Literal $Upper Upper bound.
     * @param array $Properties Attribute.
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

        if (array_key_exists("Lower",$param) and $param["Lower"] !== null) {
            $this->Lower = new Literal();
            $this->Lower->deserialize($param["Lower"]);
        }

        if (array_key_exists("Upper",$param) and $param["Upper"] !== null) {
            $this->Upper = new Literal();
            $this->Upper->deserialize($param["Upper"]);
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }
    }
}
