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
 * Result of creating a single tag
 *
 * @method string getTagName() Obtain Tag name (backfilled from the request parameter Tags[].Name)
 * @method void setTagName(string $TagName) Set Tag name (backfilled from the request parameter Tags[].Name)
 * @method string getTagId() Obtain Tag ID. It is non-zero when Result=1, and 0 when Result=2.
 * @method void setTagId(string $TagId) Set Tag ID. It is non-zero when Result=1, and 0 when Result=2.
 * @method integer getResult() Obtain Status code of the processing result. 1-Success (including reuse of the same name), 2-Failure.
 * @method void setResult(integer $Result) Set Status code of the processing result. 1-Success (including reuse of the same name), 2-Failure.
 * @method boolean getIsNewAdd() Obtain Indicates whether it is newly added this time. True-Newly created this time, false-Reused because the same name already exists.
 * @method void setIsNewAdd(boolean $IsNewAdd) Set Indicates whether it is newly added this time. True-Newly created this time, false-Reused because the same name already exists.
 * @method string getErrorCode() Obtain Error code of the failure (non-empty when Result=2)
 * @method void setErrorCode(string $ErrorCode) Set Error code of the failure (non-empty when Result=2)
 * @method string getErrorMessage() Obtain Error message of the failure (non-empty when Result=2)
 * @method void setErrorMessage(string $ErrorMessage) Set Error message of the failure (non-empty when Result=2)
 * @method array getTagValues() Obtain Creation result of tag values under this tag (the order corresponds to the request parameter Tags[i].TagValues[])
 * @method void setTagValues(array $TagValues) Set Creation result of tag values under this tag (the order corresponds to the request parameter Tags[i].TagValues[])
 */
class CreateTagResultItem extends AbstractModel
{
    /**
     * @var string Tag name (backfilled from the request parameter Tags[].Name)
     */
    public $TagName;

    /**
     * @var string Tag ID. It is non-zero when Result=1, and 0 when Result=2.
     */
    public $TagId;

    /**
     * @var integer Status code of the processing result. 1-Success (including reuse of the same name), 2-Failure.
     */
    public $Result;

    /**
     * @var boolean Indicates whether it is newly added this time. True-Newly created this time, false-Reused because the same name already exists.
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
     * @var array Creation result of tag values under this tag (the order corresponds to the request parameter Tags[i].TagValues[])
     */
    public $TagValues;

    /**
     * @param string $TagName Tag name (backfilled from the request parameter Tags[].Name)
     * @param string $TagId Tag ID. It is non-zero when Result=1, and 0 when Result=2.
     * @param integer $Result Status code of the processing result. 1-Success (including reuse of the same name), 2-Failure.
     * @param boolean $IsNewAdd Indicates whether it is newly added this time. True-Newly created this time, false-Reused because the same name already exists.
     * @param string $ErrorCode Error code of the failure (non-empty when Result=2)
     * @param string $ErrorMessage Error message of the failure (non-empty when Result=2)
     * @param array $TagValues Creation result of tag values under this tag (the order corresponds to the request parameter Tags[i].TagValues[])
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
        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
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

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new CreateTagValueResultItem();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }
    }
}
