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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Model call details
 *
 * @method string getApiKeyDisplay() Obtain <p>API Key alias or masked value; returning the plaintext key is prohibited</p>
 * @method void setApiKeyDisplay(string $ApiKeyDisplay) Set <p>API Key alias or masked value; returning the plaintext key is prohibited</p>
 * @method integer getBillingType() Obtain <p>Billing mode; Can be unspecified for non-model APIs or historical data; Postpaid billing does not generate PU</p>
 * @method void setBillingType(integer $BillingType) Set <p>Billing mode; Can be unspecified for non-model APIs or historical data; Postpaid billing does not generate PU</p>
 * @method string getCallType() Obtain <p>Call type, sourced from billing scene_billing (corresponding to filter.call_type)</p>
 * @method void setCallType(string $CallType) Set <p>Call type, sourced from billing scene_billing (corresponding to filter.call_type)</p>
 * @method float getConsumptionPU() Obtain <p>PU consumed by this call</p>
 * @method void setConsumptionPU(float $ConsumptionPU) Set <p>PU consumed by this call</p>
 * @method boolean getIsDefaultKB() Obtain <p>Whether it is the default knowledge base. This is meaningful only when ResourceType=5 (knowledge base capacity)</p>
 * @method void setIsDefaultKB(boolean $IsDefaultKB) Set <p>Whether it is the default knowledge base. This is meaningful only when ResourceType=5 (knowledge base capacity)</p>
 * @method string getModelName() Obtain <p>Model name</p>
 * @method void setModelName(string $ModelName) Set <p>Model name</p>
 * @method array getResourceConsumptionList() Obtain <p>Consumption metering list for a single call in the MODEL domain (authoritative field): Lists each metering category by unit + label. When unit=TOKEN, label distinguishes token subcategories (input, output, avg, cache), and an empty label indicates total_tokens; unit=PAGE_COUNT indicates the number of pages consumed by the model</p>
 * @method void setResourceConsumptionList(array $ResourceConsumptionList) Set <p>Consumption metering list for a single call in the MODEL domain (authoritative field): Lists each metering category by unit + label. When unit=TOKEN, label distinguishes token subcategories (input, output, avg, cache), and an empty label indicates total_tokens; unit=PAGE_COUNT indicates the number of pages consumed by the model</p>
 */
class ModelUsageDetail extends AbstractModel
{
    /**
     * @var string <p>API Key alias or masked value; returning the plaintext key is prohibited</p>
     */
    public $ApiKeyDisplay;

    /**
     * @var integer <p>Billing mode; Can be unspecified for non-model APIs or historical data; Postpaid billing does not generate PU</p>
     */
    public $BillingType;

    /**
     * @var string <p>Call type, sourced from billing scene_billing (corresponding to filter.call_type)</p>
     */
    public $CallType;

    /**
     * @var float <p>PU consumed by this call</p>
     */
    public $ConsumptionPU;

    /**
     * @var boolean <p>Whether it is the default knowledge base. This is meaningful only when ResourceType=5 (knowledge base capacity)</p>
     */
    public $IsDefaultKB;

    /**
     * @var string <p>Model name</p>
     */
    public $ModelName;

    /**
     * @var array <p>Consumption metering list for a single call in the MODEL domain (authoritative field): Lists each metering category by unit + label. When unit=TOKEN, label distinguishes token subcategories (input, output, avg, cache), and an empty label indicates total_tokens; unit=PAGE_COUNT indicates the number of pages consumed by the model</p>
     */
    public $ResourceConsumptionList;

    /**
     * @param string $ApiKeyDisplay <p>API Key alias or masked value; returning the plaintext key is prohibited</p>
     * @param integer $BillingType <p>Billing mode; Can be unspecified for non-model APIs or historical data; Postpaid billing does not generate PU</p>
     * @param string $CallType <p>Call type, sourced from billing scene_billing (corresponding to filter.call_type)</p>
     * @param float $ConsumptionPU <p>PU consumed by this call</p>
     * @param boolean $IsDefaultKB <p>Whether it is the default knowledge base. This is meaningful only when ResourceType=5 (knowledge base capacity)</p>
     * @param string $ModelName <p>Model name</p>
     * @param array $ResourceConsumptionList <p>Consumption metering list for a single call in the MODEL domain (authoritative field): Lists each metering category by unit + label. When unit=TOKEN, label distinguishes token subcategories (input, output, avg, cache), and an empty label indicates total_tokens; unit=PAGE_COUNT indicates the number of pages consumed by the model</p>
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
        if (array_key_exists("ApiKeyDisplay",$param) and $param["ApiKeyDisplay"] !== null) {
            $this->ApiKeyDisplay = $param["ApiKeyDisplay"];
        }

        if (array_key_exists("BillingType",$param) and $param["BillingType"] !== null) {
            $this->BillingType = $param["BillingType"];
        }

        if (array_key_exists("CallType",$param) and $param["CallType"] !== null) {
            $this->CallType = $param["CallType"];
        }

        if (array_key_exists("ConsumptionPU",$param) and $param["ConsumptionPU"] !== null) {
            $this->ConsumptionPU = $param["ConsumptionPU"];
        }

        if (array_key_exists("IsDefaultKB",$param) and $param["IsDefaultKB"] !== null) {
            $this->IsDefaultKB = $param["IsDefaultKB"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ResourceConsumptionList",$param) and $param["ResourceConsumptionList"] !== null) {
            $this->ResourceConsumptionList = [];
            foreach ($param["ResourceConsumptionList"] as $key => $value){
                $obj = new ResourceConsumption();
                $obj->deserialize($value);
                array_push($this->ResourceConsumptionList, $obj);
            }
        }
    }
}
