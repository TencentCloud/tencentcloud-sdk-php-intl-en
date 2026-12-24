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
 * Vulnerability fix item, specifying a vulnerability or KB patch and its target hosts.
 *
 * @method array getInstanceIds() Obtain List of host instance IDs to fix.
Input parameter limit: Up to 3,000 instance IDs per item.
 * @method void setInstanceIds(array $InstanceIds) Set List of host instance IDs to fix.
Input parameter limit: Up to 3,000 instance IDs per item.
 * @method integer getVulId() Obtain Vulnerability ID. Either this parameter or KBId must be specified.
 * @method void setVulId(integer $VulId) Set Vulnerability ID. Either this parameter or KBId must be specified.
 * @method integer getKBId() Obtain KB patch ID. Either this parameter or VulId must be specified.
 * @method void setKBId(integer $KBId) Set KB patch ID. Either this parameter or VulId must be specified.
 */
class VulFixItem extends AbstractModel
{
    /**
     * @var array List of host instance IDs to fix.
Input parameter limit: Up to 3,000 instance IDs per item.
     */
    public $InstanceIds;

    /**
     * @var integer Vulnerability ID. Either this parameter or KBId must be specified.
     */
    public $VulId;

    /**
     * @var integer KB patch ID. Either this parameter or VulId must be specified.
     */
    public $KBId;

    /**
     * @param array $InstanceIds List of host instance IDs to fix.
Input parameter limit: Up to 3,000 instance IDs per item.
     * @param integer $VulId Vulnerability ID. Either this parameter or KBId must be specified.
     * @param integer $KBId KB patch ID. Either this parameter or VulId must be specified.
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
        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("VulId",$param) and $param["VulId"] !== null) {
            $this->VulId = $param["VulId"];
        }

        if (array_key_exists("KBId",$param) and $param["KBId"] !== null) {
            $this->KBId = $param["KBId"];
        }
    }
}
