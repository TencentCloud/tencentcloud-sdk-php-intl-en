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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Version Control - Zone Array
 *
 * @method string getRegion() Obtain Zone name, for example, ap-beijing
 * @method void setRegion(string $Region) Set Zone name, for example, ap-beijing
 * @method string getRegionName() Obtain Zone name, for example, bj
 * @method void setRegionName(string $RegionName) Set Zone name, for example, bj
 * @method string getRegionStatus() Obtain Zone availability. When at least one availability zone in the zone is available for sale, the value is Available. Otherwise, it is Unavailable.
 * @method void setRegionStatus(string $RegionStatus) Set Zone availability. When at least one availability zone in the zone is available for sale, the value is Available. Otherwise, it is Unavailable.
 * @method array getZones() Obtain Availability Zone Array
 * @method void setZones(array $Zones) Set Availability Zone Array
 * @method string getRegionCnName() Obtain Zone name (Chinese), for example, Guangzhou
 * @method void setRegionCnName(string $RegionCnName) Set Zone name (Chinese), for example, Guangzhou
 */
class AvailableRegion extends AbstractModel
{
    /**
     * @var string Zone name, for example, ap-beijing
     */
    public $Region;

    /**
     * @var string Zone name, for example, bj
     */
    public $RegionName;

    /**
     * @var string Zone availability. When at least one availability zone in the zone is available for sale, the value is Available. Otherwise, it is Unavailable.
     */
    public $RegionStatus;

    /**
     * @var array Availability Zone Array
     */
    public $Zones;

    /**
     * @var string Zone name (Chinese), for example, Guangzhou
     */
    public $RegionCnName;

    /**
     * @param string $Region Zone name, for example, ap-beijing
     * @param string $RegionName Zone name, for example, bj
     * @param string $RegionStatus Zone availability. When at least one availability zone in the zone is available for sale, the value is Available. Otherwise, it is Unavailable.
     * @param array $Zones Availability Zone Array
     * @param string $RegionCnName Zone name (Chinese), for example, Guangzhou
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
        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("RegionName",$param) and $param["RegionName"] !== null) {
            $this->RegionName = $param["RegionName"];
        }

        if (array_key_exists("RegionStatus",$param) and $param["RegionStatus"] !== null) {
            $this->RegionStatus = $param["RegionStatus"];
        }

        if (array_key_exists("Zones",$param) and $param["Zones"] !== null) {
            $this->Zones = [];
            foreach ($param["Zones"] as $key => $value){
                $obj = new AvailableZone();
                $obj->deserialize($value);
                array_push($this->Zones, $obj);
            }
        }

        if (array_key_exists("RegionCnName",$param) and $param["RegionCnName"] !== null) {
            $this->RegionCnName = $param["RegionCnName"];
        }
    }
}
