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
 * Custom guardrail moderation response judgment configuration.
 *
 * @method string getContractMode() Obtain <p>Saved judgment mode. New configurations support only field_mapping. Existing policies may return standard_v2. Migration is not required for querying, deleting, or disabling. Migration is required before modifying the judgment configuration or re-enabling.</p>
 * @method void setContractMode(string $ContractMode) Set <p>Saved judgment mode. New configurations support only field_mapping. Existing policies may return standard_v2. Migration is not required for querying, deleting, or disabling. Migration is required before modifying the judgment configuration or re-enabling.</p>
 * @method string getBlockMessageMode() Obtain <p>You must explicitly specify default or response. Default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
 * @method void setBlockMessageMode(string $BlockMessageMode) Set <p>You must explicitly specify default or response. Default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
 * @method string getBlockMessage() Obtain <p>Default/fallback block message for this policy, up to 512 characters. If not configured or empty, the system default message selected based on the request language is used. It is not the replaced business response Body.</p>
 * @method void setBlockMessage(string $BlockMessage) Set <p>Default/fallback block message for this policy, up to 512 characters. If not configured or empty, the system default message selected based on the request language is used. It is not the replaced business response Body.</p>
 * @method boolean getRewriteEnabled() Obtain <p>Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
 * @method void setRewriteEnabled(boolean $RewriteEnabled) Set <p>Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
 * @method CustomGuardrailFieldMapping getFieldMapping() Obtain <p>Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
 * @method void setFieldMapping(CustomGuardrailFieldMapping $FieldMapping) Set <p>Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
 */
class CustomGuardrailDecisionConfig extends AbstractModel
{
    /**
     * @var string <p>Saved judgment mode. New configurations support only field_mapping. Existing policies may return standard_v2. Migration is not required for querying, deleting, or disabling. Migration is required before modifying the judgment configuration or re-enabling.</p>
     */
    public $ContractMode;

    /**
     * @var string <p>You must explicitly specify default or response. Default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
     */
    public $BlockMessageMode;

    /**
     * @var string <p>Default/fallback block message for this policy, up to 512 characters. If not configured or empty, the system default message selected based on the request language is used. It is not the replaced business response Body.</p>
     */
    public $BlockMessage;

    /**
     * @var boolean <p>Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
     */
    public $RewriteEnabled;

    /**
     * @var CustomGuardrailFieldMapping <p>Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
     */
    public $FieldMapping;

    /**
     * @param string $ContractMode <p>Saved judgment mode. New configurations support only field_mapping. Existing policies may return standard_v2. Migration is not required for querying, deleting, or disabling. Migration is required before modifying the judgment configuration or re-enabling.</p>
     * @param string $BlockMessageMode <p>You must explicitly specify default or response. Default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
     * @param string $BlockMessage <p>Default/fallback block message for this policy, up to 512 characters. If not configured or empty, the system default message selected based on the request language is used. It is not the replaced business response Body.</p>
     * @param boolean $RewriteEnabled <p>Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
     * @param CustomGuardrailFieldMapping $FieldMapping <p>Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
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
        if (array_key_exists("ContractMode",$param) and $param["ContractMode"] !== null) {
            $this->ContractMode = $param["ContractMode"];
        }

        if (array_key_exists("BlockMessageMode",$param) and $param["BlockMessageMode"] !== null) {
            $this->BlockMessageMode = $param["BlockMessageMode"];
        }

        if (array_key_exists("BlockMessage",$param) and $param["BlockMessage"] !== null) {
            $this->BlockMessage = $param["BlockMessage"];
        }

        if (array_key_exists("RewriteEnabled",$param) and $param["RewriteEnabled"] !== null) {
            $this->RewriteEnabled = $param["RewriteEnabled"];
        }

        if (array_key_exists("FieldMapping",$param) and $param["FieldMapping"] !== null) {
            $this->FieldMapping = new CustomGuardrailFieldMapping();
            $this->FieldMapping->deserialize($param["FieldMapping"]);
        }
    }
}
