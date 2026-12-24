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
 * Capability limits of the custom guardrail.
 *
 * @method integer getMaxHeaderAllowList() Obtain <p>Maximum number of entries in the Header allowlist.</p>
 * @method void setMaxHeaderAllowList(integer $MaxHeaderAllowList) Set <p>Maximum number of entries in the Header allowlist.</p>
 * @method integer getMaxKeywordsPerDirection() Obtain <p>Maximum number of keywords in a single direction.</p>
 * @method void setMaxKeywordsPerDirection(integer $MaxKeywordsPerDirection) Set <p>Maximum number of keywords in a single direction.</p>
 * @method integer getInlineBodyBytes() Obtain <p>Maximum size of the Body for direct inline review, in bytes.</p>
 * @method void setInlineBodyBytes(integer $InlineBodyBytes) Set <p>Maximum size of the Body for direct inline review, in bytes.</p>
 * @method integer getMaxAcceptedBodyBytes() Obtain <p>Maximum acceptable request Body size, in bytes.</p>
 * @method void setMaxAcceptedBodyBytes(integer $MaxAcceptedBodyBytes) Set <p>Maximum acceptable request Body size, in bytes.</p>
 * @method integer getTransferChunkBytes() Obtain <p>Default shard size for oversized request Body, in bytes.</p>
 * @method void setTransferChunkBytes(integer $TransferChunkBytes) Set <p>Default shard size for oversized request Body, in bytes.</p>
 * @method integer getMaxTransferChunkBytes() Obtain <p>Maximum shard size for oversized request Body, in bytes.</p>
 * @method void setMaxTransferChunkBytes(integer $MaxTransferChunkBytes) Set <p>Maximum shard size for oversized request Body, in bytes.</p>
 * @method integer getTransferTargetMaxChunks() Obtain <p>Maximum number of shards for shard transfer.</p>
 * @method void setTransferTargetMaxChunks(integer $TransferTargetMaxChunks) Set <p>Maximum number of shards for shard transfer.</p>
 * @method integer getMaxResponseBodyBytes() Obtain <p>Maximum Body size for standard response review, in bytes.</p>
 * @method void setMaxResponseBodyBytes(integer $MaxResponseBodyBytes) Set <p>Maximum Body size for standard response review, in bytes.</p>
 * @method integer getMaxStreamEventBytes() Obtain <p>Maximum size of a single streaming event, in bytes.</p>
 * @method void setMaxStreamEventBytes(integer $MaxStreamEventBytes) Set <p>Maximum size of a single streaming event, in bytes.</p>
 * @method integer getStreamRelayMaxConcurrentRequests() Obtain <p>Default concurrent slots for Stream Relay on a single data plane instance.</p>
 * @method void setStreamRelayMaxConcurrentRequests(integer $StreamRelayMaxConcurrentRequests) Set <p>Default concurrent slots for Stream Relay on a single data plane instance.</p>
 * @method integer getMinTimeoutMs() Obtain <p>Minimum review timeout, in milliseconds.</p>
 * @method void setMinTimeoutMs(integer $MinTimeoutMs) Set <p>Minimum review timeout, in milliseconds.</p>
 * @method integer getMaxTimeoutMs() Obtain <p>Maximum review timeout, in milliseconds.</p>
 * @method void setMaxTimeoutMs(integer $MaxTimeoutMs) Set <p>Maximum review timeout, in milliseconds.</p>
 * @method integer getDefaultTimeoutMs() Obtain <p>Default review timeout, in milliseconds.</p>
 * @method void setDefaultTimeoutMs(integer $DefaultTimeoutMs) Set <p>Default review timeout, in milliseconds.</p>
 */
class CustomGuardrailCapabilityLimits extends AbstractModel
{
    /**
     * @var integer <p>Maximum number of entries in the Header allowlist.</p>
     */
    public $MaxHeaderAllowList;

    /**
     * @var integer <p>Maximum number of keywords in a single direction.</p>
     */
    public $MaxKeywordsPerDirection;

    /**
     * @var integer <p>Maximum size of the Body for direct inline review, in bytes.</p>
     */
    public $InlineBodyBytes;

    /**
     * @var integer <p>Maximum acceptable request Body size, in bytes.</p>
     */
    public $MaxAcceptedBodyBytes;

    /**
     * @var integer <p>Default shard size for oversized request Body, in bytes.</p>
     */
    public $TransferChunkBytes;

    /**
     * @var integer <p>Maximum shard size for oversized request Body, in bytes.</p>
     */
    public $MaxTransferChunkBytes;

    /**
     * @var integer <p>Maximum number of shards for shard transfer.</p>
     */
    public $TransferTargetMaxChunks;

    /**
     * @var integer <p>Maximum Body size for standard response review, in bytes.</p>
     */
    public $MaxResponseBodyBytes;

    /**
     * @var integer <p>Maximum size of a single streaming event, in bytes.</p>
     */
    public $MaxStreamEventBytes;

    /**
     * @var integer <p>Default concurrent slots for Stream Relay on a single data plane instance.</p>
     */
    public $StreamRelayMaxConcurrentRequests;

    /**
     * @var integer <p>Minimum review timeout, in milliseconds.</p>
     */
    public $MinTimeoutMs;

    /**
     * @var integer <p>Maximum review timeout, in milliseconds.</p>
     */
    public $MaxTimeoutMs;

    /**
     * @var integer <p>Default review timeout, in milliseconds.</p>
     */
    public $DefaultTimeoutMs;

    /**
     * @param integer $MaxHeaderAllowList <p>Maximum number of entries in the Header allowlist.</p>
     * @param integer $MaxKeywordsPerDirection <p>Maximum number of keywords in a single direction.</p>
     * @param integer $InlineBodyBytes <p>Maximum size of the Body for direct inline review, in bytes.</p>
     * @param integer $MaxAcceptedBodyBytes <p>Maximum acceptable request Body size, in bytes.</p>
     * @param integer $TransferChunkBytes <p>Default shard size for oversized request Body, in bytes.</p>
     * @param integer $MaxTransferChunkBytes <p>Maximum shard size for oversized request Body, in bytes.</p>
     * @param integer $TransferTargetMaxChunks <p>Maximum number of shards for shard transfer.</p>
     * @param integer $MaxResponseBodyBytes <p>Maximum Body size for standard response review, in bytes.</p>
     * @param integer $MaxStreamEventBytes <p>Maximum size of a single streaming event, in bytes.</p>
     * @param integer $StreamRelayMaxConcurrentRequests <p>Default concurrent slots for Stream Relay on a single data plane instance.</p>
     * @param integer $MinTimeoutMs <p>Minimum review timeout, in milliseconds.</p>
     * @param integer $MaxTimeoutMs <p>Maximum review timeout, in milliseconds.</p>
     * @param integer $DefaultTimeoutMs <p>Default review timeout, in milliseconds.</p>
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
        if (array_key_exists("MaxHeaderAllowList",$param) and $param["MaxHeaderAllowList"] !== null) {
            $this->MaxHeaderAllowList = $param["MaxHeaderAllowList"];
        }

        if (array_key_exists("MaxKeywordsPerDirection",$param) and $param["MaxKeywordsPerDirection"] !== null) {
            $this->MaxKeywordsPerDirection = $param["MaxKeywordsPerDirection"];
        }

        if (array_key_exists("InlineBodyBytes",$param) and $param["InlineBodyBytes"] !== null) {
            $this->InlineBodyBytes = $param["InlineBodyBytes"];
        }

        if (array_key_exists("MaxAcceptedBodyBytes",$param) and $param["MaxAcceptedBodyBytes"] !== null) {
            $this->MaxAcceptedBodyBytes = $param["MaxAcceptedBodyBytes"];
        }

        if (array_key_exists("TransferChunkBytes",$param) and $param["TransferChunkBytes"] !== null) {
            $this->TransferChunkBytes = $param["TransferChunkBytes"];
        }

        if (array_key_exists("MaxTransferChunkBytes",$param) and $param["MaxTransferChunkBytes"] !== null) {
            $this->MaxTransferChunkBytes = $param["MaxTransferChunkBytes"];
        }

        if (array_key_exists("TransferTargetMaxChunks",$param) and $param["TransferTargetMaxChunks"] !== null) {
            $this->TransferTargetMaxChunks = $param["TransferTargetMaxChunks"];
        }

        if (array_key_exists("MaxResponseBodyBytes",$param) and $param["MaxResponseBodyBytes"] !== null) {
            $this->MaxResponseBodyBytes = $param["MaxResponseBodyBytes"];
        }

        if (array_key_exists("MaxStreamEventBytes",$param) and $param["MaxStreamEventBytes"] !== null) {
            $this->MaxStreamEventBytes = $param["MaxStreamEventBytes"];
        }

        if (array_key_exists("StreamRelayMaxConcurrentRequests",$param) and $param["StreamRelayMaxConcurrentRequests"] !== null) {
            $this->StreamRelayMaxConcurrentRequests = $param["StreamRelayMaxConcurrentRequests"];
        }

        if (array_key_exists("MinTimeoutMs",$param) and $param["MinTimeoutMs"] !== null) {
            $this->MinTimeoutMs = $param["MinTimeoutMs"];
        }

        if (array_key_exists("MaxTimeoutMs",$param) and $param["MaxTimeoutMs"] !== null) {
            $this->MaxTimeoutMs = $param["MaxTimeoutMs"];
        }

        if (array_key_exists("DefaultTimeoutMs",$param) and $param["DefaultTimeoutMs"] !== null) {
            $this->DefaultTimeoutMs = $param["DefaultTimeoutMs"];
        }
    }
}
