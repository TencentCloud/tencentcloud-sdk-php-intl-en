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
 * UpdateAnalysisSpace request structure.
 *
 * @method string getAnalysisSpaceId() Obtain <p>Unique identifier of the analysis space. You can obtain it from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Unique identifier of the analysis space. You can obtain it from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID. You can obtain it from the current DataBuddy workspace context.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. You can obtain it from the current DataBuddy workspace context.</p>
 * @method array getExampleQuestions() Obtain <p>List of sample questions (required, with full overwrite semantics). The caller must return the complete current list; Passing an empty array [] clears it. A maximum of 20 entries is allowed, and each entry cannot exceed 500 characters.</p>
 * @method void setExampleQuestions(array $ExampleQuestions) Set <p>List of sample questions (required, with full overwrite semantics). The caller must return the complete current list; Passing an empty array [] clears it. A maximum of 20 entries is allowed, and each entry cannot exceed 500 characters.</p>
 * @method string getName() Obtain <p>Analysis space name (optional; if passed, it will be updated; cannot exceed 256 characters)</p>
 * @method void setName(string $Name) Set <p>Analysis space name (optional; if passed, it will be updated; cannot exceed 256 characters)</p>
 * @method string getDescription() Obtain <p>Analysis space description (optional; if passed, it will be updated)</p>
 * @method void setDescription(string $Description) Set <p>Analysis space description (optional; if passed, it will be updated)</p>
 * @method string getComputeResourceId() Obtain <p>Analysis space compute resource id, which is discarded and not processed</p>
 * @method void setComputeResourceId(string $ComputeResourceId) Set <p>Analysis space compute resource id, which is discarded and not processed</p>
 * @method string getClusterType() Obtain <p>Compute resource type label (SPARK/DORIS), which is discarded and not processed</p>
 * @method void setClusterType(string $ClusterType) Set <p>Compute resource type label (SPARK/DORIS), which is discarded and not processed</p>
 * @method string getHomepageImage() Obtain <p>URL of the embedded page home image (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state: Not passed → no modification (keep the original value); Explicitly pass an empty string → clear the home image (return to the unuploaded state); Explicitly pass a non-empty value → update the home image URL.</p>
 * @method void setHomepageImage(string $HomepageImage) Set <p>URL of the embedded page home image (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state: Not passed → no modification (keep the original value); Explicitly pass an empty string → clear the home image (return to the unuploaded state); Explicitly pass a non-empty value → update the home image URL.</p>
 * @method string getWelcomeMessage() Obtain <p>Welcome message on the embedded page home (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state (semantics are the same as HomepageImage); Recommended to be no more than 30 characters.</p>
 * @method void setWelcomeMessage(string $WelcomeMessage) Set <p>Welcome message on the embedded page home (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state (semantics are the same as HomepageImage); Recommended to be no more than 30 characters.</p>
 * @method integer getShowSql() Obtain <p>Whether to display sql (0: do not display, 1: display). Default value: 1</p>
 * @method void setShowSql(integer $ShowSql) Set <p>Whether to display sql (0: do not display, 1: display). Default value: 1</p>
 * @method string getAvatar() Obtain <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
 * @method void setAvatar(string $Avatar) Set <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
 * @method string getReportStyle() Obtain <p>Analysis report preference (optional): TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing; If not passed, no modification is made.</p>
 * @method void setReportStyle(string $ReportStyle) Set <p>Analysis report preference (optional): TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing; If not passed, no modification is made.</p>
 */
class UpdateAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the analysis space. You can obtain it from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Workspace ID. You can obtain it from the current DataBuddy workspace context.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of sample questions (required, with full overwrite semantics). The caller must return the complete current list; Passing an empty array [] clears it. A maximum of 20 entries is allowed, and each entry cannot exceed 500 characters.</p>
     */
    public $ExampleQuestions;

    /**
     * @var string <p>Analysis space name (optional; if passed, it will be updated; cannot exceed 256 characters)</p>
     */
    public $Name;

    /**
     * @var string <p>Analysis space description (optional; if passed, it will be updated)</p>
     */
    public $Description;

    /**
     * @var string <p>Analysis space compute resource id, which is discarded and not processed</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>Compute resource type label (SPARK/DORIS), which is discarded and not processed</p>
     */
    public $ClusterType;

    /**
     * @var string <p>URL of the embedded page home image (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state: Not passed → no modification (keep the original value); Explicitly pass an empty string → clear the home image (return to the unuploaded state); Explicitly pass a non-empty value → update the home image URL.</p>
     */
    public $HomepageImage;

    /**
     * @var string <p>Welcome message on the embedded page home (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state (semantics are the same as HomepageImage); Recommended to be no more than 30 characters.</p>
     */
    public $WelcomeMessage;

    /**
     * @var integer <p>Whether to display sql (0: do not display, 1: display). Default value: 1</p>
     */
    public $ShowSql;

    /**
     * @var string <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
     */
    public $Avatar;

    /**
     * @var string <p>Analysis report preference (optional): TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing; If not passed, no modification is made.</p>
     */
    public $ReportStyle;

    /**
     * @param string $AnalysisSpaceId <p>Unique identifier of the analysis space. You can obtain it from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
     * @param string $WorkspaceId <p>Workspace ID. You can obtain it from the current DataBuddy workspace context.</p>
     * @param array $ExampleQuestions <p>List of sample questions (required, with full overwrite semantics). The caller must return the complete current list; Passing an empty array [] clears it. A maximum of 20 entries is allowed, and each entry cannot exceed 500 characters.</p>
     * @param string $Name <p>Analysis space name (optional; if passed, it will be updated; cannot exceed 256 characters)</p>
     * @param string $Description <p>Analysis space description (optional; if passed, it will be updated)</p>
     * @param string $ComputeResourceId <p>Analysis space compute resource id, which is discarded and not processed</p>
     * @param string $ClusterType <p>Compute resource type label (SPARK/DORIS), which is discarded and not processed</p>
     * @param string $HomepageImage <p>URL of the embedded page home image (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state: Not passed → no modification (keep the original value); Explicitly pass an empty string → clear the home image (return to the unuploaded state); Explicitly pass a non-empty value → update the home image URL.</p>
     * @param string $WelcomeMessage <p>Welcome message on the embedded page home (optional; Wallace embedded UI optimization requirement). proto3 optional PATCH tri-state (semantics are the same as HomepageImage); Recommended to be no more than 30 characters.</p>
     * @param integer $ShowSql <p>Whether to display sql (0: do not display, 1: display). Default value: 1</p>
     * @param string $Avatar <p>User avatar (only accepts cos allowlist cos.wedata3.hos and random avatar CDN: cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png)</p>
     * @param string $ReportStyle <p>Analysis report preference (optional): TRACEABLE=analysis traceability, PRESENTATION=reporting and sharing; If not passed, no modification is made.</p>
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

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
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

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("ReportStyle",$param) and $param["ReportStyle"] !== null) {
            $this->ReportStyle = $param["ReportStyle"];
        }
    }
}
