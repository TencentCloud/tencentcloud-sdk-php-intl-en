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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Analysis space list item (simplified view; call GetAnalysisSpace for details)
 *
 * @method string getAnalysisSpaceId() Obtain <p>Unique identifier of the analysis space. Returned after successful creation by CreateAnalysisSpace. It can also be obtained from the list items of ListAnalysisSpaces or the return value of GetAnalysisSpace.</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Unique identifier of the analysis space. Returned after successful creation by CreateAnalysisSpace. It can also be obtained from the list items of ListAnalysisSpaces or the return value of GetAnalysisSpace.</p>
 * @method string getName() Obtain <p>Analysis space name</p>
 * @method void setName(string $Name) Set <p>Analysis space name</p>
 * @method string getDescription() Obtain <p>Analysis space description</p>
 * @method void setDescription(string $Description) Set <p>Analysis space description</p>
 * @method string getCreateUserUin() Obtain <p>Creator UIN</p>
 * @method void setCreateUserUin(string $CreateUserUin) Set <p>Creator UIN</p>
 * @method string getCreateTime() Obtain <p>Creation time, Unix timestamp in milliseconds</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time, Unix timestamp in milliseconds</p>
 * @method integer getSpaceType() Obtain <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions)</p>
 * @method void setSpaceType(integer $SpaceType) Set <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions)</p>
 * @method string getComputeResourceId() Obtain <p>id of the compute resource bound to the analysis space</p>
 * @method void setComputeResourceId(string $ComputeResourceId) Set <p>id of the compute resource bound to the analysis space</p>
 * @method string getClusterType() Obtain <p>Type label of the compute resource bound to the analysis space</p>
 * @method void setClusterType(string $ClusterType) Set <p>Type label of the compute resource bound to the analysis space</p>
 * @method string getOwnerName() Obtain <p>Owner name</p>
 * @method void setOwnerName(string $OwnerName) Set <p>Owner name</p>
 * @method string getAvatar() Obtain <p>User avatar</p>
 * @method void setAvatar(string $Avatar) Set <p>User avatar</p>
 * @method string getUpdateUserUin() Obtain <p>uin of the latest updater</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) Set <p>uin of the latest updater</p>
 * @method string getModifyTime() Obtain <p>Latest update time</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Latest update time</p>
 * @method AnalysisAgentHealth getHealth() Obtain Health summary (2026-11), used for the health status label on the list page.
 * @method void setHealth(AnalysisAgentHealth $Health) Set Health summary (2026-11), used for the health status label on the list page.
 * @method string getPrepareStatus() Obtain <p>Data asset preparation status: READY / PREPARING / FAILED. When the status is PREPARING, the frontend should disable entry points such as conversation.</p>
 * @method void setPrepareStatus(string $PrepareStatus) Set <p>Data asset preparation status: READY / PREPARING / FAILED. When the status is PREPARING, the frontend should disable entry points such as conversation.</p>
 * @method string getPrepareError() Obtain <p>Reason for the last preparation failure. This field has a value only when the status is FAILED.</p>
 * @method void setPrepareError(string $PrepareError) Set <p>Reason for the last preparation failure. This field has a value only when the status is FAILED.</p>
 */
class AnalysisSpaceListItem extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the analysis space. Returned after successful creation by CreateAnalysisSpace. It can also be obtained from the list items of ListAnalysisSpaces or the return value of GetAnalysisSpace.</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Analysis space name</p>
     */
    public $Name;

    /**
     * @var string <p>Analysis space description</p>
     */
    public $Description;

    /**
     * @var string <p>Creator UIN</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>Creation time, Unix timestamp in milliseconds</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions)</p>
     */
    public $SpaceType;

    /**
     * @var string <p>id of the compute resource bound to the analysis space</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>Type label of the compute resource bound to the analysis space</p>
     */
    public $ClusterType;

    /**
     * @var string <p>Owner name</p>
     */
    public $OwnerName;

    /**
     * @var string <p>User avatar</p>
     */
    public $Avatar;

    /**
     * @var string <p>uin of the latest updater</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>Latest update time</p>
     */
    public $ModifyTime;

    /**
     * @var AnalysisAgentHealth Health summary (2026-11), used for the health status label on the list page.
     */
    public $Health;

    /**
     * @var string <p>Data asset preparation status: READY / PREPARING / FAILED. When the status is PREPARING, the frontend should disable entry points such as conversation.</p>
     */
    public $PrepareStatus;

    /**
     * @var string <p>Reason for the last preparation failure. This field has a value only when the status is FAILED.</p>
     */
    public $PrepareError;

    /**
     * @param string $AnalysisSpaceId <p>Unique identifier of the analysis space. Returned after successful creation by CreateAnalysisSpace. It can also be obtained from the list items of ListAnalysisSpaces or the return value of GetAnalysisSpace.</p>
     * @param string $Name <p>Analysis space name</p>
     * @param string $Description <p>Analysis space description</p>
     * @param string $CreateUserUin <p>Creator UIN</p>
     * @param string $CreateTime <p>Creation time, Unix timestamp in milliseconds</p>
     * @param integer $SpaceType <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions)</p>
     * @param string $ComputeResourceId <p>id of the compute resource bound to the analysis space</p>
     * @param string $ClusterType <p>Type label of the compute resource bound to the analysis space</p>
     * @param string $OwnerName <p>Owner name</p>
     * @param string $Avatar <p>User avatar</p>
     * @param string $UpdateUserUin <p>uin of the latest updater</p>
     * @param string $ModifyTime <p>Latest update time</p>
     * @param AnalysisAgentHealth $Health Health summary (2026-11), used for the health status label on the list page.
     * @param string $PrepareStatus <p>Data asset preparation status: READY / PREPARING / FAILED. When the status is PREPARING, the frontend should disable entry points such as conversation.</p>
     * @param string $PrepareError <p>Reason for the last preparation failure. This field has a value only when the status is FAILED.</p>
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
        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("SpaceType",$param) and $param["SpaceType"] !== null) {
            $this->SpaceType = $param["SpaceType"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("Health",$param) and $param["Health"] !== null) {
            $this->Health = new AnalysisAgentHealth();
            $this->Health->deserialize($param["Health"]);
        }

        if (array_key_exists("PrepareStatus",$param) and $param["PrepareStatus"] !== null) {
            $this->PrepareStatus = $param["PrepareStatus"];
        }

        if (array_key_exists("PrepareError",$param) and $param["PrepareError"] !== null) {
            $this->PrepareError = $param["PrepareError"];
        }
    }
}
