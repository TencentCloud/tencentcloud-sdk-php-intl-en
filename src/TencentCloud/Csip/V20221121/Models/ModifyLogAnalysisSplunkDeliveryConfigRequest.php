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
 * ModifyLogAnalysisSplunkDeliveryConfig request structure.
 *
 * @method LogAnalysisSplunkConfig getSPLUNKConfig() Obtain <p>SPLUNK delivery access configuration</p>
 * @method void setSPLUNKConfig(LogAnalysisSplunkConfig $SPLUNKConfig) Set <p>SPLUNK delivery access configuration</p>
 * @method array getDeliveryConfigs() Obtain <p>Delivery configuration details</p>
 * @method void setDeliveryConfigs(array $DeliveryConfigs) Set <p>Delivery configuration details</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account</p>
 * @method array getSourceAppIds() Obtain <p>List of member AppIds from which data is collected in multi-account scenarios</p>
 * @method void setSourceAppIds(array $SourceAppIds) Set <p>List of member AppIds from which data is collected in multi-account scenarios</p>
 */
class ModifyLogAnalysisSplunkDeliveryConfigRequest extends AbstractModel
{
    /**
     * @var LogAnalysisSplunkConfig <p>SPLUNK delivery access configuration</p>
     */
    public $SPLUNKConfig;

    /**
     * @var array <p>Delivery configuration details</p>
     */
    public $DeliveryConfigs;

    /**
     * @var array <p>Member id of the organization account</p>
     */
    public $MemberId;

    /**
     * @var array <p>List of member AppIds from which data is collected in multi-account scenarios</p>
     */
    public $SourceAppIds;

    /**
     * @param LogAnalysisSplunkConfig $SPLUNKConfig <p>SPLUNK delivery access configuration</p>
     * @param array $DeliveryConfigs <p>Delivery configuration details</p>
     * @param array $MemberId <p>Member id of the organization account</p>
     * @param array $SourceAppIds <p>List of member AppIds from which data is collected in multi-account scenarios</p>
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
        if (array_key_exists("SPLUNKConfig",$param) and $param["SPLUNKConfig"] !== null) {
            $this->SPLUNKConfig = new LogAnalysisSplunkConfig();
            $this->SPLUNKConfig->deserialize($param["SPLUNKConfig"]);
        }

        if (array_key_exists("DeliveryConfigs",$param) and $param["DeliveryConfigs"] !== null) {
            $this->DeliveryConfigs = [];
            foreach ($param["DeliveryConfigs"] as $key => $value){
                $obj = new LogAnalysisDeliveryConfig();
                $obj->deserialize($value);
                array_push($this->DeliveryConfigs, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("SourceAppIds",$param) and $param["SourceAppIds"] !== null) {
            $this->SourceAppIds = $param["SourceAppIds"];
        }
    }
}
