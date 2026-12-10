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
 * Response to the request for analysis space details (basic information only, excluding the resource list). To get the resource list, call ListAnalysisSpaceResources.
 *
 * @method string getAnalysisSpaceId() Obtain <p>Unique identifier of the analysis space. It is returned after the analysis space is created by calling CreateAnalysisSpace. It can also be obtained from the list items returned by ListAnalysisSpaces or from the return value of GetAnalysisSpace.</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Unique identifier of the analysis space. It is returned after the analysis space is created by calling CreateAnalysisSpace. It can also be obtained from the list items returned by ListAnalysisSpaces or from the return value of GetAnalysisSpace.</p>
 * @method string getName() Obtain <p>Analysis space name.</p>
 * @method void setName(string $Name) Set <p>Analysis space name.</p>
 * @method string getDescription() Obtain <p>Description of the analysis space (may be an empty string).</p>
 * @method void setDescription(string $Description) Set <p>Description of the analysis space (may be an empty string).</p>
 * @method string getCreateUserUin() Obtain <p>UIN of the creator.</p>
 * @method void setCreateUserUin(string $CreateUserUin) Set <p>UIN of the creator.</p>
 * @method string getCreateTime() Obtain <p>Creation time, a millisecond Unix timestamp (for example, 1784616382163).</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time, a millisecond Unix timestamp (for example, 1784616382163).</p>
 * @method string getUpdateUserUin() Obtain <p>UIN of the user who last modified the analysis space.</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) Set <p>UIN of the user who last modified the analysis space.</p>
 * @method string getModifyTime() Obtain <p>Last modification time, a millisecond Unix timestamp (for example, 1784616382163).</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Last modification time, a millisecond Unix timestamp (for example, 1784616382163).</p>
 * @method array getExampleQuestions() Obtain <p>List of sample questions (an empty array [] if there are no sample questions).</p>
 * @method void setExampleQuestions(array $ExampleQuestions) Set <p>List of sample questions (an empty array [] if there are no sample questions).</p>
 * @method AnalysisSpacePermissionInfo getPermissionInfo() Obtain <p>Permission information of the current user on the analysis space (for UI display only, not for authentication). If the permission service is abnormal, this value is null, and the frontend should fall back to the minimum permission.</p>
 * @method void setPermissionInfo(AnalysisSpacePermissionInfo $PermissionInfo) Set <p>Permission information of the current user on the analysis space (for UI display only, not for authentication). If the permission service is abnormal, this value is null, and the frontend should fall back to the minimum permission.</p>
 * @method string getKbId() Obtain <p>ID of the bound private knowledge base (this field is always non-empty as long as the analysis space exists).</p>
 * @method void setKbId(string $KbId) Set <p>ID of the bound private knowledge base (this field is always non-empty as long as the analysis space exists).</p>
 * @method integer getSpaceType() Obtain <p>Analysis space type. Valid values: 1=standard space (default); 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions).</p>
 * @method void setSpaceType(integer $SpaceType) Set <p>Analysis space type. Valid values: 1=standard space (default); 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions).</p>
 * @method string getComputeResourceId() Obtain <p>Computing resource ID.</p>
 * @method void setComputeResourceId(string $ComputeResourceId) Set <p>Computing resource ID.</p>
 * @method string getClusterType() Obtain <p>Type of the computing resource id (SPARK/DORIS).</p>
 * @method void setClusterType(string $ClusterType) Set <p>Type of the computing resource id (SPARK/DORIS).</p>
 * @method string getHomepageImage() Obtain <p>URL of the homepage image on the embedded page (for the Wallace embedded UI optimization). An empty string indicates that it is not set. This value is read directly from the database and displayed in the brand image area in the middle of the embedded page homepage.</p>
 * @method void setHomepageImage(string $HomepageImage) Set <p>URL of the homepage image on the embedded page (for the Wallace embedded UI optimization). An empty string indicates that it is not set. This value is read directly from the database and displayed in the brand image area in the middle of the embedded page homepage.</p>
 * @method string getWelcomeMessage() Obtain <p>Welcome message on the embedded page homepage (for the Wallace embedded UI optimization). An empty string indicates that it is not set (not displayed on the homepage). This value is read directly from the database and displayed below the title at the top of the embedded page homepage. A maximum of 30 characters is recommended.</p>
 * @method void setWelcomeMessage(string $WelcomeMessage) Set <p>Welcome message on the embedded page homepage (for the Wallace embedded UI optimization). An empty string indicates that it is not set (not displayed on the homepage). This value is read directly from the database and displayed below the title at the top of the embedded page homepage. A maximum of 30 characters is recommended.</p>
 * @method integer getShowSql() Obtain <p>Whether to display sql (1-display, 0-do not display). Default value: 1.</p>
 * @method void setShowSql(integer $ShowSql) Set <p>Whether to display sql (1-display, 0-do not display). Default value: 1.</p>
 * @method string getOwnerName() Obtain <p>Owner name.</p>
 * @method void setOwnerName(string $OwnerName) Set <p>Owner name.</p>
 * @method string getAvatar() Obtain <p>User avatar.</p>
 * @method void setAvatar(string $Avatar) Set <p>User avatar.</p>
 */
class GetAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the analysis space. It is returned after the analysis space is created by calling CreateAnalysisSpace. It can also be obtained from the list items returned by ListAnalysisSpaces or from the return value of GetAnalysisSpace.</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Analysis space name.</p>
     */
    public $Name;

    /**
     * @var string <p>Description of the analysis space (may be an empty string).</p>
     */
    public $Description;

    /**
     * @var string <p>UIN of the creator.</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>Creation time, a millisecond Unix timestamp (for example, 1784616382163).</p>
     */
    public $CreateTime;

    /**
     * @var string <p>UIN of the user who last modified the analysis space.</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>Last modification time, a millisecond Unix timestamp (for example, 1784616382163).</p>
     */
    public $ModifyTime;

    /**
     * @var array <p>List of sample questions (an empty array [] if there are no sample questions).</p>
     */
    public $ExampleQuestions;

    /**
     * @var AnalysisSpacePermissionInfo <p>Permission information of the current user on the analysis space (for UI display only, not for authentication). If the permission service is abnormal, this value is null, and the frontend should fall back to the minimum permission.</p>
     */
    public $PermissionInfo;

    /**
     * @var string <p>ID of the bound private knowledge base (this field is always non-empty as long as the analysis space exists).</p>
     */
    public $KbId;

    /**
     * @var integer <p>Analysis space type. Valid values: 1=standard space (default); 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions).</p>
     */
    public $SpaceType;

    /**
     * @var string <p>Computing resource ID.</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>Type of the computing resource id (SPARK/DORIS).</p>
     */
    public $ClusterType;

    /**
     * @var string <p>URL of the homepage image on the embedded page (for the Wallace embedded UI optimization). An empty string indicates that it is not set. This value is read directly from the database and displayed in the brand image area in the middle of the embedded page homepage.</p>
     */
    public $HomepageImage;

    /**
     * @var string <p>Welcome message on the embedded page homepage (for the Wallace embedded UI optimization). An empty string indicates that it is not set (not displayed on the homepage). This value is read directly from the database and displayed below the title at the top of the embedded page homepage. A maximum of 30 characters is recommended.</p>
     */
    public $WelcomeMessage;

    /**
     * @var integer <p>Whether to display sql (1-display, 0-do not display). Default value: 1.</p>
     */
    public $ShowSql;

    /**
     * @var string <p>Owner name.</p>
     */
    public $OwnerName;

    /**
     * @var string <p>User avatar.</p>
     */
    public $Avatar;

    /**
     * @param string $AnalysisSpaceId <p>Unique identifier of the analysis space. It is returned after the analysis space is created by calling CreateAnalysisSpace. It can also be obtained from the list items returned by ListAnalysisSpaces or from the return value of GetAnalysisSpace.</p>
     * @param string $Name <p>Analysis space name.</p>
     * @param string $Description <p>Description of the analysis space (may be an empty string).</p>
     * @param string $CreateUserUin <p>UIN of the creator.</p>
     * @param string $CreateTime <p>Creation time, a millisecond Unix timestamp (for example, 1784616382163).</p>
     * @param string $UpdateUserUin <p>UIN of the user who last modified the analysis space.</p>
     * @param string $ModifyTime <p>Last modification time, a millisecond Unix timestamp (for example, 1784616382163).</p>
     * @param array $ExampleQuestions <p>List of sample questions (an empty array [] if there are no sample questions).</p>
     * @param AnalysisSpacePermissionInfo $PermissionInfo <p>Permission information of the current user on the analysis space (for UI display only, not for authentication). If the permission service is abnormal, this value is null, and the frontend should fall back to the minimum permission.</p>
     * @param string $KbId <p>ID of the bound private knowledge base (this field is always non-empty as long as the analysis space exists).</p>
     * @param integer $SpaceType <p>Analysis space type. Valid values: 1=standard space (default); 2=temporary analysis space (for temporary scenarios such as one-time DataBuddy sessions).</p>
     * @param string $ComputeResourceId <p>Computing resource ID.</p>
     * @param string $ClusterType <p>Type of the computing resource id (SPARK/DORIS).</p>
     * @param string $HomepageImage <p>URL of the homepage image on the embedded page (for the Wallace embedded UI optimization). An empty string indicates that it is not set. This value is read directly from the database and displayed in the brand image area in the middle of the embedded page homepage.</p>
     * @param string $WelcomeMessage <p>Welcome message on the embedded page homepage (for the Wallace embedded UI optimization). An empty string indicates that it is not set (not displayed on the homepage). This value is read directly from the database and displayed below the title at the top of the embedded page homepage. A maximum of 30 characters is recommended.</p>
     * @param integer $ShowSql <p>Whether to display sql (1-display, 0-do not display). Default value: 1.</p>
     * @param string $OwnerName <p>Owner name.</p>
     * @param string $Avatar <p>User avatar.</p>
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

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
        }

        if (array_key_exists("PermissionInfo",$param) and $param["PermissionInfo"] !== null) {
            $this->PermissionInfo = new AnalysisSpacePermissionInfo();
            $this->PermissionInfo->deserialize($param["PermissionInfo"]);
        }

        if (array_key_exists("KbId",$param) and $param["KbId"] !== null) {
            $this->KbId = $param["KbId"];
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

        if (array_key_exists("HomepageImage",$param) and $param["HomepageImage"] !== null) {
            $this->HomepageImage = $param["HomepageImage"];
        }

        if (array_key_exists("WelcomeMessage",$param) and $param["WelcomeMessage"] !== null) {
            $this->WelcomeMessage = $param["WelcomeMessage"];
        }

        if (array_key_exists("ShowSql",$param) and $param["ShowSql"] !== null) {
            $this->ShowSql = $param["ShowSql"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }
    }
}
