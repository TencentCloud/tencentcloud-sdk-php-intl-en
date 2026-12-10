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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Result of creating a single tag value
 *
 * @method string getTagValue() Obtain Tag value content (backfilled with the request parameter TagValues[].TagValue)
 * @method void setTagValue(string $TagValue) Set Tag value content (backfilled with the request parameter TagValues[].TagValue)
 * @method string getTagValueId() Obtain Tag value ID. It is non-zero when Result=1, and 0 when Result=2.
 * @method void setTagValueId(string $TagValueId) Set Tag value ID. It is non-zero when Result=1, and 0 when Result=2.
 * @method integer getResult() Obtain Status code of the processing result. 1-Success, 2-Failure.
 * @method void setResult(integer $Result) Set Status code of the processing result. 1-Success, 2-Failure.
 * @method boolean getIsNewAdd() Obtain Indicates whether it is newly added this time. True-Newly created this time, false-Existing and reused.
 * @method void setIsNewAdd(boolean $IsNewAdd) Set Indicates whether it is newly added this time. True-Newly created this time, false-Existing and reused.
 * @method string getErrorCode() Obtain Error code of the failure (non-empty when Result=2)
 * @method void setErrorCode(string $ErrorCode) Set Error code of the failure (non-empty when Result=2)
 * @method string getErrorMessage() Obtain Error message of the failure (non-empty when Result=2)
 * @method void setErrorMessage(string $ErrorMessage) Set Error message of the failure (non-empty when Result=2)
 */
class CreateTagValueResultItem extends AbstractModel
{
    /**
     * @var string Tag value content (backfilled with the request parameter TagValues[].TagValue)
     */
    public $TagValue;

    /**
     * @var string Tag value ID. It is non-zero when Result=1, and 0 when Result=2.
     */
    public $TagValueId;

    /**
     * @var integer Status code of the processing result. 1-Success, 2-Failure.
     */
    public $Result;

    /**
     * @var boolean Indicates whether it is newly added this time. True-Newly created this time, false-Existing and reused.
     */
    public $IsNewAdd;

    /**
     * @var string Error code of the failure (non-empty when Result=2)
     */
    public $ErrorCode;

    /**
     * @var string Error message of the failure (non-empty when Result=2)
     */
    public $ErrorMessage;

    /**
     * @param string $TagValue Tag value content (backfilled with the request parameter TagValues[].TagValue)
     * @param string $TagValueId Tag value ID. It is non-zero when Result=1, and 0 when Result=2.
     * @param integer $Result Status code of the processing result. 1-Success, 2-Failure.
     * @param boolean $IsNewAdd Indicates whether it is newly added this time. True-Newly created this time, false-Existing and reused.
     * @param string $ErrorCode Error code of the failure (non-empty when Result=2)
     * @param string $ErrorMessage Error message of the failure (non-empty when Result=2)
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
        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("IsNewAdd",$param) and $param["IsNewAdd"] !== null) {
            $this->IsNewAdd = $param["IsNewAdd"];
        }

        if (array_key_exists("ErrorCode",$param) and $param["ErrorCode"] !== null) {
            $this->ErrorCode = $param["ErrorCode"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }
    }
}
