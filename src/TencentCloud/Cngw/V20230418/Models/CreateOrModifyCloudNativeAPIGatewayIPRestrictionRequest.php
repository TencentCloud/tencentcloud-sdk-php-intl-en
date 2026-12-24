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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateOrModifyCloudNativeAPIGatewayIPRestriction request structure.
 *
 * @method array getAddressList() Obtain cidr｜ip
 * @method void setAddressList(array $AddressList) Set cidr｜ip
 * @method boolean getEnabled() Obtain Whether to enable the plugin.
 * @method void setEnabled(boolean $Enabled) Set Whether to enable the plugin.
 * @method string getGatewayId() Obtain Gateway ID.
 * @method void setGatewayId(string $GatewayId) Set Gateway ID.
 * @method string getRestrictionType() Obtain Access control type. Valid values: whiteList and blackList.
 * @method void setRestrictionType(string $RestrictionType) Set Access control type. Valid values: whiteList and blackList.
 * @method string getSourceId() Obtain id of the route or service.
 * @method void setSourceId(string $SourceId) Set id of the route or service.
 * @method string getSourceType() Obtain Type of the resource bound to the access control plugin: route|service.
 * @method void setSourceType(string $SourceType) Set Type of the resource bound to the access control plugin: route|service.
 */
class CreateOrModifyCloudNativeAPIGatewayIPRestrictionRequest extends AbstractModel
{
    /**
     * @var array cidr｜ip
     */
    public $AddressList;

    /**
     * @var boolean Whether to enable the plugin.
     */
    public $Enabled;

    /**
     * @var string Gateway ID.
     */
    public $GatewayId;

    /**
     * @var string Access control type. Valid values: whiteList and blackList.
     */
    public $RestrictionType;

    /**
     * @var string id of the route or service.
     */
    public $SourceId;

    /**
     * @var string Type of the resource bound to the access control plugin: route|service.
     */
    public $SourceType;

    /**
     * @param array $AddressList cidr｜ip
     * @param boolean $Enabled Whether to enable the plugin.
     * @param string $GatewayId Gateway ID.
     * @param string $RestrictionType Access control type. Valid values: whiteList and blackList.
     * @param string $SourceId id of the route or service.
     * @param string $SourceType Type of the resource bound to the access control plugin: route|service.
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
        if (array_key_exists("AddressList",$param) and $param["AddressList"] !== null) {
            $this->AddressList = $param["AddressList"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("RestrictionType",$param) and $param["RestrictionType"] !== null) {
            $this->RestrictionType = $param["RestrictionType"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }
    }
}
