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
 * UpdateCfsRule request structure.
 *
 * @method string getPGroupId() Obtain Permission group ID, which can be obtained through the [DescribeCfsPGroups API](https://www.tencentcloud.com/document/api/582/38157?from_cn_redirect=1).
 * @method void setPGroupId(string $PGroupId) Set Permission group ID, which can be obtained through the [DescribeCfsPGroups API](https://www.tencentcloud.com/document/api/582/38157?from_cn_redirect=1).
 * @method string getRuleId() Obtain Rule ID, which can be obtained through the [DescribeCfsRules](https://www.tencentcloud.com/document/api/582/38156?from_cn_redirect=1) API.
 * @method void setRuleId(string $RuleId) Set Rule ID, which can be obtained through the [DescribeCfsRules](https://www.tencentcloud.com/document/api/582/38156?from_cn_redirect=1) API.
 * @method string getAuthClientIp() Obtain Enter a single IP or IP range, such as 10.1.10.11 or 10.10.1.0/24. The default address is *, indicating that all IPs are allowed. Be sure to enter the CVM instance's private network IP.
 * @method void setAuthClientIp(string $AuthClientIp) Set Enter a single IP or IP range, such as 10.1.10.11 or 10.10.1.0/24. The default address is *, indicating that all IPs are allowed. Be sure to enter the CVM instance's private network IP.
 * @method string getRWPermission() Obtain Read-write permissions. The value can be RO or RW. Wherein, "RO" indicates read-only and "RW" indicates read-write. It is read-only by default if not specified.
 * @method void setRWPermission(string $RWPermission) Set Read-write permissions. The value can be RO or RW. Wherein, "RO" indicates read-only and "RW" indicates read-write. It is read-only by default if not specified.
 * @method string getUserPermission() Obtain User permissions. Valid values: all_squash, no_all_squash, root_squash, and no_root_squash. The default value is root_squash
all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

 * @method void setUserPermission(string $UserPermission) Set User permissions. Valid values: all_squash, no_all_squash, root_squash, and no_root_squash. The default value is root_squash
all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

 * @method integer getPriority() Obtain Rule priority. The parameter range is 1-100. "1" indicates the highest and "100" indicates the lowest. The default value is 100.
 * @method void setPriority(integer $Priority) Set Rule priority. The parameter range is 1-100. "1" indicates the highest and "100" indicates the lowest. The default value is 100.
 */
class UpdateCfsRuleRequest extends AbstractModel
{
    /**
     * @var string Permission group ID, which can be obtained through the [DescribeCfsPGroups API](https://www.tencentcloud.com/document/api/582/38157?from_cn_redirect=1).
     */
    public $PGroupId;

    /**
     * @var string Rule ID, which can be obtained through the [DescribeCfsRules](https://www.tencentcloud.com/document/api/582/38156?from_cn_redirect=1) API.
     */
    public $RuleId;

    /**
     * @var string Enter a single IP or IP range, such as 10.1.10.11 or 10.10.1.0/24. The default address is *, indicating that all IPs are allowed. Be sure to enter the CVM instance's private network IP.
     */
    public $AuthClientIp;

    /**
     * @var string Read-write permissions. The value can be RO or RW. Wherein, "RO" indicates read-only and "RW" indicates read-write. It is read-only by default if not specified.
     */
    public $RWPermission;

    /**
     * @var string User permissions. Valid values: all_squash, no_all_squash, root_squash, and no_root_squash. The default value is root_squash
all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

     */
    public $UserPermission;

    /**
     * @var integer Rule priority. The parameter range is 1-100. "1" indicates the highest and "100" indicates the lowest. The default value is 100.
     */
    public $Priority;

    /**
     * @param string $PGroupId Permission group ID, which can be obtained through the [DescribeCfsPGroups API](https://www.tencentcloud.com/document/api/582/38157?from_cn_redirect=1).
     * @param string $RuleId Rule ID, which can be obtained through the [DescribeCfsRules](https://www.tencentcloud.com/document/api/582/38156?from_cn_redirect=1) API.
     * @param string $AuthClientIp Enter a single IP or IP range, such as 10.1.10.11 or 10.10.1.0/24. The default address is *, indicating that all IPs are allowed. Be sure to enter the CVM instance's private network IP.
     * @param string $RWPermission Read-write permissions. The value can be RO or RW. Wherein, "RO" indicates read-only and "RW" indicates read-write. It is read-only by default if not specified.
     * @param string $UserPermission User permissions. Valid values: all_squash, no_all_squash, root_squash, and no_root_squash. The default value is root_squash
all_squash: All access users (including root users) are mapped to anonymous users or groups.
no_all_squash: All access users (including root users) retain their original UID/GID information.
root_squash: Maps root users to anonymous users or groups, while non-root users retain their original UID/GID information.
no_root_squash: The effect is the same as that of no_all_squash. All access users (including root users) retain their original UID/GID information.

     * @param integer $Priority Rule priority. The parameter range is 1-100. "1" indicates the highest and "100" indicates the lowest. The default value is 100.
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
        if (array_key_exists("PGroupId",$param) and $param["PGroupId"] !== null) {
            $this->PGroupId = $param["PGroupId"];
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
