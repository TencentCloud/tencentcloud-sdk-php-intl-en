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
 * cls log region group information
 *
 * @method string getGroup() Obtain <p>Region group name.</p>
 * @method void setGroup(string $Group) Set <p>Region group name.</p>
 * @method array getStoreRegions() Obtain <p>Region information.</p>
 * @method void setStoreRegions(array $StoreRegions) Set <p>Region information.</p>
 */
class CLSRegionGroupInfo extends AbstractModel
{
    /**
     * @var string <p>Region group name.</p>
     */
    public $Group;

    /**
     * @var array <p>Region information.</p>
     */
    public $StoreRegions;

    /**
     * @param string $Group <p>Region group name.</p>
     * @param array $StoreRegions <p>Region information.</p>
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
        if (array_key_exists("Group",$param) and $param["Group"] !== null) {
            $this->Group = $param["Group"];
        }

        if (array_key_exists("StoreRegions",$param) and $param["StoreRegions"] !== null) {
            $this->StoreRegions = [];
            foreach ($param["StoreRegions"] as $key => $value){
                $obj = new CLSRegionInfo();
                $obj->deserialize($value);
                array_push($this->StoreRegions, $obj);
            }
        }
    }
}
