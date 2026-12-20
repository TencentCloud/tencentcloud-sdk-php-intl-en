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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Overview information of model access points
 *
 * @method string getEndpointId() Obtain <p>Inference service ID. The default gateway creation ID is identical to the model ID; console custom inference services start with ep-.</p>
 * @method void setEndpointId(string $EndpointId) Set <p>Inference service ID. The default gateway creation ID is identical to the model ID; console custom inference services start with ep-.</p>
 * @method string getEndpointName() Obtain <p>Inference service name. It is the same as ModelId when inactive.</p>
 * @method void setEndpointName(string $EndpointName) Set <p>Inference service name. It is the same as ModelId when inactive.</p>
 * @method string getModelId() Obtain <p>Model ID.</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID.</p>
 * @method array getExtraModelIds() Obtain <p>Model id alias list</p>
 * @method void setExtraModelIds(array $ExtraModelIds) Set <p>Model id alias list</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getStatus() Obtain <p>Status. Valid values: ACTIVE (running), INACTIVE (stopped).</p>
 * @method void setStatus(string $Status) Set <p>Status. Valid values: ACTIVE (running), INACTIVE (stopped).</p>
 * @method string getModelStatus() Obtain <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li><li>offline: offline</li></ul>
 * @method void setModelStatus(string $ModelStatus) Set <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li><li>offline: offline</li></ul>
 * @method string getModelChargeUnit() Obtain <p>Model billing unit (model dimension attribute, different from billing mode ChargeType). Values: TOKEN, COUNT, CREDIT, PICTURE. Empty when inactive.</p>
 * @method void setModelChargeUnit(string $ModelChargeUnit) Set <p>Model billing unit (model dimension attribute, different from billing mode ChargeType). Values: TOKEN, COUNT, CREDIT, PICTURE. Empty when inactive.</p>
 * @method string getServiceType() Obtain <p>Service type. Fixed as TEXT_GENERATION (text generation).</p>
 * @method void setServiceType(string $ServiceType) Set <p>Service type. Fixed as TEXT_GENERATION (text generation).</p>
 * @method string getChargeType() Obtain <p>Billing mode. Parameter Value: FREE (FREE trial), TOKEN (billing by TOKEN). Empty when inactive.</p>
 * @method void setChargeType(string $ChargeType) Set <p>Billing mode. Parameter Value: FREE (FREE trial), TOKEN (billing by TOKEN). Empty when inactive.</p>
 * @method boolean getPaymentEnabled() Obtain <p>Whether postpaid mode is enabled. true means enabled, and false means not enabled. false when inactive.</p>
 * @method void setPaymentEnabled(boolean $PaymentEnabled) Set <p>Whether postpaid mode is enabled. true means enabled, and false means not enabled. false when inactive.</p>
 * @method string getChargeDetail() Obtain <p>Billing detailed information, JSON format string, including free quota amount and other information. Empty when inactive.</p>
 * @method void setChargeDetail(string $ChargeDetail) Set <p>Billing detailed information, JSON format string, including free quota amount and other information. Empty when inactive.</p>
 * @method string getStopReason() Obtain <p>Stop reason. Returned when the status is INACTIVE. Values: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error).</p>
 * @method void setStopReason(string $StopReason) Set <p>Stop reason. Returned when the status is INACTIVE. Values: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error).</p>
 * @method integer getRPM() Obtain <p>rpm limit of the inference service. If not set, it is shown based on the model-dimensional rpm limit.</p>
 * @method void setRPM(integer $RPM) Set <p>rpm limit of the inference service. If not set, it is shown based on the model-dimensional rpm limit.</p>
 * @method integer getTPM() Obtain <p>tpm limit of the inference service. If not set, it is shown based on the model dimension tpm limit.</p>
 * @method void setTPM(integer $TPM) Set <p>tpm limit of the inference service. If not set, it is shown based on the model dimension tpm limit.</p>
 * @method ModelImage getModelImage() Obtain <p>Model icon.</p>
 * @method void setModelImage(ModelImage $ModelImage) Set <p>Model icon.</p>
 * @method string getOfflineAt() Obtain <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
 * @method void setOfflineAt(string $OfflineAt) Set <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
 * @method string getDiscontinuedAt() Obtain <p>Cessation of purchase time</p>
 * @method void setDiscontinuedAt(string $DiscontinuedAt) Set <p>Cessation of purchase time</p>
 * @method boolean getNightDiscountEnabled() Obtain <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
 * @method void setNightDiscountEnabled(boolean $NightDiscountEnabled) Set <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
 */
class ModelEndpointView extends AbstractModel
{
    /**
     * @var string <p>Inference service ID. The default gateway creation ID is identical to the model ID; console custom inference services start with ep-.</p>
     */
    public $EndpointId;

    /**
     * @var string <p>Inference service name. It is the same as ModelId when inactive.</p>
     */
    public $EndpointName;

    /**
     * @var string <p>Model ID.</p>
     */
    public $ModelId;

    /**
     * @var array <p>Model id alias list</p>
     */
    public $ExtraModelIds;

    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Status. Valid values: ACTIVE (running), INACTIVE (stopped).</p>
     */
    public $Status;

    /**
     * @var string <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li><li>offline: offline</li></ul>
     */
    public $ModelStatus;

    /**
     * @var string <p>Model billing unit (model dimension attribute, different from billing mode ChargeType). Values: TOKEN, COUNT, CREDIT, PICTURE. Empty when inactive.</p>
     */
    public $ModelChargeUnit;

    /**
     * @var string <p>Service type. Fixed as TEXT_GENERATION (text generation).</p>
     */
    public $ServiceType;

    /**
     * @var string <p>Billing mode. Parameter Value: FREE (FREE trial), TOKEN (billing by TOKEN). Empty when inactive.</p>
     */
    public $ChargeType;

    /**
     * @var boolean <p>Whether postpaid mode is enabled. true means enabled, and false means not enabled. false when inactive.</p>
     */
    public $PaymentEnabled;

    /**
     * @var string <p>Billing detailed information, JSON format string, including free quota amount and other information. Empty when inactive.</p>
     */
    public $ChargeDetail;

    /**
     * @var string <p>Stop reason. Returned when the status is INACTIVE. Values: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error).</p>
     */
    public $StopReason;

    /**
     * @var integer <p>rpm limit of the inference service. If not set, it is shown based on the model-dimensional rpm limit.</p>
     */
    public $RPM;

    /**
     * @var integer <p>tpm limit of the inference service. If not set, it is shown based on the model dimension tpm limit.</p>
     */
    public $TPM;

    /**
     * @var ModelImage <p>Model icon.</p>
     */
    public $ModelImage;

    /**
     * @var string <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
     */
    public $OfflineAt;

    /**
     * @var string <p>Cessation of purchase time</p>
     */
    public $DiscontinuedAt;

    /**
     * @var boolean <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
     */
    public $NightDiscountEnabled;

    /**
     * @param string $EndpointId <p>Inference service ID. The default gateway creation ID is identical to the model ID; console custom inference services start with ep-.</p>
     * @param string $EndpointName <p>Inference service name. It is the same as ModelId when inactive.</p>
     * @param string $ModelId <p>Model ID.</p>
     * @param array $ExtraModelIds <p>Model id alias list</p>
     * @param string $ModelName <p>Model name.</p>
     * @param string $Status <p>Status. Valid values: ACTIVE (running), INACTIVE (stopped).</p>
     * @param string $ModelStatus <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li><li>offline: offline</li></ul>
     * @param string $ModelChargeUnit <p>Model billing unit (model dimension attribute, different from billing mode ChargeType). Values: TOKEN, COUNT, CREDIT, PICTURE. Empty when inactive.</p>
     * @param string $ServiceType <p>Service type. Fixed as TEXT_GENERATION (text generation).</p>
     * @param string $ChargeType <p>Billing mode. Parameter Value: FREE (FREE trial), TOKEN (billing by TOKEN). Empty when inactive.</p>
     * @param boolean $PaymentEnabled <p>Whether postpaid mode is enabled. true means enabled, and false means not enabled. false when inactive.</p>
     * @param string $ChargeDetail <p>Billing detailed information, JSON format string, including free quota amount and other information. Empty when inactive.</p>
     * @param string $StopReason <p>Stop reason. Returned when the status is INACTIVE. Values: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error).</p>
     * @param integer $RPM <p>rpm limit of the inference service. If not set, it is shown based on the model-dimensional rpm limit.</p>
     * @param integer $TPM <p>tpm limit of the inference service. If not set, it is shown based on the model dimension tpm limit.</p>
     * @param ModelImage $ModelImage <p>Model icon.</p>
     * @param string $OfflineAt <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
     * @param string $DiscontinuedAt <p>Cessation of purchase time</p>
     * @param boolean $NightDiscountEnabled <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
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
        if (array_key_exists("EndpointId",$param) and $param["EndpointId"] !== null) {
            $this->EndpointId = $param["EndpointId"];
        }

        if (array_key_exists("EndpointName",$param) and $param["EndpointName"] !== null) {
            $this->EndpointName = $param["EndpointName"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("ExtraModelIds",$param) and $param["ExtraModelIds"] !== null) {
            $this->ExtraModelIds = $param["ExtraModelIds"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ModelStatus",$param) and $param["ModelStatus"] !== null) {
            $this->ModelStatus = $param["ModelStatus"];
        }

        if (array_key_exists("ModelChargeUnit",$param) and $param["ModelChargeUnit"] !== null) {
            $this->ModelChargeUnit = $param["ModelChargeUnit"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }

        if (array_key_exists("PaymentEnabled",$param) and $param["PaymentEnabled"] !== null) {
            $this->PaymentEnabled = $param["PaymentEnabled"];
        }

        if (array_key_exists("ChargeDetail",$param) and $param["ChargeDetail"] !== null) {
            $this->ChargeDetail = $param["ChargeDetail"];
        }

        if (array_key_exists("StopReason",$param) and $param["StopReason"] !== null) {
            $this->StopReason = $param["StopReason"];
        }

        if (array_key_exists("RPM",$param) and $param["RPM"] !== null) {
            $this->RPM = $param["RPM"];
        }

        if (array_key_exists("TPM",$param) and $param["TPM"] !== null) {
            $this->TPM = $param["TPM"];
        }

        if (array_key_exists("ModelImage",$param) and $param["ModelImage"] !== null) {
            $this->ModelImage = new ModelImage();
            $this->ModelImage->deserialize($param["ModelImage"]);
        }

        if (array_key_exists("OfflineAt",$param) and $param["OfflineAt"] !== null) {
            $this->OfflineAt = $param["OfflineAt"];
        }

        if (array_key_exists("DiscontinuedAt",$param) and $param["DiscontinuedAt"] !== null) {
            $this->DiscontinuedAt = $param["DiscontinuedAt"];
        }

        if (array_key_exists("NightDiscountEnabled",$param) and $param["NightDiscountEnabled"] !== null) {
            $this->NightDiscountEnabled = $param["NightDiscountEnabled"];
        }
    }
}
