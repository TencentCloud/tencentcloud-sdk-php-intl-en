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
 * Desensitization rule for the user group, which describes the desensitization method corresponding to the user group.
 *
 * @method string getGroupId() Obtain Workgroup ID, corresponding to the WeData user group ID. Required. String type. Example value: "17738042827013749"
 * @method void setGroupId(string $GroupId) Set Workgroup ID, corresponding to the WeData user group ID. Required. String type. Example value: "17738042827013749"
 * @method string getStrategyType() Obtain Desensitization method (policy type). Required. Passed through directly to DLC. Valid values: MASK_SHOW_FIRST_4 (keep the first four characters), MASK_SHOW_LAST_4 (keep the last four characters), MASK_HASH (hash desensitization), MASK_DATE_SHOW_YEAR (date desensitization keeping the year), MASK_NULL (set to NULL), MASK_DEFAULT (default desensitization).
 * @method void setStrategyType(string $StrategyType) Set Desensitization method (policy type). Required. Passed through directly to DLC. Valid values: MASK_SHOW_FIRST_4 (keep the first four characters), MASK_SHOW_LAST_4 (keep the last four characters), MASK_HASH (hash desensitization), MASK_DATE_SHOW_YEAR (date desensitization keeping the year), MASK_NULL (set to NULL), MASK_DEFAULT (default desensitization).
 * @method string getGroupName() Obtain User group name.
 * @method void setGroupName(string $GroupName) Set User group name.
 */
class DataMaskGroup extends AbstractModel
{
    /**
     * @var string Workgroup ID, corresponding to the WeData user group ID. Required. String type. Example value: "17738042827013749"
     */
    public $GroupId;

    /**
     * @var string Desensitization method (policy type). Required. Passed through directly to DLC. Valid values: MASK_SHOW_FIRST_4 (keep the first four characters), MASK_SHOW_LAST_4 (keep the last four characters), MASK_HASH (hash desensitization), MASK_DATE_SHOW_YEAR (date desensitization keeping the year), MASK_NULL (set to NULL), MASK_DEFAULT (default desensitization).
     */
    public $StrategyType;

    /**
     * @var string User group name.
     */
    public $GroupName;

    /**
     * @param string $GroupId Workgroup ID, corresponding to the WeData user group ID. Required. String type. Example value: "17738042827013749"
     * @param string $StrategyType Desensitization method (policy type). Required. Passed through directly to DLC. Valid values: MASK_SHOW_FIRST_4 (keep the first four characters), MASK_SHOW_LAST_4 (keep the last four characters), MASK_HASH (hash desensitization), MASK_DATE_SHOW_YEAR (date desensitization keeping the year), MASK_NULL (set to NULL), MASK_DEFAULT (default desensitization).
     * @param string $GroupName User group name.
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
        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("StrategyType",$param) and $param["StrategyType"] !== null) {
            $this->StrategyType = $param["StrategyType"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }
    }
}
