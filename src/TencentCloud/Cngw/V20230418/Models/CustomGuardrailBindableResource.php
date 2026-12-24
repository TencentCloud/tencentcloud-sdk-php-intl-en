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
 * Business resources that can be bound to custom guardrails.
 *
 * @method string getResourceType() Obtain <p>Business resource type.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Business resource type.</p>
 * @method string getResourceId() Obtain <p>Business resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Business resource ID.</p>
 * @method string getResourceName() Obtain <p>Business resource name.</p>
 * @method void setResourceName(string $ResourceName) Set <p>Business resource name.</p>
 * @method string getPath() Obtain <p>Business resource access path.</p>
 * @method void setPath(string $Path) Set <p>Business resource access path.</p>
 * @method string getProtocol() Obtain <p>Data plane parsing protocol.</p>
 * @method void setProtocol(string $Protocol) Set <p>Data plane parsing protocol.</p>
 * @method array getRouteIds() Obtain <p>All Kong Route IDs corresponding to the business resource. This field is only used for association/troubleshooting. When creating Scope.Resources, still enter the business ResourceId.</p>
 * @method void setRouteIds(array $RouteIds) Set <p>All Kong Route IDs corresponding to the business resource. This field is only used for association/troubleshooting. When creating Scope.Resources, still enter the business ResourceId.</p>
 * @method boolean getOccupied() Obtain <p>Indicates whether any corresponding Route is occupied by other custom guardrail policies. When querying, pass PolicyId to exclude self-occupancy.</p>
 * @method void setOccupied(boolean $Occupied) Set <p>Indicates whether any corresponding Route is occupied by other custom guardrail policies. When querying, pass PolicyId to exclude self-occupancy.</p>
 * @method string getOccupiedBy() Obtain <p>Readable names and IDs of the occupying policies, in the format of policy name (policy ID), separated by commas. If the name is unavailable, the ID is used instead. Do not parse the policy primary key from this display field.</p>
 * @method void setOccupiedBy(string $OccupiedBy) Set <p>Readable names and IDs of the occupying policies, in the format of policy name (policy ID), separated by commas. If the name is unavailable, the ID is used instead. Do not parse the policy primary key from this display field.</p>
 * @method boolean getSupported() Obtain <p>Indicates whether the resource can currently be resolved as a supported binding target. This field is independent of Occupied. When selecting, ensure both Supported=true and Occupied=false.</p>
 * @method void setSupported(boolean $Supported) Set <p>Indicates whether the resource can currently be resolved as a supported binding target. This field is independent of Occupied. When selecting, ensure both Supported=true and Occupied=false.</p>
 * @method string getUnsupportedReason() Obtain <p>Reason why binding is not supported.</p>
 * @method void setUnsupportedReason(string $UnsupportedReason) Set <p>Reason why binding is not supported.</p>
 */
class CustomGuardrailBindableResource extends AbstractModel
{
    /**
     * @var string <p>Business resource type.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Business resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Business resource name.</p>
     */
    public $ResourceName;

    /**
     * @var string <p>Business resource access path.</p>
     */
    public $Path;

    /**
     * @var string <p>Data plane parsing protocol.</p>
     */
    public $Protocol;

    /**
     * @var array <p>All Kong Route IDs corresponding to the business resource. This field is only used for association/troubleshooting. When creating Scope.Resources, still enter the business ResourceId.</p>
     */
    public $RouteIds;

    /**
     * @var boolean <p>Indicates whether any corresponding Route is occupied by other custom guardrail policies. When querying, pass PolicyId to exclude self-occupancy.</p>
     */
    public $Occupied;

    /**
     * @var string <p>Readable names and IDs of the occupying policies, in the format of policy name (policy ID), separated by commas. If the name is unavailable, the ID is used instead. Do not parse the policy primary key from this display field.</p>
     */
    public $OccupiedBy;

    /**
     * @var boolean <p>Indicates whether the resource can currently be resolved as a supported binding target. This field is independent of Occupied. When selecting, ensure both Supported=true and Occupied=false.</p>
     */
    public $Supported;

    /**
     * @var string <p>Reason why binding is not supported.</p>
     */
    public $UnsupportedReason;

    /**
     * @param string $ResourceType <p>Business resource type.</p>
     * @param string $ResourceId <p>Business resource ID.</p>
     * @param string $ResourceName <p>Business resource name.</p>
     * @param string $Path <p>Business resource access path.</p>
     * @param string $Protocol <p>Data plane parsing protocol.</p>
     * @param array $RouteIds <p>All Kong Route IDs corresponding to the business resource. This field is only used for association/troubleshooting. When creating Scope.Resources, still enter the business ResourceId.</p>
     * @param boolean $Occupied <p>Indicates whether any corresponding Route is occupied by other custom guardrail policies. When querying, pass PolicyId to exclude self-occupancy.</p>
     * @param string $OccupiedBy <p>Readable names and IDs of the occupying policies, in the format of policy name (policy ID), separated by commas. If the name is unavailable, the ID is used instead. Do not parse the policy primary key from this display field.</p>
     * @param boolean $Supported <p>Indicates whether the resource can currently be resolved as a supported binding target. This field is independent of Occupied. When selecting, ensure both Supported=true and Occupied=false.</p>
     * @param string $UnsupportedReason <p>Reason why binding is not supported.</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("RouteIds",$param) and $param["RouteIds"] !== null) {
            $this->RouteIds = $param["RouteIds"];
        }

        if (array_key_exists("Occupied",$param) and $param["Occupied"] !== null) {
            $this->Occupied = $param["Occupied"];
        }

        if (array_key_exists("OccupiedBy",$param) and $param["OccupiedBy"] !== null) {
            $this->OccupiedBy = $param["OccupiedBy"];
        }

        if (array_key_exists("Supported",$param) and $param["Supported"] !== null) {
            $this->Supported = $param["Supported"];
        }

        if (array_key_exists("UnsupportedReason",$param) and $param["UnsupportedReason"] !== null) {
            $this->UnsupportedReason = $param["UnsupportedReason"];
        }
    }
}
