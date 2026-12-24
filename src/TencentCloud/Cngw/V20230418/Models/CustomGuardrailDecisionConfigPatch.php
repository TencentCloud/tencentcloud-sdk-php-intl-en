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
 * Partial update configuration. Only explicitly provided fields are updated. Fields not passed are retained. Conditional required fields are validated against the merged complete policy, and you are not required to resend all configurations each time.
 *
 * @method string getContractMode() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Only field_mapping (custom field mapping) is supported and must be explicitly specified. standard_v2, empty strings, or null are not allowed. This only determines how the review response is parsed. The gateway still encapsulates the review request using the unified Schema 2.0.</p>
 * @method void setContractMode(string $ContractMode) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Only field_mapping (custom field mapping) is supported and must be explicitly specified. standard_v2, empty strings, or null are not allowed. This only determines how the review response is parsed. The gateway still encapsulates the review request using the unified Schema 2.0.</p>
 * @method string getBlockMessageMode() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. You must explicitly specify default or response. default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
 * @method void setBlockMessageMode(string $BlockMessageMode) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. You must explicitly specify default or response. default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
 * @method string getBlockMessage() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Default/fallback block message, 1 to 512 characters in length. It does not replace the Body. Required and cannot be blank when BlockMessageMode=default. It can be omitted when response mode is used for creation or draft testing, and the backend adds a system fallback message. When modifying, omit this field to retain the original value. An explicit empty value is not used to clear the message.</p>
 * @method void setBlockMessage(string $BlockMessage) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Default/fallback block message, 1 to 512 characters in length. It does not replace the Body. Required and cannot be blank when BlockMessageMode=default. It can be omitted when response mode is used for creation or draft testing, and the backend adds a system fallback message. When modifying, omit this field to retain the original value. An explicit empty value is not used to clear the message.</p>
 * @method boolean getRewriteEnabled() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
 * @method void setRewriteEnabled(boolean $RewriteEnabled) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
 * @method CustomGuardrailFieldMappingPatch getFieldMapping() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
 * @method void setFieldMapping(CustomGuardrailFieldMappingPatch $FieldMapping) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
 */
class CustomGuardrailDecisionConfigPatch extends AbstractModel
{
    /**
     * @var string <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Only field_mapping (custom field mapping) is supported and must be explicitly specified. standard_v2, empty strings, or null are not allowed. This only determines how the review response is parsed. The gateway still encapsulates the review request using the unified Schema 2.0.</p>
     */
    public $ContractMode;

    /**
     * @var string <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. You must explicitly specify default or response. default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
     */
    public $BlockMessageMode;

    /**
     * @var string <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Default/fallback block message, 1 to 512 characters in length. It does not replace the Body. Required and cannot be blank when BlockMessageMode=default. It can be omitted when response mode is used for creation or draft testing, and the backend adds a system fallback message. When modifying, omit this field to retain the original value. An explicit empty value is not used to clear the message.</p>
     */
    public $BlockMessage;

    /**
     * @var boolean <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
     */
    public $RewriteEnabled;

    /**
     * @var CustomGuardrailFieldMappingPatch <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
     */
    public $FieldMapping;

    /**
     * @param string $ContractMode <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Only field_mapping (custom field mapping) is supported and must be explicitly specified. standard_v2, empty strings, or null are not allowed. This only determines how the review response is parsed. The gateway still encapsulates the review request using the unified Schema 2.0.</p>
     * @param string $BlockMessageMode <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. You must explicitly specify default or response. default uses BlockMessage. response uses FieldMapping.MessageFieldPath to read the message. If the value is missing or invalid, the default text is used. When set to default, BlockMessage is required. When set to response, MessageFieldPath is required.</p>
     * @param string $BlockMessage <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Default/fallback block message, 1 to 512 characters in length. It does not replace the Body. Required and cannot be blank when BlockMessageMode=default. It can be omitted when response mode is used for creation or draft testing, and the backend adds a system fallback message. When modifying, omit this field to retain the original value. An explicit empty value is not used to clear the message.</p>
     * @param boolean $RewriteEnabled <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Whether to allow output content replacement. Defaults to false when omitted. When enabled and RewriteFieldPath is configured, if the field exists in the output moderation response, replace takes priority. It does not require HitFieldPath/HitValue to match, nor does it require the engine decision=replace. Only when the replacement field does not exist is the hit rule processed. Input is never replaced. observe only records and does not block or replace. An invalid replacement body is a moderation exception. For streaming, only the current unsent batch is replaced. Content that has already been sent cannot be withdrawn.</p>
     * @param CustomGuardrailFieldMappingPatch $FieldMapping <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Response field mapping required for custom mode. HitFieldPath and HitValue are required. When output replacement is enabled and the replacement field exists, replace takes priority. Otherwise, the hit field must exist and be a valid scalar of the same type. If the values are equal, block is applied. If they are not equal, allow is applied. A missing or invalid hit field is an invalid moderation response and cannot be treated as a safe pass.</p>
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
            $this->FieldMapping = new CustomGuardrailFieldMappingPatch();
            $this->FieldMapping->deserialize($param["FieldMapping"]);
        }
    }
}
