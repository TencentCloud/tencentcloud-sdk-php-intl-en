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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes the workspace information.
 *
 * @method string getSpaceId() Obtain <p>Workspace ID.</p>
 * @method void setSpaceId(string $SpaceId) Set <p>Workspace ID.</p>
 * @method string getSpaceClass() Obtain <p>Workspace category.</p>
 * @method void setSpaceClass(string $SpaceClass) Set <p>Workspace category.</p>
 * @method string getSpaceFamily() Obtain <p>Workspace type.</p>
 * @method void setSpaceFamily(string $SpaceFamily) Set <p>Workspace type.</p>
 * @method string getSpaceType() Obtain <p>Workspace specifications.</p>
 * @method void setSpaceType(string $SpaceType) Set <p>Workspace specifications.</p>
 * @method string getSpaceName() Obtain <p>Workspace name.</p>
 * @method void setSpaceName(string $SpaceName) Set <p>Workspace name.</p>
 * @method string getSpaceState() Obtain <p>Workspace status. Valid values: <br><li>PENDING: Creating<br></li><li>LAUNCH_FAILED: Failed to create<br></li><li>ONLINE: Running<br></li><li>ARREARS: Isolated<br></li><li>TERMINATING: Terminating<br></li></p>
 * @method void setSpaceState(string $SpaceState) Set <p>Workspace status. Valid values: <br><li>PENDING: Creating<br></li><li>LAUNCH_FAILED: Failed to create<br></li><li>ONLINE: Running<br></li><li>ARREARS: Isolated<br></li><li>TERMINATING: Terminating<br></li></p>
 * @method string getSpaceChargeType() Obtain <p>Workspace billing mode.</p>
 * @method void setSpaceChargeType(string $SpaceChargeType) Set <p>Workspace billing mode.</p>
 * @method string getResourceId() Obtain <p>ID of the resource corresponding to the workspace.</p>
 * @method void setResourceId(string $ResourceId) Set <p>ID of the resource corresponding to the workspace.</p>
 * @method string getRenewFlag() Obtain <p>Auto-renewal flag.</p>
 * @method void setRenewFlag(string $RenewFlag) Set <p>Auto-renewal flag.</p>
 * @method array getTags() Obtain <p>List of jobs associated with the workspace.</p>
 * @method void setTags(array $Tags) Set <p>List of jobs associated with the workspace.</p>
 * @method string getCreatedTime() Obtain <p>Creation time.</p>
 * @method void setCreatedTime(string $CreatedTime) Set <p>Creation time.</p>
 * @method string getExpiredTime() Obtain <p>Expiration time.</p>
 * @method void setExpiredTime(string $ExpiredTime) Set <p>Expiration time.</p>
 * @method Placement getPlacement() Obtain <p>Location of the workspace.</p>
 * @method void setPlacement(Placement $Placement) Set <p>Location of the workspace.</p>
 * @method string getLatestOperation() Obtain <p>Latest operation on the workspace.</p>
 * @method void setLatestOperation(string $LatestOperation) Set <p>Latest operation on the workspace.</p>
 * @method string getLatestOperationState() Obtain <p>Latest operation status of the workspace.</p>
 * @method void setLatestOperationState(string $LatestOperationState) Set <p>Latest operation status of the workspace.</p>
 * @method array getPrivateIpAddresses() Obtain <p>Private IP of the instance.</p>
 * @method void setPrivateIpAddresses(array $PrivateIpAddresses) Set <p>Private IP of the instance.</p>
 */
class SpaceInfo extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $SpaceId;

    /**
     * @var string <p>Workspace category.</p>
     */
    public $SpaceClass;

    /**
     * @var string <p>Workspace type.</p>
     */
    public $SpaceFamily;

    /**
     * @var string <p>Workspace specifications.</p>
     */
    public $SpaceType;

    /**
     * @var string <p>Workspace name.</p>
     */
    public $SpaceName;

    /**
     * @var string <p>Workspace status. Valid values: <br><li>PENDING: Creating<br></li><li>LAUNCH_FAILED: Failed to create<br></li><li>ONLINE: Running<br></li><li>ARREARS: Isolated<br></li><li>TERMINATING: Terminating<br></li></p>
     */
    public $SpaceState;

    /**
     * @var string <p>Workspace billing mode.</p>
     */
    public $SpaceChargeType;

    /**
     * @var string <p>ID of the resource corresponding to the workspace.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Auto-renewal flag.</p>
     */
    public $RenewFlag;

    /**
     * @var array <p>List of jobs associated with the workspace.</p>
     */
    public $Tags;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>Expiration time.</p>
     */
    public $ExpiredTime;

    /**
     * @var Placement <p>Location of the workspace.</p>
     */
    public $Placement;

    /**
     * @var string <p>Latest operation on the workspace.</p>
     */
    public $LatestOperation;

    /**
     * @var string <p>Latest operation status of the workspace.</p>
     */
    public $LatestOperationState;

    /**
     * @var array <p>Private IP of the instance.</p>
     */
    public $PrivateIpAddresses;

    /**
     * @param string $SpaceId <p>Workspace ID.</p>
     * @param string $SpaceClass <p>Workspace category.</p>
     * @param string $SpaceFamily <p>Workspace type.</p>
     * @param string $SpaceType <p>Workspace specifications.</p>
     * @param string $SpaceName <p>Workspace name.</p>
     * @param string $SpaceState <p>Workspace status. Valid values: <br><li>PENDING: Creating<br></li><li>LAUNCH_FAILED: Failed to create<br></li><li>ONLINE: Running<br></li><li>ARREARS: Isolated<br></li><li>TERMINATING: Terminating<br></li></p>
     * @param string $SpaceChargeType <p>Workspace billing mode.</p>
     * @param string $ResourceId <p>ID of the resource corresponding to the workspace.</p>
     * @param string $RenewFlag <p>Auto-renewal flag.</p>
     * @param array $Tags <p>List of jobs associated with the workspace.</p>
     * @param string $CreatedTime <p>Creation time.</p>
     * @param string $ExpiredTime <p>Expiration time.</p>
     * @param Placement $Placement <p>Location of the workspace.</p>
     * @param string $LatestOperation <p>Latest operation on the workspace.</p>
     * @param string $LatestOperationState <p>Latest operation status of the workspace.</p>
     * @param array $PrivateIpAddresses <p>Private IP of the instance.</p>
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
        if (array_key_exists("SpaceId",$param) and $param["SpaceId"] !== null) {
            $this->SpaceId = $param["SpaceId"];
        }

        if (array_key_exists("SpaceClass",$param) and $param["SpaceClass"] !== null) {
            $this->SpaceClass = $param["SpaceClass"];
        }

        if (array_key_exists("SpaceFamily",$param) and $param["SpaceFamily"] !== null) {
            $this->SpaceFamily = $param["SpaceFamily"];
        }

        if (array_key_exists("SpaceType",$param) and $param["SpaceType"] !== null) {
            $this->SpaceType = $param["SpaceType"];
        }

        if (array_key_exists("SpaceName",$param) and $param["SpaceName"] !== null) {
            $this->SpaceName = $param["SpaceName"];
        }

        if (array_key_exists("SpaceState",$param) and $param["SpaceState"] !== null) {
            $this->SpaceState = $param["SpaceState"];
        }

        if (array_key_exists("SpaceChargeType",$param) and $param["SpaceChargeType"] !== null) {
            $this->SpaceChargeType = $param["SpaceChargeType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }

        if (array_key_exists("Placement",$param) and $param["Placement"] !== null) {
            $this->Placement = new Placement();
            $this->Placement->deserialize($param["Placement"]);
        }

        if (array_key_exists("LatestOperation",$param) and $param["LatestOperation"] !== null) {
            $this->LatestOperation = $param["LatestOperation"];
        }

        if (array_key_exists("LatestOperationState",$param) and $param["LatestOperationState"] !== null) {
            $this->LatestOperationState = $param["LatestOperationState"];
        }

        if (array_key_exists("PrivateIpAddresses",$param) and $param["PrivateIpAddresses"] !== null) {
            $this->PrivateIpAddresses = $param["PrivateIpAddresses"];
        }
    }
}
