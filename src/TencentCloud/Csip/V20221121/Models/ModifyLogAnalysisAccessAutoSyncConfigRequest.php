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
 * ModifyLogAnalysisAccessAutoSyncConfig request structure.
 *
 * @method boolean getEnabled() Obtain <p>Auto sync switch. true: Enables or updates the policy; false: Disables auto sync (when disabling, only Enabled is required)</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Auto sync switch. true: Enables or updates the policy; false: Disables auto sync (when disabling, only Enabled is required)</p>
 * @method integer getSourceAppId() Obtain <p>AppId of the source account used as the configuration template (required when Enabled=true; Either this or SourceMemberId, or both, must be passed in)</p>
 * @method void setSourceAppId(integer $SourceAppId) Set <p>AppId of the source account used as the configuration template (required when Enabled=true; Either this or SourceMemberId, or both, must be passed in)</p>
 * @method string getAccountScope() Obtain <p>Scope of target accounts for auto sync. ALL: All member accounts in the organization (including accounts newly managed later); SPECIFIED: Specified TargetAppIds + accounts newly managed later</p>
 * @method void setAccountScope(string $AccountScope) Set <p>Scope of target accounts for auto sync. ALL: All member accounts in the organization (including accounts newly managed later); SPECIFIED: Specified TargetAppIds + accounts newly managed later</p>
 * @method integer getSyncMode() Obtain <p>Sync mode. 1: Sync only accounts that are not configured; 2: Overwrite all (default: 2)</p>
 * @method void setSyncMode(integer $SyncMode) Set <p>Sync mode. 1: Sync only accounts that are not configured; 2: Overwrite all (default: 2)</p>
 * @method boolean getSyncStorageLanguage() Obtain <p>Whether to sync the storage language configuration as well. Default: false</p>
 * @method void setSyncStorageLanguage(boolean $SyncStorageLanguage) Set <p>Whether to sync the storage language configuration as well. Default: false</p>
 * @method array getTargetAppIds() Obtain <p>List of AppIds of existing target members explicitly specified (optional)</p>
 * @method void setTargetAppIds(array $TargetAppIds) Set <p>List of AppIds of existing target members explicitly specified (optional)</p>
 */
class ModifyLogAnalysisAccessAutoSyncConfigRequest extends AbstractModel
{
    /**
     * @var boolean <p>Auto sync switch. true: Enables or updates the policy; false: Disables auto sync (when disabling, only Enabled is required)</p>
     */
    public $Enabled;

    /**
     * @var integer <p>AppId of the source account used as the configuration template (required when Enabled=true; Either this or SourceMemberId, or both, must be passed in)</p>
     */
    public $SourceAppId;

    /**
     * @var string <p>Scope of target accounts for auto sync. ALL: All member accounts in the organization (including accounts newly managed later); SPECIFIED: Specified TargetAppIds + accounts newly managed later</p>
     */
    public $AccountScope;

    /**
     * @var integer <p>Sync mode. 1: Sync only accounts that are not configured; 2: Overwrite all (default: 2)</p>
     */
    public $SyncMode;

    /**
     * @var boolean <p>Whether to sync the storage language configuration as well. Default: false</p>
     */
    public $SyncStorageLanguage;

    /**
     * @var array <p>List of AppIds of existing target members explicitly specified (optional)</p>
     */
    public $TargetAppIds;

    /**
     * @param boolean $Enabled <p>Auto sync switch. true: Enables or updates the policy; false: Disables auto sync (when disabling, only Enabled is required)</p>
     * @param integer $SourceAppId <p>AppId of the source account used as the configuration template (required when Enabled=true; Either this or SourceMemberId, or both, must be passed in)</p>
     * @param string $AccountScope <p>Scope of target accounts for auto sync. ALL: All member accounts in the organization (including accounts newly managed later); SPECIFIED: Specified TargetAppIds + accounts newly managed later</p>
     * @param integer $SyncMode <p>Sync mode. 1: Sync only accounts that are not configured; 2: Overwrite all (default: 2)</p>
     * @param boolean $SyncStorageLanguage <p>Whether to sync the storage language configuration as well. Default: false</p>
     * @param array $TargetAppIds <p>List of AppIds of existing target members explicitly specified (optional)</p>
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

        if (array_key_exists("SourceAppId",$param) and $param["SourceAppId"] !== null) {
            $this->SourceAppId = $param["SourceAppId"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("SyncStorageLanguage",$param) and $param["SyncStorageLanguage"] !== null) {
            $this->SyncStorageLanguage = $param["SyncStorageLanguage"];
        }

        if (array_key_exists("TargetAppIds",$param) and $param["TargetAppIds"] !== null) {
            $this->TargetAppIds = $param["TargetAppIds"];
        }
    }
}
