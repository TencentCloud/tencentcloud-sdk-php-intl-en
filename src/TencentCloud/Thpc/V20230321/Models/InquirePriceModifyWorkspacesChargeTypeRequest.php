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
 * InquirePriceModifyWorkspacesChargeType request structure.
 *
 * @method array getSpaceIds() Obtain <p>List of workspace IDs. The billing mode of workspaces in each request must be the same.</p>
 * @method void setSpaceIds(array $SpaceIds) Set <p>List of workspace IDs. The billing mode of workspaces in each request must be the same.</p>
 * @method string getSpaceChargeType() Obtain <p>Target billing mode to convert to. Currently, only `PREPAID` (converting from pay-as-you-go to monthly subscription) is supported.</p>
 * @method void setSpaceChargeType(string $SpaceChargeType) Set <p>Target billing mode to convert to. Currently, only `PREPAID` (converting from pay-as-you-go to monthly subscription) is supported.</p>
 * @method boolean getDryRun() Obtain <p>Whether to only perform parameter and resource precheck. `true`: Do not initiate price inquiry, order grouping, or formal order placement; `false`: Perform the corresponding operations. Default value: `false`.</p>
 * @method void setDryRun(boolean $DryRun) Set <p>Whether to only perform parameter and resource precheck. `true`: Do not initiate price inquiry, order grouping, or formal order placement; `false`: Perform the corresponding operations. Default value: `false`.</p>
 * @method SpaceChargePrepaid getSpaceChargePrepaid() Obtain <p>Prepaid parameters. `Period` and `RenewFlag` are optional fields. If not specified, the backend uses the default values `Period=1` and `RenewFlag=NOTIFY_AND_MANUAL_RENEW`.</p>
 * @method void setSpaceChargePrepaid(SpaceChargePrepaid $SpaceChargePrepaid) Set <p>Prepaid parameters. `Period` and `RenewFlag` are optional fields. If not specified, the backend uses the default values `Period=1` and `RenewFlag=NOTIFY_AND_MANUAL_RENEW`.</p>
 */
class InquirePriceModifyWorkspacesChargeTypeRequest extends AbstractModel
{
    /**
     * @var array <p>List of workspace IDs. The billing mode of workspaces in each request must be the same.</p>
     */
    public $SpaceIds;

    /**
     * @var string <p>Target billing mode to convert to. Currently, only `PREPAID` (converting from pay-as-you-go to monthly subscription) is supported.</p>
     */
    public $SpaceChargeType;

    /**
     * @var boolean <p>Whether to only perform parameter and resource precheck. `true`: Do not initiate price inquiry, order grouping, or formal order placement; `false`: Perform the corresponding operations. Default value: `false`.</p>
     */
    public $DryRun;

    /**
     * @var SpaceChargePrepaid <p>Prepaid parameters. `Period` and `RenewFlag` are optional fields. If not specified, the backend uses the default values `Period=1` and `RenewFlag=NOTIFY_AND_MANUAL_RENEW`.</p>
     */
    public $SpaceChargePrepaid;

    /**
     * @param array $SpaceIds <p>List of workspace IDs. The billing mode of workspaces in each request must be the same.</p>
     * @param string $SpaceChargeType <p>Target billing mode to convert to. Currently, only `PREPAID` (converting from pay-as-you-go to monthly subscription) is supported.</p>
     * @param boolean $DryRun <p>Whether to only perform parameter and resource precheck. `true`: Do not initiate price inquiry, order grouping, or formal order placement; `false`: Perform the corresponding operations. Default value: `false`.</p>
     * @param SpaceChargePrepaid $SpaceChargePrepaid <p>Prepaid parameters. `Period` and `RenewFlag` are optional fields. If not specified, the backend uses the default values `Period=1` and `RenewFlag=NOTIFY_AND_MANUAL_RENEW`.</p>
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
        if (array_key_exists("SpaceIds",$param) and $param["SpaceIds"] !== null) {
            $this->SpaceIds = $param["SpaceIds"];
        }

        if (array_key_exists("SpaceChargeType",$param) and $param["SpaceChargeType"] !== null) {
            $this->SpaceChargeType = $param["SpaceChargeType"];
        }

        if (array_key_exists("DryRun",$param) and $param["DryRun"] !== null) {
            $this->DryRun = $param["DryRun"];
        }

        if (array_key_exists("SpaceChargePrepaid",$param) and $param["SpaceChargePrepaid"] !== null) {
            $this->SpaceChargePrepaid = new SpaceChargePrepaid();
            $this->SpaceChargePrepaid->deserialize($param["SpaceChargePrepaid"]);
        }
    }
}
