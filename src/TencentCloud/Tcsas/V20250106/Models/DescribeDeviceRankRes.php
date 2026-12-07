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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Response of the query for mini program and mini game rankings by device count.
 *
 * @method array getActiveDeviceRank() Obtain <p>Rankings by number of active devices.</p>
 * @method void setActiveDeviceRank(array $ActiveDeviceRank) Set <p>Rankings by number of active devices.</p>
 * @method array getNewDeviceRank() Obtain <p>Rankings by number of new devices.</p>
 * @method void setNewDeviceRank(array $NewDeviceRank) Set <p>Rankings by number of new devices.</p>
 */
class DescribeDeviceRankRes extends AbstractModel
{
    /**
     * @var array <p>Rankings by number of active devices.</p>
     */
    public $ActiveDeviceRank;

    /**
     * @var array <p>Rankings by number of new devices.</p>
     */
    public $NewDeviceRank;

    /**
     * @param array $ActiveDeviceRank <p>Rankings by number of active devices.</p>
     * @param array $NewDeviceRank <p>Rankings by number of new devices.</p>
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
        if (array_key_exists("ActiveDeviceRank",$param) and $param["ActiveDeviceRank"] !== null) {
            $this->ActiveDeviceRank = [];
            foreach ($param["ActiveDeviceRank"] as $key => $value){
                $obj = new DescribeDeviceRankData();
                $obj->deserialize($value);
                array_push($this->ActiveDeviceRank, $obj);
            }
        }

        if (array_key_exists("NewDeviceRank",$param) and $param["NewDeviceRank"] !== null) {
            $this->NewDeviceRank = [];
            foreach ($param["NewDeviceRank"] as $key => $value){
                $obj = new DescribeDeviceRankData();
                $obj->deserialize($value);
                array_push($this->NewDeviceRank, $obj);
            }
        }
    }
}
