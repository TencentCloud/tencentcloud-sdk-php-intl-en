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
 * Token quota information
 *
 * @method string getPkgId() Obtain Quota package ID.
 * @method void setPkgId(string $PkgId) Set Quota package ID.
 * @method integer getStatus() Obtain Quota package status. Value: 1 (normal), 3 (exhausted), 4 (terminated).
 * @method void setStatus(integer $Status) Set Quota package status. Value: 1 (normal), 3 (exhausted), 4 (terminated).
 * @method string getCycleUnit() Obtain Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).
 * @method void setCycleUnit(string $CycleUnit) Set Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).
 * @method string getCycleCredits() Obtain Dimensional quota for the current period (total number of tokens). Use a string to avoid precision loss for large numbers.
 * @method void setCycleCredits(string $CycleCredits) Set Dimensional quota for the current period (total number of tokens). Use a string to avoid precision loss for large numbers.
 * @method string getCycleUsed() Obtain Used amount in the current period for the dimension (number of tokens). Use a string to avoid precision loss for large numbers.
 * @method void setCycleUsed(string $CycleUsed) Set Used amount in the current period for the dimension (number of tokens). Use a string to avoid precision loss for large numbers.
 * @method string getStartTime() Obtain Quota effective start time.
 * @method void setStartTime(string $StartTime) Set Quota effective start time.
 * @method string getExpireTime() Obtain Quota expiration time.
 * @method void setExpireTime(string $ExpireTime) Set Quota expiration time.
 */
class QuotaInfo extends AbstractModel
{
    /**
     * @var string Quota package ID.
     */
    public $PkgId;

    /**
     * @var integer Quota package status. Value: 1 (normal), 3 (exhausted), 4 (terminated).
     */
    public $Status;

    /**
     * @var string Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).
     */
    public $CycleUnit;

    /**
     * @var string Dimensional quota for the current period (total number of tokens). Use a string to avoid precision loss for large numbers.
     */
    public $CycleCredits;

    /**
     * @var string Used amount in the current period for the dimension (number of tokens). Use a string to avoid precision loss for large numbers.
     */
    public $CycleUsed;

    /**
     * @var string Quota effective start time.
     */
    public $StartTime;

    /**
     * @var string Quota expiration time.
     */
    public $ExpireTime;

    /**
     * @param string $PkgId Quota package ID.
     * @param integer $Status Quota package status. Value: 1 (normal), 3 (exhausted), 4 (terminated).
     * @param string $CycleUnit Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).
     * @param string $CycleCredits Dimensional quota for the current period (total number of tokens). Use a string to avoid precision loss for large numbers.
     * @param string $CycleUsed Used amount in the current period for the dimension (number of tokens). Use a string to avoid precision loss for large numbers.
     * @param string $StartTime Quota effective start time.
     * @param string $ExpireTime Quota expiration time.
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
        if (array_key_exists("PkgId",$param) and $param["PkgId"] !== null) {
            $this->PkgId = $param["PkgId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CycleUnit",$param) and $param["CycleUnit"] !== null) {
            $this->CycleUnit = $param["CycleUnit"];
        }

        if (array_key_exists("CycleCredits",$param) and $param["CycleCredits"] !== null) {
            $this->CycleCredits = $param["CycleCredits"];
        }

        if (array_key_exists("CycleUsed",$param) and $param["CycleUsed"] !== null) {
            $this->CycleUsed = $param["CycleUsed"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }
    }
}
