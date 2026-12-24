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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Custom guardrail moderation record.
 *
 * @method string getRequestId() Obtain <p>Business gateway request ID. This is not the RequestId of the current TencentCloud API response. Multiple moderation records may be generated for the same streaming business request.</p>
 * @method void setRequestId(string $RequestId) Set <p>Business gateway request ID. This is not the RequestId of the current TencentCloud API response. Multiple moderation records may be generated for the same streaming business request.</p>
 * @method integer getTimestamp() Obtain <p>Unix timestamp of the moderation record in milliseconds. Note that the StartTime/EndTime query parameters are in seconds.</p>
 * @method void setTimestamp(integer $Timestamp) Set <p>Unix timestamp of the moderation record in milliseconds. Note that the StartTime/EndTime query parameters are in seconds.</p>
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getPolicyId() Obtain <p>Policy ID.</p>
 * @method void setPolicyId(string $PolicyId) Set <p>Policy ID.</p>
 * @method string getPolicyName() Obtain <p>Policy name.</p>
 * @method void setPolicyName(string $PolicyName) Set <p>Policy name.</p>
 * @method string getResourceType() Obtain <p>Business resource type.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Business resource type.</p>
 * @method string getResourceId() Obtain <p>Business resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Business resource ID.</p>
 * @method string getRouteId() Obtain <p>Kong Route ID</p>
 * @method void setRouteId(string $RouteId) Set <p>Kong Route ID</p>
 * @method string getProtocol() Obtain <p>Business protocol.</p>
 * @method void setProtocol(string $Protocol) Set <p>Business protocol.</p>
 * @method string getDirection() Obtain <p>Moderation direction: request or response.</p>
 * @method void setDirection(string $Direction) Set <p>Moderation direction: request or response.</p>
 * @method boolean getStreaming() Obtain <p>Indicates whether it is streaming review.</p>
 * @method void setStreaming(boolean $Streaming) Set <p>Indicates whether it is streaming review.</p>
 * @method boolean getFinal() Obtain <p>Indicates whether this moderation unit is marked as the final unit. It is not the basis for determining whether a match occurs or whether the connection ends normally.</p>
 * @method void setFinal(boolean $Final) Set <p>Indicates whether this moderation unit is marked as the final unit. It is not the basis for determining whether a match occurs or whether the connection ends normally.</p>
 * @method string getDecision() Obtain <p>Normalized moderation decision, which can be allow, block, replace, or error. It is not an arbitrary value of the original custom field. In observe mode, hit decisions can still be recorded.</p>
 * @method void setDecision(string $Decision) Set <p>Normalized moderation decision, which can be allow, block, replace, or error. It is not an arbitrary value of the original custom field. In observe mode, hit decisions can still be recorded.</p>
 * @method string getConfiguredAction() Obtain <p>Policy configuration action.</p>
 * @method void setConfiguredAction(string $ConfiguredAction) Set <p>Policy configuration action.</p>
 * @method string getEffectiveAction() Obtain <p>Policy processing result of this moderation record, such as allow, block, replace, or error. It must be analyzed together with Decision, ConfiguredAction, and ErrorCode. The record does not mean that the client has successfully received all responses.</p>
 * @method void setEffectiveAction(string $EffectiveAction) Set <p>Policy processing result of this moderation record, such as allow, block, replace, or error. It must be analyzed together with Decision, ConfiguredAction, and ErrorCode. The record does not mean that the client has successfully received all responses.</p>
 * @method boolean getRewritten() Obtain <p>Whether the content is rewritten.</p>
 * @method void setRewritten(boolean $Rewritten) Set <p>Whether the content is rewritten.</p>
 * @method boolean getBlocked() Obtain <p>Whether the request or response is blocked.</p>
 * @method void setBlocked(boolean $Blocked) Set <p>Whether the request or response is blocked.</p>
 * @method boolean getDowngraded() Obtain <p>Indicates whether this moderation record is degraded due to fail-open. If true, the content cannot be considered as having passed moderation.</p>
 * @method void setDowngraded(boolean $Downgraded) Set <p>Indicates whether this moderation record is degraded due to fail-open. If true, the content cannot be considered as having passed moderation.</p>
 * @method integer getProviderStatusCode() Obtain <p>HTTP status code of the review service.</p>
 * @method void setProviderStatusCode(integer $ProviderStatusCode) Set <p>HTTP status code of the review service.</p>
 * @method float getLatencyMs() Obtain <p>Duration of this review call, in milliseconds, which can include decimals. It is not the total model request duration or the client's time to first token.</p>
 * @method void setLatencyMs(float $LatencyMs) Set <p>Duration of this review call, in milliseconds, which can include decimals. It is not the total model request duration or the client's time to first token.</p>
 * @method string getErrorCode() Obtain <p>Stable error code.</p>
 * @method void setErrorCode(string $ErrorCode) Set <p>Stable error code.</p>
 * @method string getReason() Obtain <p>Review reason or error summary.</p>
 * @method void setReason(string $Reason) Set <p>Review reason or error summary.</p>
 */
class CustomGuardrailHit extends AbstractModel
{
    /**
     * @var string <p>Business gateway request ID. This is not the RequestId of the current TencentCloud API response. Multiple moderation records may be generated for the same streaming business request.</p>
     */
    public $RequestId;

    /**
     * @var integer <p>Unix timestamp of the moderation record in milliseconds. Note that the StartTime/EndTime query parameters are in seconds.</p>
     */
    public $Timestamp;

    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Policy ID.</p>
     */
    public $PolicyId;

    /**
     * @var string <p>Policy name.</p>
     */
    public $PolicyName;

    /**
     * @var string <p>Business resource type.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Business resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Kong Route ID</p>
     */
    public $RouteId;

    /**
     * @var string <p>Business protocol.</p>
     */
    public $Protocol;

    /**
     * @var string <p>Moderation direction: request or response.</p>
     */
    public $Direction;

    /**
     * @var boolean <p>Indicates whether it is streaming review.</p>
     */
    public $Streaming;

    /**
     * @var boolean <p>Indicates whether this moderation unit is marked as the final unit. It is not the basis for determining whether a match occurs or whether the connection ends normally.</p>
     */
    public $Final;

    /**
     * @var string <p>Normalized moderation decision, which can be allow, block, replace, or error. It is not an arbitrary value of the original custom field. In observe mode, hit decisions can still be recorded.</p>
     */
    public $Decision;

    /**
     * @var string <p>Policy configuration action.</p>
     */
    public $ConfiguredAction;

    /**
     * @var string <p>Policy processing result of this moderation record, such as allow, block, replace, or error. It must be analyzed together with Decision, ConfiguredAction, and ErrorCode. The record does not mean that the client has successfully received all responses.</p>
     */
    public $EffectiveAction;

    /**
     * @var boolean <p>Whether the content is rewritten.</p>
     */
    public $Rewritten;

    /**
     * @var boolean <p>Whether the request or response is blocked.</p>
     */
    public $Blocked;

    /**
     * @var boolean <p>Indicates whether this moderation record is degraded due to fail-open. If true, the content cannot be considered as having passed moderation.</p>
     */
    public $Downgraded;

    /**
     * @var integer <p>HTTP status code of the review service.</p>
     */
    public $ProviderStatusCode;

    /**
     * @var float <p>Duration of this review call, in milliseconds, which can include decimals. It is not the total model request duration or the client's time to first token.</p>
     */
    public $LatencyMs;

    /**
     * @var string <p>Stable error code.</p>
     */
    public $ErrorCode;

    /**
     * @var string <p>Review reason or error summary.</p>
     */
    public $Reason;

    /**
     * @param string $RequestId <p>Business gateway request ID. This is not the RequestId of the current TencentCloud API response. Multiple moderation records may be generated for the same streaming business request.</p>
     * @param integer $Timestamp <p>Unix timestamp of the moderation record in milliseconds. Note that the StartTime/EndTime query parameters are in seconds.</p>
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $PolicyId <p>Policy ID.</p>
     * @param string $PolicyName <p>Policy name.</p>
     * @param string $ResourceType <p>Business resource type.</p>
     * @param string $ResourceId <p>Business resource ID.</p>
     * @param string $RouteId <p>Kong Route ID</p>
     * @param string $Protocol <p>Business protocol.</p>
     * @param string $Direction <p>Moderation direction: request or response.</p>
     * @param boolean $Streaming <p>Indicates whether it is streaming review.</p>
     * @param boolean $Final <p>Indicates whether this moderation unit is marked as the final unit. It is not the basis for determining whether a match occurs or whether the connection ends normally.</p>
     * @param string $Decision <p>Normalized moderation decision, which can be allow, block, replace, or error. It is not an arbitrary value of the original custom field. In observe mode, hit decisions can still be recorded.</p>
     * @param string $ConfiguredAction <p>Policy configuration action.</p>
     * @param string $EffectiveAction <p>Policy processing result of this moderation record, such as allow, block, replace, or error. It must be analyzed together with Decision, ConfiguredAction, and ErrorCode. The record does not mean that the client has successfully received all responses.</p>
     * @param boolean $Rewritten <p>Whether the content is rewritten.</p>
     * @param boolean $Blocked <p>Whether the request or response is blocked.</p>
     * @param boolean $Downgraded <p>Indicates whether this moderation record is degraded due to fail-open. If true, the content cannot be considered as having passed moderation.</p>
     * @param integer $ProviderStatusCode <p>HTTP status code of the review service.</p>
     * @param float $LatencyMs <p>Duration of this review call, in milliseconds, which can include decimals. It is not the total model request duration or the client's time to first token.</p>
     * @param string $ErrorCode <p>Stable error code.</p>
     * @param string $Reason <p>Review reason or error summary.</p>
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
        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }

        if (array_key_exists("Timestamp",$param) and $param["Timestamp"] !== null) {
            $this->Timestamp = $param["Timestamp"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("RouteId",$param) and $param["RouteId"] !== null) {
            $this->RouteId = $param["RouteId"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("Direction",$param) and $param["Direction"] !== null) {
            $this->Direction = $param["Direction"];
        }

        if (array_key_exists("Streaming",$param) and $param["Streaming"] !== null) {
            $this->Streaming = $param["Streaming"];
        }

        if (array_key_exists("Final",$param) and $param["Final"] !== null) {
            $this->Final = $param["Final"];
        }

        if (array_key_exists("Decision",$param) and $param["Decision"] !== null) {
            $this->Decision = $param["Decision"];
        }

        if (array_key_exists("ConfiguredAction",$param) and $param["ConfiguredAction"] !== null) {
            $this->ConfiguredAction = $param["ConfiguredAction"];
        }

        if (array_key_exists("EffectiveAction",$param) and $param["EffectiveAction"] !== null) {
            $this->EffectiveAction = $param["EffectiveAction"];
        }

        if (array_key_exists("Rewritten",$param) and $param["Rewritten"] !== null) {
            $this->Rewritten = $param["Rewritten"];
        }

        if (array_key_exists("Blocked",$param) and $param["Blocked"] !== null) {
            $this->Blocked = $param["Blocked"];
        }

        if (array_key_exists("Downgraded",$param) and $param["Downgraded"] !== null) {
            $this->Downgraded = $param["Downgraded"];
        }

        if (array_key_exists("ProviderStatusCode",$param) and $param["ProviderStatusCode"] !== null) {
            $this->ProviderStatusCode = $param["ProviderStatusCode"];
        }

        if (array_key_exists("LatencyMs",$param) and $param["LatencyMs"] !== null) {
            $this->LatencyMs = $param["LatencyMs"];
        }

        if (array_key_exists("ErrorCode",$param) and $param["ErrorCode"] !== null) {
            $this->ErrorCode = $param["ErrorCode"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
