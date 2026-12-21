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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyLogAnalysisStoreRegion request structure.
 *
 * @method string getStoreRegion() Obtain <p>Storage region</p>
 * @method void setStoreRegion(string $StoreRegion) Set <p>Storage region</p>
 * @method boolean getCleanHistoryLog() Obtain <p>Whether to clear historical data</p>
 * @method void setCleanHistoryLog(boolean $CleanHistoryLog) Set <p>Whether to clear historical data</p>
 * @method array getMemberId() Obtain <p>Member id of the group account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account</p>
 */
class ModifyLogAnalysisStoreRegionRequest extends AbstractModel
{
    /**
     * @var string <p>Storage region</p>
     */
    public $StoreRegion;

    /**
     * @var boolean <p>Whether to clear historical data</p>
     */
    public $CleanHistoryLog;

    /**
     * @var array <p>Member id of the group account</p>
     */
    public $MemberId;

    /**
     * @param string $StoreRegion <p>Storage region</p>
     * @param boolean $CleanHistoryLog <p>Whether to clear historical data</p>
     * @param array $MemberId <p>Member id of the group account</p>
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
        if (array_key_exists("StoreRegion",$param) and $param["StoreRegion"] !== null) {
            $this->StoreRegion = $param["StoreRegion"];
        }

        if (array_key_exists("CleanHistoryLog",$param) and $param["CleanHistoryLog"] !== null) {
            $this->CleanHistoryLog = $param["CleanHistoryLog"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
