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
 * ModifyAgentSecurityConfig request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account</p>
 * @method integer getEnhanceLogMode() Obtain <p>Enhanced log mode: 0: disabled, 1: enabled. If omitted, no modification is made.</p>
 * @method void setEnhanceLogMode(integer $EnhanceLogMode) Set <p>Enhanced log mode: 0: disabled, 1: enabled. If omitted, no modification is made.</p>
 * @method integer getMalwarePocMode() Obtain <p>Adaptive threat detection: 0: Disabled, 1: Enabled. If omitted, no modification is made.</p>
 * @method void setMalwarePocMode(integer $MalwarePocMode) Set <p>Adaptive threat detection: 0: Disabled, 1: Enabled. If omitted, no modification is made.</p>
 * @method array getLogCollectSettings() Obtain <p>Log collection types: tcp_src_port, tcp_ingress, http_egress, http_ingress, app_access. If omitted, no modification is made. To select none, pass ["none"] or an explicit empty array. "none" cannot be mixed with other types.</p>
 * @method void setLogCollectSettings(array $LogCollectSettings) Set <p>Log collection types: tcp_src_port, tcp_ingress, http_egress, http_ingress, app_access. If omitted, no modification is made. To select none, pass ["none"] or an explicit empty array. "none" cannot be mixed with other types.</p>
 * @method string getAssetSelectionType() Obtain <p>Asset selection method: all, tag, or direct. If omitted, the scope is not modified. Required when updating the scope.</p>
 * @method void setAssetSelectionType(string $AssetSelectionType) Set <p>Asset selection method: all, tag, or direct. If omitted, the scope is not modified. Required when updating the scope.</p>
 * @method array getTagIds() Obtain <p>ID of the tag selected in tag mode</p>
 * @method void setTagIds(array $TagIds) Set <p>ID of the tag selected in tag mode</p>
 * @method array getInstanceIDs() Obtain <p>ID of the host instance directly selected in direct mode</p>
 * @method void setInstanceIDs(array $InstanceIDs) Set <p>ID of the host instance directly selected in direct mode</p>
 * @method array getExcludeInstanceIDs() Obtain <p>IDs of host instances excluded in all mode</p>
 * @method void setExcludeInstanceIDs(array $ExcludeInstanceIDs) Set <p>IDs of host instances excluded in all mode</p>
 */
class ModifyAgentSecurityConfigRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Enhanced log mode: 0: disabled, 1: enabled. If omitted, no modification is made.</p>
     */
    public $EnhanceLogMode;

    /**
     * @var integer <p>Adaptive threat detection: 0: Disabled, 1: Enabled. If omitted, no modification is made.</p>
     */
    public $MalwarePocMode;

    /**
     * @var array <p>Log collection types: tcp_src_port, tcp_ingress, http_egress, http_ingress, app_access. If omitted, no modification is made. To select none, pass ["none"] or an explicit empty array. "none" cannot be mixed with other types.</p>
     */
    public $LogCollectSettings;

    /**
     * @var string <p>Asset selection method: all, tag, or direct. If omitted, the scope is not modified. Required when updating the scope.</p>
     */
    public $AssetSelectionType;

    /**
     * @var array <p>ID of the tag selected in tag mode</p>
     */
    public $TagIds;

    /**
     * @var array <p>ID of the host instance directly selected in direct mode</p>
     */
    public $InstanceIDs;

    /**
     * @var array <p>IDs of host instances excluded in all mode</p>
     */
    public $ExcludeInstanceIDs;

    /**
     * @param array $MemberId <p>Member id of the organization account</p>
     * @param integer $EnhanceLogMode <p>Enhanced log mode: 0: disabled, 1: enabled. If omitted, no modification is made.</p>
     * @param integer $MalwarePocMode <p>Adaptive threat detection: 0: Disabled, 1: Enabled. If omitted, no modification is made.</p>
     * @param array $LogCollectSettings <p>Log collection types: tcp_src_port, tcp_ingress, http_egress, http_ingress, app_access. If omitted, no modification is made. To select none, pass ["none"] or an explicit empty array. "none" cannot be mixed with other types.</p>
     * @param string $AssetSelectionType <p>Asset selection method: all, tag, or direct. If omitted, the scope is not modified. Required when updating the scope.</p>
     * @param array $TagIds <p>ID of the tag selected in tag mode</p>
     * @param array $InstanceIDs <p>ID of the host instance directly selected in direct mode</p>
     * @param array $ExcludeInstanceIDs <p>IDs of host instances excluded in all mode</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("EnhanceLogMode",$param) and $param["EnhanceLogMode"] !== null) {
            $this->EnhanceLogMode = $param["EnhanceLogMode"];
        }

        if (array_key_exists("MalwarePocMode",$param) and $param["MalwarePocMode"] !== null) {
            $this->MalwarePocMode = $param["MalwarePocMode"];
        }

        if (array_key_exists("LogCollectSettings",$param) and $param["LogCollectSettings"] !== null) {
            $this->LogCollectSettings = $param["LogCollectSettings"];
        }

        if (array_key_exists("AssetSelectionType",$param) and $param["AssetSelectionType"] !== null) {
            $this->AssetSelectionType = $param["AssetSelectionType"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("InstanceIDs",$param) and $param["InstanceIDs"] !== null) {
            $this->InstanceIDs = $param["InstanceIDs"];
        }

        if (array_key_exists("ExcludeInstanceIDs",$param) and $param["ExcludeInstanceIDs"] !== null) {
            $this->ExcludeInstanceIDs = $param["ExcludeInstanceIDs"];
        }
    }
}
