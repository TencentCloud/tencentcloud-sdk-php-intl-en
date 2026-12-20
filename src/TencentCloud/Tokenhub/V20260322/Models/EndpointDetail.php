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
 * Inference service details.
 *
 * @method string getEndpointId() Obtain <p>Inference service ID.</p>
 * @method void setEndpointId(string $EndpointId) Set <p>Inference service ID.</p>
 * @method string getWorkspaceId() Obtain <p>Affiliated enterprise Space ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Affiliated enterprise Space ID.</p>
 * @method string getOriginEndpointId() Obtain <p>Original inference service ID when unfolded across spaces; same as EndpointId when not unfolded.</p>
 * @method void setOriginEndpointId(string $OriginEndpointId) Set <p>Original inference service ID when unfolded across spaces; same as EndpointId when not unfolded.</p>
 * @method string getEndpointName() Obtain <p>Service name.</p>
 * @method void setEndpointName(string $EndpointName) Set <p>Service name.</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getModelId() Obtain <p>Model ID.</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID.</p>
 * @method string getStatus() Obtain <p>Status. Valid values: ACTIVE (in use), INACTIVE (stopping).</p>
 * @method void setStatus(string $Status) Set <p>Status. Valid values: ACTIVE (in use), INACTIVE (stopping).</p>
 * @method string getServiceType() Obtain <p>Service type. Parameter Value: TEXT_GENERATION (text generation), IMAGE_GENERATION (image generation), VIDEO_GENERATION (video generation).</p>
 * @method void setServiceType(string $ServiceType) Set <p>Service type. Parameter Value: TEXT_GENERATION (text generation), IMAGE_GENERATION (image generation), VIDEO_GENERATION (video generation).</p>
 * @method string getChargeType() Obtain <p>Billing mode. Value: FREE (FREE trial), TOKEN (billing by TOKEN)</p><p>Enumeration values:</p><ul><li>FREE: FREE trial</li><li>TOKEN: billing by TOKEN</li></ul>
 * @method void setChargeType(string $ChargeType) Set <p>Billing mode. Value: FREE (FREE trial), TOKEN (billing by TOKEN)</p><p>Enumeration values:</p><ul><li>FREE: FREE trial</li><li>TOKEN: billing by TOKEN</li></ul>
 * @method boolean getPaymentEnabled() Obtain <p>Whether paid billing is enabled. true means the paid resource package is enabled, and false means use only the free quota.</p>
 * @method void setPaymentEnabled(boolean $PaymentEnabled) Set <p>Whether paid billing is enabled. true means the paid resource package is enabled, and false means use only the free quota.</p>
 * @method string getChargeDetail() Obtain <p>Billing detail info, JSON format string. Different ChargeType corresponds to different JSON structures:</p><ul><li>Free quota info (may be included in all types): {&quot;FreeQuota&quot;: {&quot;TotalQuota&quot;: 200, &quot;UsedQuota&quot;: 56, &quot;UsagePercent&quot;: 28, &quot;ExpireTime&quot;: &quot;2026-06-15T00:00:00Z&quot;}}</li><li>TPM type additionally includes: {&quot;Tpm&quot;: {&quot;TpmInputLimit&quot;: 1000, &quot;TpmOutputLimit&quot;: 1000}}</li><li>Other types: reserved for expansion.</li></ul>
 * @method void setChargeDetail(string $ChargeDetail) Set <p>Billing detail info, JSON format string. Different ChargeType corresponds to different JSON structures:</p><ul><li>Free quota info (may be included in all types): {&quot;FreeQuota&quot;: {&quot;TotalQuota&quot;: 200, &quot;UsedQuota&quot;: 56, &quot;UsagePercent&quot;: 28, &quot;ExpireTime&quot;: &quot;2026-06-15T00:00:00Z&quot;}}</li><li>TPM type additionally includes: {&quot;Tpm&quot;: {&quot;TpmInputLimit&quot;: 1000, &quot;TpmOutputLimit&quot;: 1000}}</li><li>Other types: reserved for expansion.</li></ul>
 * @method string getStopReason() Obtain <p>Stop reason. It is returned when the status is INACTIVE. Value: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance, format: INSUFFICIENT_BALANCE:&lt;resource ID to be paid&gt;), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error). When the value is INSUFFICIENT_BALANCE, the TPM package resource ID to be paid is attached after the colon. The frontend can guide users to go to the corresponding order page to complete payment.</p>
 * @method void setStopReason(string $StopReason) Set <p>Stop reason. It is returned when the status is INACTIVE. Value: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance, format: INSUFFICIENT_BALANCE:&lt;resource ID to be paid&gt;), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error). When the value is INSUFFICIENT_BALANCE, the TPM package resource ID to be paid is attached after the colon. The frontend can guide users to go to the corresponding order page to complete payment.</p>
 * @method integer getTPM() Obtain <p>TPM (tokens per minute traffic throttling). If not set individually for the inference service, falls back to the default TPM value of the associated model.</p>
 * @method void setTPM(integer $TPM) Set <p>TPM (tokens per minute traffic throttling). If not set individually for the inference service, falls back to the default TPM value of the associated model.</p>
 * @method integer getAutoAdjustQuota() Obtain <p>Automatic quota adjustment</p>
 * @method void setAutoAdjustQuota(integer $AutoAdjustQuota) Set <p>Automatic quota adjustment</p>
 * @method integer getRPM() Obtain <p>RPM (traffic throttling by request count per minute). If no individual setting is configured for the inference service, the default RPM value of the associated model is used.</p>
 * @method void setRPM(integer $RPM) Set <p>RPM (traffic throttling by request count per minute). If no individual setting is configured for the inference service, the default RPM value of the associated model is used.</p>
 * @method string getModelStatus() Obtain <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintenance</li><li>offline: offline</li></ul>
 * @method void setModelStatus(string $ModelStatus) Set <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintenance</li><li>offline: offline</li></ul>
 * @method boolean getNightDiscountEnabled() Obtain <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
 * @method void setNightDiscountEnabled(boolean $NightDiscountEnabled) Set <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
 */
class EndpointDetail extends AbstractModel
{
    /**
     * @var string <p>Inference service ID.</p>
     */
    public $EndpointId;

    /**
     * @var string <p>Affiliated enterprise Space ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Original inference service ID when unfolded across spaces; same as EndpointId when not unfolded.</p>
     */
    public $OriginEndpointId;

    /**
     * @var string <p>Service name.</p>
     */
    public $EndpointName;

    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Model ID.</p>
     */
    public $ModelId;

    /**
     * @var string <p>Status. Valid values: ACTIVE (in use), INACTIVE (stopping).</p>
     */
    public $Status;

    /**
     * @var string <p>Service type. Parameter Value: TEXT_GENERATION (text generation), IMAGE_GENERATION (image generation), VIDEO_GENERATION (video generation).</p>
     */
    public $ServiceType;

    /**
     * @var string <p>Billing mode. Value: FREE (FREE trial), TOKEN (billing by TOKEN)</p><p>Enumeration values:</p><ul><li>FREE: FREE trial</li><li>TOKEN: billing by TOKEN</li></ul>
     */
    public $ChargeType;

    /**
     * @var boolean <p>Whether paid billing is enabled. true means the paid resource package is enabled, and false means use only the free quota.</p>
     */
    public $PaymentEnabled;

    /**
     * @var string <p>Billing detail info, JSON format string. Different ChargeType corresponds to different JSON structures:</p><ul><li>Free quota info (may be included in all types): {&quot;FreeQuota&quot;: {&quot;TotalQuota&quot;: 200, &quot;UsedQuota&quot;: 56, &quot;UsagePercent&quot;: 28, &quot;ExpireTime&quot;: &quot;2026-06-15T00:00:00Z&quot;}}</li><li>TPM type additionally includes: {&quot;Tpm&quot;: {&quot;TpmInputLimit&quot;: 1000, &quot;TpmOutputLimit&quot;: 1000}}</li><li>Other types: reserved for expansion.</li></ul>
     */
    public $ChargeDetail;

    /**
     * @var string <p>Stop reason. It is returned when the status is INACTIVE. Value: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance, format: INSUFFICIENT_BALANCE:&lt;resource ID to be paid&gt;), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error). When the value is INSUFFICIENT_BALANCE, the TPM package resource ID to be paid is attached after the colon. The frontend can guide users to go to the corresponding order page to complete payment.</p>
     */
    public $StopReason;

    /**
     * @var integer <p>TPM (tokens per minute traffic throttling). If not set individually for the inference service, falls back to the default TPM value of the associated model.</p>
     */
    public $TPM;

    /**
     * @var integer <p>Automatic quota adjustment</p>
     */
    public $AutoAdjustQuota;

    /**
     * @var integer <p>RPM (traffic throttling by request count per minute). If no individual setting is configured for the inference service, the default RPM value of the associated model is used.</p>
     */
    public $RPM;

    /**
     * @var string <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintenance</li><li>offline: offline</li></ul>
     */
    public $ModelStatus;

    /**
     * @var boolean <p>Whether to participate in nighttime discounts. true means the access point participates in nighttime period discount pricing, and false means it does not.</p>
     */
    public $NightDiscountEnabled;

    /**
     * @param string $EndpointId <p>Inference service ID.</p>
     * @param string $WorkspaceId <p>Affiliated enterprise Space ID.</p>
     * @param string $OriginEndpointId <p>Original inference service ID when unfolded across spaces; same as EndpointId when not unfolded.</p>
     * @param string $EndpointName <p>Service name.</p>
     * @param string $ModelName <p>Model name.</p>
     * @param string $ModelId <p>Model ID.</p>
     * @param string $Status <p>Status. Valid values: ACTIVE (in use), INACTIVE (stopping).</p>
     * @param string $ServiceType <p>Service type. Parameter Value: TEXT_GENERATION (text generation), IMAGE_GENERATION (image generation), VIDEO_GENERATION (video generation).</p>
     * @param string $ChargeType <p>Billing mode. Value: FREE (FREE trial), TOKEN (billing by TOKEN)</p><p>Enumeration values:</p><ul><li>FREE: FREE trial</li><li>TOKEN: billing by TOKEN</li></ul>
     * @param boolean $PaymentEnabled <p>Whether paid billing is enabled. true means the paid resource package is enabled, and false means use only the free quota.</p>
     * @param string $ChargeDetail <p>Billing detail info, JSON format string. Different ChargeType corresponds to different JSON structures:</p><ul><li>Free quota info (may be included in all types): {&quot;FreeQuota&quot;: {&quot;TotalQuota&quot;: 200, &quot;UsedQuota&quot;: 56, &quot;UsagePercent&quot;: 28, &quot;ExpireTime&quot;: &quot;2026-06-15T00:00:00Z&quot;}}</li><li>TPM type additionally includes: {&quot;Tpm&quot;: {&quot;TpmInputLimit&quot;: 1000, &quot;TpmOutputLimit&quot;: 1000}}</li><li>Other types: reserved for expansion.</li></ul>
     * @param string $StopReason <p>Stop reason. It is returned when the status is INACTIVE. Value: FREE_QUOTA_EXHAUSTED (free quota exhausted), NO_FREE_PACKAGE (no available free package), INSUFFICIENT_BALANCE (insufficient balance, format: INSUFFICIENT_BALANCE:&lt;resource ID to be paid&gt;), BILLING_ISOLATED (account arrears isolation), INTERNAL_ERROR (internal error). When the value is INSUFFICIENT_BALANCE, the TPM package resource ID to be paid is attached after the colon. The frontend can guide users to go to the corresponding order page to complete payment.</p>
     * @param integer $TPM <p>TPM (tokens per minute traffic throttling). If not set individually for the inference service, falls back to the default TPM value of the associated model.</p>
     * @param integer $AutoAdjustQuota <p>Automatic quota adjustment</p>
     * @param integer $RPM <p>RPM (traffic throttling by request count per minute). If no individual setting is configured for the inference service, the default RPM value of the associated model is used.</p>
     * @param string $ModelStatus <p>Model status</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintenance</li><li>offline: offline</li></ul>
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

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("OriginEndpointId",$param) and $param["OriginEndpointId"] !== null) {
            $this->OriginEndpointId = $param["OriginEndpointId"];
        }

        if (array_key_exists("EndpointName",$param) and $param["EndpointName"] !== null) {
            $this->EndpointName = $param["EndpointName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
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

        if (array_key_exists("TPM",$param) and $param["TPM"] !== null) {
            $this->TPM = $param["TPM"];
        }

        if (array_key_exists("AutoAdjustQuota",$param) and $param["AutoAdjustQuota"] !== null) {
            $this->AutoAdjustQuota = $param["AutoAdjustQuota"];
        }

        if (array_key_exists("RPM",$param) and $param["RPM"] !== null) {
            $this->RPM = $param["RPM"];
        }

        if (array_key_exists("ModelStatus",$param) and $param["ModelStatus"] !== null) {
            $this->ModelStatus = $param["ModelStatus"];
        }

        if (array_key_exists("NightDiscountEnabled",$param) and $param["NightDiscountEnabled"] !== null) {
            $this->NightDiscountEnabled = $param["NightDiscountEnabled"];
        }
    }
}
