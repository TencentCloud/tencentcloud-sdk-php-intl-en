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
 * ModifyOrganizationAutoShareConfig request structure.
 *
 * @method boolean getEnabled() Obtain <p>Auto-share switch. true indicates enabling or modifying the auto-share configuration, and false indicates disabling auto-share.<br>Note: When disabling, only Enabled=false can be passed in. Passing in other fields returns a parameter error. Disabling only stops subsequent auto-sharing and does not revoke existing shares.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Auto-share switch. true indicates enabling or modifying the auto-share configuration, and false indicates disabling auto-share.<br>Note: When disabling, only Enabled=false can be passed in. Passing in other fields returns a parameter error. Disabling only stops subsequent auto-sharing and does not revoke existing shares.</p>
 * @method integer getOwnerAppID() Obtain <p>AppID of the order account that serves as the sharing source.<br>Note: This parameter is required when Enabled is true. It must be the administrator or delegated administrator account of the current organization, and it must be able to manage all organization members (a delegated administrator that can manage only some members cannot be selected). You can obtain this value through the DescribeOrganizationAutoShareConfig API.</p>
 * @method void setOwnerAppID(integer $OwnerAppID) Set <p>AppID of the order account that serves as the sharing source.<br>Note: This parameter is required when Enabled is true. It must be the administrator or delegated administrator account of the current organization, and it must be able to manage all organization members (a delegated administrator that can manage only some members cannot be selected). You can obtain this value through the DescribeOrganizationAutoShareConfig API.</p>
 * @method string getAccountScope() Obtain <p>Account scope for auto-sharing. Valid values:<br>ALL: All organization accounts<br>ADMIN: Administrator and delegated administrators<br>Note: This parameter is required when Enabled is true.</p>
 * @method void setAccountScope(string $AccountScope) Set <p>Account scope for auto-sharing. Valid values:<br>ALL: All organization accounts<br>ADMIN: Administrator and delegated administrators<br>Note: This parameter is required when Enabled is true.</p>
 * @method array getModuleList() Obtain <p>List of billing modules for which auto-sharing is enabled.<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scanning<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scanning<br>RASP: Application protection<br>Note: This parameter is required when Enabled is true. Pass in at least one item, up to 9 items, and duplicates are not supported. Modules of the same order table cannot be passed in at the same time. COS audit does not support organization auto-sharing. Use the ModifyCosAuditMonitorAccount API to maintain sharing.</p>
 * @method void setModuleList(array $ModuleList) Set <p>List of billing modules for which auto-sharing is enabled.<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scanning<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scanning<br>RASP: Application protection<br>Note: This parameter is required when Enabled is true. Pass in at least one item, up to 9 items, and duplicates are not supported. Modules of the same order table cannot be passed in at the same time. COS audit does not support organization auto-sharing. Use the ModifyCosAuditMonitorAccount API to maintain sharing.</p>
 */
class ModifyOrganizationAutoShareConfigRequest extends AbstractModel
{
    /**
     * @var boolean <p>Auto-share switch. true indicates enabling or modifying the auto-share configuration, and false indicates disabling auto-share.<br>Note: When disabling, only Enabled=false can be passed in. Passing in other fields returns a parameter error. Disabling only stops subsequent auto-sharing and does not revoke existing shares.</p>
     */
    public $Enabled;

    /**
     * @var integer <p>AppID of the order account that serves as the sharing source.<br>Note: This parameter is required when Enabled is true. It must be the administrator or delegated administrator account of the current organization, and it must be able to manage all organization members (a delegated administrator that can manage only some members cannot be selected). You can obtain this value through the DescribeOrganizationAutoShareConfig API.</p>
     */
    public $OwnerAppID;

    /**
     * @var string <p>Account scope for auto-sharing. Valid values:<br>ALL: All organization accounts<br>ADMIN: Administrator and delegated administrators<br>Note: This parameter is required when Enabled is true.</p>
     */
    public $AccountScope;

    /**
     * @var array <p>List of billing modules for which auto-sharing is enabled.<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scanning<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scanning<br>RASP: Application protection<br>Note: This parameter is required when Enabled is true. Pass in at least one item, up to 9 items, and duplicates are not supported. Modules of the same order table cannot be passed in at the same time. COS audit does not support organization auto-sharing. Use the ModifyCosAuditMonitorAccount API to maintain sharing.</p>
     */
    public $ModuleList;

    /**
     * @param boolean $Enabled <p>Auto-share switch. true indicates enabling or modifying the auto-share configuration, and false indicates disabling auto-share.<br>Note: When disabling, only Enabled=false can be passed in. Passing in other fields returns a parameter error. Disabling only stops subsequent auto-sharing and does not revoke existing shares.</p>
     * @param integer $OwnerAppID <p>AppID of the order account that serves as the sharing source.<br>Note: This parameter is required when Enabled is true. It must be the administrator or delegated administrator account of the current organization, and it must be able to manage all organization members (a delegated administrator that can manage only some members cannot be selected). You can obtain this value through the DescribeOrganizationAutoShareConfig API.</p>
     * @param string $AccountScope <p>Account scope for auto-sharing. Valid values:<br>ALL: All organization accounts<br>ADMIN: Administrator and delegated administrators<br>Note: This parameter is required when Enabled is true.</p>
     * @param array $ModuleList <p>List of billing modules for which auto-sharing is enabled.<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scanning<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scanning<br>RASP: Application protection<br>Note: This parameter is required when Enabled is true. Pass in at least one item, up to 9 items, and duplicates are not supported. Modules of the same order table cannot be passed in at the same time. COS audit does not support organization auto-sharing. Use the ModifyCosAuditMonitorAccount API to maintain sharing.</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("OwnerAppID",$param) and $param["OwnerAppID"] !== null) {
            $this->OwnerAppID = $param["OwnerAppID"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = $param["ModuleList"];
        }
    }
}
