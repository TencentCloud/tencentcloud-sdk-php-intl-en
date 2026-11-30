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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Permission Group Rule List
 *
 * @method string getRuleId() Obtain Rule ID
 * @method void setRuleId(string $RuleId) Set Rule ID
 * @method string getAuthClientIp() Obtain Accessible Client IP
 * @method void setAuthClientIp(string $AuthClientIp) Set Accessible Client IP
 * @method string getRWPermission() Obtain Read-write permissions. Wherein, "RO" indicates read-only and "RW" indicates read-write.
 * @method void setRWPermission(string $RWPermission) Set Read-write permissions. Wherein, "RO" indicates read-only and "RW" indicates read-write.
 * @method string getUserPermission() Obtain all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

 * @method void setUserPermission(string $UserPermission) Set all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

 * @method integer getPriority() Obtain Rule priority. The parameter range is 1–100. "1" indicates the highest and "100" indicates the lowest.
 * @method void setPriority(integer $Priority) Set Rule priority. The parameter range is 1–100. "1" indicates the highest and "100" indicates the lowest.
 */
class PGroupRuleInfo extends AbstractModel
{
    /**
     * @var string Rule ID
     */
    public $RuleId;

    /**
     * @var string Accessible Client IP
     */
    public $AuthClientIp;

    /**
     * @var string Read-write permissions. Wherein, "RO" indicates read-only and "RW" indicates read-write.
     */
    public $RWPermission;

    /**
     * @var string all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

     */
    public $UserPermission;

    /**
     * @var integer Rule priority. The parameter range is 1–100. "1" indicates the highest and "100" indicates the lowest.
     */
    public $Priority;

    /**
     * @param string $RuleId Rule ID
     * @param string $AuthClientIp Accessible Client IP
     * @param string $RWPermission Read-write permissions. Wherein, "RO" indicates read-only and "RW" indicates read-write.
     * @param string $UserPermission all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

     * @param integer $Priority Rule priority. The parameter range is 1–100. "1" indicates the highest and "100" indicates the lowest.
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
        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("AuthClientIp",$param) and $param["AuthClientIp"] !== null) {
            $this->AuthClientIp = $param["AuthClientIp"];
        }

        if (array_key_exists("RWPermission",$param) and $param["RWPermission"] !== null) {
            $this->RWPermission = $param["RWPermission"];
        }

        if (array_key_exists("UserPermission",$param) and $param["UserPermission"] !== null) {
            $this->UserPermission = $param["UserPermission"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }
    }
}
