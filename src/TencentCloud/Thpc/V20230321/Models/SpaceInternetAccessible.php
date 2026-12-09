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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes the public network accessibility of the workspace, and declares the billing mode and maximum bandwidth for public network usage of the workspace.
 *
 * @method string getInternetChargeType() Obtain Network billing type
 * @method void setInternetChargeType(string $InternetChargeType) Set Network billing type
 * @method integer getInternetMaxBandwidthOut() Obtain Maximum public network outbound bandwidth. Default value: 0.
 * @method void setInternetMaxBandwidthOut(integer $InternetMaxBandwidthOut) Set Maximum public network outbound bandwidth. Default value: 0.
 * @method boolean getPublicIpAssigned() Obtain Whether to assign a public IP address.
 * @method void setPublicIpAssigned(boolean $PublicIpAssigned) Set Whether to assign a public IP address.
 * @method string getBandwidthPackageId() Obtain BWP ID
 * @method void setBandwidthPackageId(string $BandwidthPackageId) Set BWP ID
 */
class SpaceInternetAccessible extends AbstractModel
{
    /**
     * @var string Network billing type
     */
    public $InternetChargeType;

    /**
     * @var integer Maximum public network outbound bandwidth. Default value: 0.
     */
    public $InternetMaxBandwidthOut;

    /**
     * @var boolean Whether to assign a public IP address.
     */
    public $PublicIpAssigned;

    /**
     * @var string BWP ID
     */
    public $BandwidthPackageId;

    /**
     * @param string $InternetChargeType Network billing type
     * @param integer $InternetMaxBandwidthOut Maximum public network outbound bandwidth. Default value: 0.
     * @param boolean $PublicIpAssigned Whether to assign a public IP address.
     * @param string $BandwidthPackageId BWP ID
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
        if (array_key_exists("InternetChargeType",$param) and $param["InternetChargeType"] !== null) {
            $this->InternetChargeType = $param["InternetChargeType"];
        }

        if (array_key_exists("InternetMaxBandwidthOut",$param) and $param["InternetMaxBandwidthOut"] !== null) {
            $this->InternetMaxBandwidthOut = $param["InternetMaxBandwidthOut"];
        }

        if (array_key_exists("PublicIpAssigned",$param) and $param["PublicIpAssigned"] !== null) {
            $this->PublicIpAssigned = $param["PublicIpAssigned"];
        }

        if (array_key_exists("BandwidthPackageId",$param) and $param["BandwidthPackageId"] !== null) {
            $this->BandwidthPackageId = $param["BandwidthPackageId"];
        }
    }
}
