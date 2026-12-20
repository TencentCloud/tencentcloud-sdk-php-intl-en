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
 * API Key limit and usage information
 *
 * @method string getExclusiveQuota() Obtain <p>Exclusive limit. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method void setExclusiveQuota(string $ExclusiveQuota) Set <p>Exclusive limit. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method string getExclusiveUsed() Obtain <p>Used amount of the dedicated limit. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
 * @method void setExclusiveUsed(string $ExclusiveUsed) Set <p>Used amount of the dedicated limit. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
 * @method string getExclusiveRemain() Obtain <p>Remaining exclusive quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
 * @method void setExclusiveRemain(string $ExclusiveRemain) Set <p>Remaining exclusive quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
 * @method string getSharedQuota() Obtain <p>Shared quota limit. -1 means unlimited. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method void setSharedQuota(string $SharedQuota) Set <p>Shared quota limit. -1 means unlimited. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method string getSharedUsed() Obtain <p>Used amount of the shared quota. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
 * @method void setSharedUsed(string $SharedUsed) Set <p>Used amount of the shared quota. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
 * @method string getSharedRemain() Obtain <p>Remaining shared quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
 * @method void setSharedRemain(string $SharedRemain) Set <p>Remaining shared quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
 * @method string getTotalUsed() Obtain <p>Total used capacity in the current cycle: exclusive_used + shared_used + overflow_used</p>
 * @method void setTotalUsed(string $TotalUsed) Set <p>Total used capacity in the current cycle: exclusive_used + shared_used + overflow_used</p>
 * @method integer getStatus() Obtain <p>API Key quota package status. Value: 0 (normal), 1 (exhausted).</p>
 * @method void setStatus(integer $Status) Set <p>API Key quota package status. Value: 0 (normal), 1 (exhausted).</p>
 */
class SubPackageBalance extends AbstractModel
{
    /**
     * @var string <p>Exclusive limit. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     */
    public $ExclusiveQuota;

    /**
     * @var string <p>Used amount of the dedicated limit. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
     */
    public $ExclusiveUsed;

    /**
     * @var string <p>Remaining exclusive quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
     */
    public $ExclusiveRemain;

    /**
     * @var string <p>Shared quota limit. -1 means unlimited. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     */
    public $SharedQuota;

    /**
     * @var string <p>Used amount of the shared quota. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
     */
    public $SharedUsed;

    /**
     * @var string <p>Remaining shared quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
     */
    public $SharedRemain;

    /**
     * @var string <p>Total used capacity in the current cycle: exclusive_used + shared_used + overflow_used</p>
     */
    public $TotalUsed;

    /**
     * @var integer <p>API Key quota package status. Value: 0 (normal), 1 (exhausted).</p>
     */
    public $Status;

    /**
     * @param string $ExclusiveQuota <p>Exclusive limit. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     * @param string $ExclusiveUsed <p>Used amount of the dedicated limit. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
     * @param string $ExclusiveRemain <p>Remaining exclusive quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
     * @param string $SharedQuota <p>Shared quota limit. -1 means unlimited. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     * @param string $SharedUsed <p>Used amount of the shared quota. The measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is lite, the measurement unit is token.</li></ul>
     * @param string $SharedRemain <p>Remaining shared quota. Units are as follows:</p><ul><li>For the Professional package type, the unit is points;</li><li>For the Light package type, the unit is tokens.</li></ul>
     * @param string $TotalUsed <p>Total used capacity in the current cycle: exclusive_used + shared_used + overflow_used</p>
     * @param integer $Status <p>API Key quota package status. Value: 0 (normal), 1 (exhausted).</p>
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
        if (array_key_exists("ExclusiveQuota",$param) and $param["ExclusiveQuota"] !== null) {
            $this->ExclusiveQuota = $param["ExclusiveQuota"];
        }

        if (array_key_exists("ExclusiveUsed",$param) and $param["ExclusiveUsed"] !== null) {
            $this->ExclusiveUsed = $param["ExclusiveUsed"];
        }

        if (array_key_exists("ExclusiveRemain",$param) and $param["ExclusiveRemain"] !== null) {
            $this->ExclusiveRemain = $param["ExclusiveRemain"];
        }

        if (array_key_exists("SharedQuota",$param) and $param["SharedQuota"] !== null) {
            $this->SharedQuota = $param["SharedQuota"];
        }

        if (array_key_exists("SharedUsed",$param) and $param["SharedUsed"] !== null) {
            $this->SharedUsed = $param["SharedUsed"];
        }

        if (array_key_exists("SharedRemain",$param) and $param["SharedRemain"] !== null) {
            $this->SharedRemain = $param["SharedRemain"];
        }

        if (array_key_exists("TotalUsed",$param) and $param["TotalUsed"] !== null) {
            $this->TotalUsed = $param["TotalUsed"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
