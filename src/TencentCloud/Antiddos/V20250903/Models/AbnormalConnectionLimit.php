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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Abnormal connection protection configuration.
 *
 * @method integer getAbnormalConnectThreshold() Obtain <p>Limit on the number of abnormal connections, which limits the number of abnormal connections from a single source IP at the same time. 0 indicates that the limit is disabled. Value range: 0-4294967295.</p><p>Valid range: [0, 4294967295]</p>
 * @method void setAbnormalConnectThreshold(integer $AbnormalConnectThreshold) Set <p>Limit on the number of abnormal connections, which limits the number of abnormal connections from a single source IP at the same time. 0 indicates that the limit is disabled. Value range: 0-4294967295.</p><p>Valid range: [0, 4294967295]</p>
 * @method AbnormalConnectCondition getAbnormalConnectCondition() Obtain <p>Conditions for determining abnormal connections. If any condition is met, it is counted as one abnormal connection.</p>
 * @method void setAbnormalConnectCondition(AbnormalConnectCondition $AbnormalConnectCondition) Set <p>Conditions for determining abnormal connections. If any condition is met, it is counted as one abnormal connection.</p>
 */
class AbnormalConnectionLimit extends AbstractModel
{
    /**
     * @var integer <p>Limit on the number of abnormal connections, which limits the number of abnormal connections from a single source IP at the same time. 0 indicates that the limit is disabled. Value range: 0-4294967295.</p><p>Valid range: [0, 4294967295]</p>
     */
    public $AbnormalConnectThreshold;

    /**
     * @var AbnormalConnectCondition <p>Conditions for determining abnormal connections. If any condition is met, it is counted as one abnormal connection.</p>
     */
    public $AbnormalConnectCondition;

    /**
     * @param integer $AbnormalConnectThreshold <p>Limit on the number of abnormal connections, which limits the number of abnormal connections from a single source IP at the same time. 0 indicates that the limit is disabled. Value range: 0-4294967295.</p><p>Valid range: [0, 4294967295]</p>
     * @param AbnormalConnectCondition $AbnormalConnectCondition <p>Conditions for determining abnormal connections. If any condition is met, it is counted as one abnormal connection.</p>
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
        if (array_key_exists("AbnormalConnectThreshold",$param) and $param["AbnormalConnectThreshold"] !== null) {
            $this->AbnormalConnectThreshold = $param["AbnormalConnectThreshold"];
        }

        if (array_key_exists("AbnormalConnectCondition",$param) and $param["AbnormalConnectCondition"] !== null) {
            $this->AbnormalConnectCondition = new AbnormalConnectCondition();
            $this->AbnormalConnectCondition->deserialize($param["AbnormalConnectCondition"]);
        }
    }
}
