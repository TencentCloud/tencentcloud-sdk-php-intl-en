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
 * CreateAnalysisSpace request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
 * @method string getName() Obtain <p>Analysis space name (required; unique within the same workspace of the same enterprise; no more than 256 characters in length)</p>
 * @method void setName(string $Name) Set <p>Analysis space name (required; unique within the same workspace of the same enterprise; no more than 256 characters in length)</p>
 * @method string getDescription() Obtain <p>Analysis space description (optional)</p>
 * @method void setDescription(string $Description) Set <p>Analysis space description (optional)</p>
 * @method array getResources() Obtain <p>List of resources to bind at creation, optional and no more than 30 entries. Supported types: TABLE=data table, SEMANTIC_MODEL=metric model, ENTITY=ontology entity, LOGICAL_VIEW=logical view; Pass ResourceType and ResourceId for each entry.</p>
 * @method void setResources(array $Resources) Set <p>List of resources to bind at creation, optional and no more than 30 entries. Supported types: TABLE=data table, SEMANTIC_MODEL=metric model, ENTITY=ontology entity, LOGICAL_VIEW=logical view; Pass ResourceType and ResourceId for each entry.</p>
 * @method array getExampleQuestions() Obtain <p>List of sample questions (optional; up to 20 entries, each no more than 500 characters in length)</p>
 * @method void setExampleQuestions(array $ExampleQuestions) Set <p>List of sample questions (optional; up to 20 entries, each no more than 500 characters in length)</p>
 * @method integer getSpaceType() Obtain <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (temporary scenarios such as one-time DataBuddy sessions)</p>
 * @method void setSpaceType(integer $SpaceType) Set <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (temporary scenarios such as one-time DataBuddy sessions)</p>
 * @method string getComputeResourceId() Obtain <p>TC resource selection compute resource id (if empty, the backend fills in the default value)</p>
 * @method void setComputeResourceId(string $ComputeResourceId) Set <p>TC resource selection compute resource id (if empty, the backend fills in the default value)</p>
 * @method string getClusterType() Obtain <p>Compute resource type tag</p>
 * @method void setClusterType(string $ClusterType) Set <p>Compute resource type tag</p>
 * @method string getHomepageImage() Obtain <p>URL of the homepage image on the embedded page (optional; Wallace embedded UI optimization requirement). Display location: Brand image area in the middle of the embedded page homepage. The frontend uploads the image, obtains the URL, and then passes it to the backend. The backend only persists it and does not validate the image content. Empty string = no homepage image set.</p>
 * @method void setHomepageImage(string $HomepageImage) Set <p>URL of the homepage image on the embedded page (optional; Wallace embedded UI optimization requirement). Display location: Brand image area in the middle of the embedded page homepage. The frontend uploads the image, obtains the URL, and then passes it to the backend. The backend only persists it and does not validate the image content. Empty string = no homepage image set.</p>
 * @method string getWelcomeMessage() Obtain <p>Welcome message on the embedded page homepage (optional; Wallace embedded UI optimization requirement). Display location: Below the title at the top of the embedded page homepage. Recommended length: no more than 30 characters. Empty string = no welcome message displayed on the homepage.</p>
 * @method void setWelcomeMessage(string $WelcomeMessage) Set <p>Welcome message on the embedded page homepage (optional; Wallace embedded UI optimization requirement). Display location: Below the title at the top of the embedded page homepage. Recommended length: no more than 30 characters. Empty string = no welcome message displayed on the homepage.</p>
 * @method string getAvatar() Obtain <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
 * @method void setAvatar(string $Avatar) Set <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
 * @method boolean getAsyncPrepare() Obtain <p>Whether to prepare data assets in the background (optional, default: false): When true, the request only performs parameter validation, and the agent is set to PREPARING and returned immediately. Resource validation, writing, and knowledge base synchronization are completed in the background. The frontend polls PrepareStatus of GetAnalysisSpace. If not passed, synchronous behavior is maintained.</p>
 * @method void setAsyncPrepare(boolean $AsyncPrepare) Set <p>Whether to prepare data assets in the background (optional, default: false): When true, the request only performs parameter validation, and the agent is set to PREPARING and returned immediately. Resource validation, writing, and knowledge base synchronization are completed in the background. The frontend polls PrepareStatus of GetAnalysisSpace. If not passed, synchronous behavior is maintained.</p>
 * @method string getReportStyle() Obtain <p>Analysis report preference: TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing. If not passed, the default rule of the current tenant is used.</p>
 * @method void setReportStyle(string $ReportStyle) Set <p>Analysis report preference: TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing. If not passed, the default rule of the current tenant is used.</p>
 */
class CreateAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Analysis space name (required; unique within the same workspace of the same enterprise; no more than 256 characters in length)</p>
     */
    public $Name;

    /**
     * @var string <p>Analysis space description (optional)</p>
     */
    public $Description;

    /**
     * @var array <p>List of resources to bind at creation, optional and no more than 30 entries. Supported types: TABLE=data table, SEMANTIC_MODEL=metric model, ENTITY=ontology entity, LOGICAL_VIEW=logical view; Pass ResourceType and ResourceId for each entry.</p>
     */
    public $Resources;

    /**
     * @var array <p>List of sample questions (optional; up to 20 entries, each no more than 500 characters in length)</p>
     */
    public $ExampleQuestions;

    /**
     * @var integer <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (temporary scenarios such as one-time DataBuddy sessions)</p>
     */
    public $SpaceType;

    /**
     * @var string <p>TC resource selection compute resource id (if empty, the backend fills in the default value)</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>Compute resource type tag</p>
     */
    public $ClusterType;

    /**
     * @var string <p>URL of the homepage image on the embedded page (optional; Wallace embedded UI optimization requirement). Display location: Brand image area in the middle of the embedded page homepage. The frontend uploads the image, obtains the URL, and then passes it to the backend. The backend only persists it and does not validate the image content. Empty string = no homepage image set.</p>
     */
    public $HomepageImage;

    /**
     * @var string <p>Welcome message on the embedded page homepage (optional; Wallace embedded UI optimization requirement). Display location: Below the title at the top of the embedded page homepage. Recommended length: no more than 30 characters. Empty string = no welcome message displayed on the homepage.</p>
     */
    public $WelcomeMessage;

    /**
     * @var string <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
     */
    public $Avatar;

    /**
     * @var boolean <p>Whether to prepare data assets in the background (optional, default: false): When true, the request only performs parameter validation, and the agent is set to PREPARING and returned immediately. Resource validation, writing, and knowledge base synchronization are completed in the background. The frontend polls PrepareStatus of GetAnalysisSpace. If not passed, synchronous behavior is maintained.</p>
     */
    public $AsyncPrepare;

    /**
     * @var string <p>Analysis report preference: TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing. If not passed, the default rule of the current tenant is used.</p>
     */
    public $ReportStyle;

    /**
     * @param string $WorkspaceId <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
     * @param string $Name <p>Analysis space name (required; unique within the same workspace of the same enterprise; no more than 256 characters in length)</p>
     * @param string $Description <p>Analysis space description (optional)</p>
     * @param array $Resources <p>List of resources to bind at creation, optional and no more than 30 entries. Supported types: TABLE=data table, SEMANTIC_MODEL=metric model, ENTITY=ontology entity, LOGICAL_VIEW=logical view; Pass ResourceType and ResourceId for each entry.</p>
     * @param array $ExampleQuestions <p>List of sample questions (optional; up to 20 entries, each no more than 500 characters in length)</p>
     * @param integer $SpaceType <p>Analysis space type. Valid values: 1=normal space (default), 2=temporary analysis space (temporary scenarios such as one-time DataBuddy sessions)</p>
     * @param string $ComputeResourceId <p>TC resource selection compute resource id (if empty, the backend fills in the default value)</p>
     * @param string $ClusterType <p>Compute resource type tag</p>
     * @param string $HomepageImage <p>URL of the homepage image on the embedded page (optional; Wallace embedded UI optimization requirement). Display location: Brand image area in the middle of the embedded page homepage. The frontend uploads the image, obtains the URL, and then passes it to the backend. The backend only persists it and does not validate the image content. Empty string = no homepage image set.</p>
     * @param string $WelcomeMessage <p>Welcome message on the embedded page homepage (optional; Wallace embedded UI optimization requirement). Display location: Below the title at the top of the embedded page homepage. Recommended length: no more than 30 characters. Empty string = no welcome message displayed on the homepage.</p>
     * @param string $Avatar <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
     * @param boolean $AsyncPrepare <p>Whether to prepare data assets in the background (optional, default: false): When true, the request only performs parameter validation, and the agent is set to PREPARING and returned immediately. Resource validation, writing, and knowledge base synchronization are completed in the background. The frontend polls PrepareStatus of GetAnalysisSpace. If not passed, synchronous behavior is maintained.</p>
     * @param string $ReportStyle <p>Analysis report preference: TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing. If not passed, the default rule of the current tenant is used.</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = [];
            foreach ($param["Resources"] as $key => $value){
                $obj = new AnalysisSpaceResourceItem();
                $obj->deserialize($value);
                array_push($this->Resources, $obj);
            }
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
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

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("AsyncPrepare",$param) and $param["AsyncPrepare"] !== null) {
            $this->AsyncPrepare = $param["AsyncPrepare"];
        }

        if (array_key_exists("ReportStyle",$param) and $param["ReportStyle"] !== null) {
            $this->ReportStyle = $param["ReportStyle"];
        }
    }
}
