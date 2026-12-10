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
 * Batch asset tagging response (output parameters only)
 *
 * @method integer getSuccessCount() Obtain Number of assets successfully tagged
 * @method void setSuccessCount(integer $SuccessCount) Set Number of assets successfully tagged
 * @method integer getFailureCount() Obtain Number of assets that failed to be tagged
 * @method void setFailureCount(integer $FailureCount) Set Number of assets that failed to be tagged
 * @method array getResults() Obtain Detailed tagging result of each asset, corresponding to the order of the input parameter Items.
 * @method void setResults(array $Results) Set Detailed tagging result of each asset, corresponding to the order of the input parameter Items.
 */
class BatchAttachAssetTagRsp extends AbstractModel
{
    /**
     * @var integer Number of assets successfully tagged
     */
    public $SuccessCount;

    /**
     * @var integer Number of assets that failed to be tagged
     */
    public $FailureCount;

    /**
     * @var array Detailed tagging result of each asset, corresponding to the order of the input parameter Items.
     */
    public $Results;

    /**
     * @param integer $SuccessCount Number of assets successfully tagged
     * @param integer $FailureCount Number of assets that failed to be tagged
     * @param array $Results Detailed tagging result of each asset, corresponding to the order of the input parameter Items.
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
        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("FailureCount",$param) and $param["FailureCount"] !== null) {
            $this->FailureCount = $param["FailureCount"];
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = [];
            foreach ($param["Results"] as $key => $value){
                $obj = new AttachAssetTagResult();
                $obj->deserialize($value);
                array_push($this->Results, $obj);
            }
        }
    }
}
