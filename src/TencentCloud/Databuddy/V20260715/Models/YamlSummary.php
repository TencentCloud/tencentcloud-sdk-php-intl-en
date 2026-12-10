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
 * Summary of YAML operations.
 *
 * @method integer getTotalItems() Obtain Total number.
 * @method void setTotalItems(integer $TotalItems) Set Total number.
 * @method integer getSuccessCount() Obtain Successful Request
 * @method void setSuccessCount(integer $SuccessCount) Set Successful Request
 * @method integer getFailedCount() Obtain Failed Request
 * @method void setFailedCount(integer $FailedCount) Set Failed Request
 * @method string getOperationType() Obtain Operation type.
 * @method void setOperationType(string $OperationType) Set Operation type.
 */
class YamlSummary extends AbstractModel
{
    /**
     * @var integer Total number.
     */
    public $TotalItems;

    /**
     * @var integer Successful Request
     */
    public $SuccessCount;

    /**
     * @var integer Failed Request
     */
    public $FailedCount;

    /**
     * @var string Operation type.
     */
    public $OperationType;

    /**
     * @param integer $TotalItems Total number.
     * @param integer $SuccessCount Successful Request
     * @param integer $FailedCount Failed Request
     * @param string $OperationType Operation type.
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
        if (array_key_exists("TotalItems",$param) and $param["TotalItems"] !== null) {
            $this->TotalItems = $param["TotalItems"];
        }

        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("FailedCount",$param) and $param["FailedCount"] !== null) {
            $this->FailedCount = $param["FailedCount"];
        }

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }
    }
}
