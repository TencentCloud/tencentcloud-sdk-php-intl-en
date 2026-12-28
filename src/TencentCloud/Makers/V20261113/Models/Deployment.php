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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Deployment record
 *
 * @method string getDeploymentId() Obtain <p>Deployment ID</p>
 * @method void setDeploymentId(string $DeploymentId) Set <p>Deployment ID</p>
 * @method string getProjectId() Obtain <p>Project ID</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID</p>
 * @method string getStatus() Obtain <p>Success,Failed,Process,Invalid,Pending,Timeout,Cancelled</p>
 * @method void setStatus(string $Status) Set <p>Success,Failed,Process,Invalid,Pending,Timeout,Cancelled</p>
 * @method string getOriginalStatus() Obtain <p>Original status of the deployment before removal</p>
 * @method void setOriginalStatus(string $OriginalStatus) Set <p>Original status of the deployment before removal</p>
 * @method integer getCode() Obtain <p>Build exit code. 0 indicates success.</p>
 * @method void setCode(integer $Code) Set <p>Build exit code. 0 indicates success.</p>
 * @method string getBuildCost() Obtain <p>Build duration in milliseconds.</p>
 * @method void setBuildCost(string $BuildCost) Set <p>Build duration in milliseconds.</p>
 * @method string getViaMeta() Obtain <p>Trigger source. Github, ReDeploy, Api, Coding, Gitee, Upload, Gitlab</p>
 * @method void setViaMeta(string $ViaMeta) Set <p>Trigger source. Github, ReDeploy, Api, Coding, Gitee, Upload, Gitlab</p>
 * @method string getEnv() Obtain <p>Environment slug.</p>
 * @method void setEnv(string $Env) Set <p>Environment slug.</p>
 * @method string getRepoBranch() Obtain <p>Branch.</p>
 * @method void setRepoBranch(string $RepoBranch) Set <p>Branch.</p>
 * @method string getRepoCommitHash() Obtain <p>Commit hash.</p>
 * @method void setRepoCommitHash(string $RepoCommitHash) Set <p>Commit hash.</p>
 * @method string getRepoCommitMsg() Obtain <p>Commit message.</p>
 * @method void setRepoCommitMsg(string $RepoCommitMsg) Set <p>Commit message.</p>
 * @method string getPreviewUrl() Obtain <p>Access URL of this deployment.</p>
 * @method void setPreviewUrl(string $PreviewUrl) Set <p>Access URL of this deployment.</p>
 * @method string getProjectUrl() Obtain <p>Default domain URL of the project.</p>
 * @method void setProjectUrl(string $ProjectUrl) Set <p>Default domain URL of the project.</p>
 * @method boolean getUsedInProd() Obtain <p>Indicates whether it is the current production version.</p>
 * @method void setUsedInProd(boolean $UsedInProd) Set <p>Indicates whether it is the current production version.</p>
 * @method string getCoverUrl() Obtain <p>Cover URL.</p>
 * @method void setCoverUrl(string $CoverUrl) Set <p>Cover URL.</p>
 * @method string getMetaData() Obtain <p>Route configuration, a JSON string.</p>
 * @method void setMetaData(string $MetaData) Set <p>Route configuration, a JSON string.</p>
 * @method string getDplRepoUrl() Obtain <p>Repository URL used for this deployment.</p>
 * @method void setDplRepoUrl(string $DplRepoUrl) Set <p>Repository URL used for this deployment.</p>
 * @method string getCreatedOn() Obtain <p>Creation time.</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Creation time.</p>
 * @method string getModifiedOn() Obtain <p>Update time.</p>
 * @method void setModifiedOn(string $ModifiedOn) Set <p>Update time.</p>
 */
class Deployment extends AbstractModel
{
    /**
     * @var string <p>Deployment ID</p>
     */
    public $DeploymentId;

    /**
     * @var string <p>Project ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Success,Failed,Process,Invalid,Pending,Timeout,Cancelled</p>
     */
    public $Status;

    /**
     * @var string <p>Original status of the deployment before removal</p>
     */
    public $OriginalStatus;

    /**
     * @var integer <p>Build exit code. 0 indicates success.</p>
     */
    public $Code;

    /**
     * @var string <p>Build duration in milliseconds.</p>
     */
    public $BuildCost;

    /**
     * @var string <p>Trigger source. Github, ReDeploy, Api, Coding, Gitee, Upload, Gitlab</p>
     */
    public $ViaMeta;

    /**
     * @var string <p>Environment slug.</p>
     */
    public $Env;

    /**
     * @var string <p>Branch.</p>
     */
    public $RepoBranch;

    /**
     * @var string <p>Commit hash.</p>
     */
    public $RepoCommitHash;

    /**
     * @var string <p>Commit message.</p>
     */
    public $RepoCommitMsg;

    /**
     * @var string <p>Access URL of this deployment.</p>
     */
    public $PreviewUrl;

    /**
     * @var string <p>Default domain URL of the project.</p>
     */
    public $ProjectUrl;

    /**
     * @var boolean <p>Indicates whether it is the current production version.</p>
     */
    public $UsedInProd;

    /**
     * @var string <p>Cover URL.</p>
     */
    public $CoverUrl;

    /**
     * @var string <p>Route configuration, a JSON string.</p>
     */
    public $MetaData;

    /**
     * @var string <p>Repository URL used for this deployment.</p>
     */
    public $DplRepoUrl;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedOn;

    /**
     * @var string <p>Update time.</p>
     */
    public $ModifiedOn;

    /**
     * @param string $DeploymentId <p>Deployment ID</p>
     * @param string $ProjectId <p>Project ID</p>
     * @param string $Status <p>Success,Failed,Process,Invalid,Pending,Timeout,Cancelled</p>
     * @param string $OriginalStatus <p>Original status of the deployment before removal</p>
     * @param integer $Code <p>Build exit code. 0 indicates success.</p>
     * @param string $BuildCost <p>Build duration in milliseconds.</p>
     * @param string $ViaMeta <p>Trigger source. Github, ReDeploy, Api, Coding, Gitee, Upload, Gitlab</p>
     * @param string $Env <p>Environment slug.</p>
     * @param string $RepoBranch <p>Branch.</p>
     * @param string $RepoCommitHash <p>Commit hash.</p>
     * @param string $RepoCommitMsg <p>Commit message.</p>
     * @param string $PreviewUrl <p>Access URL of this deployment.</p>
     * @param string $ProjectUrl <p>Default domain URL of the project.</p>
     * @param boolean $UsedInProd <p>Indicates whether it is the current production version.</p>
     * @param string $CoverUrl <p>Cover URL.</p>
     * @param string $MetaData <p>Route configuration, a JSON string.</p>
     * @param string $DplRepoUrl <p>Repository URL used for this deployment.</p>
     * @param string $CreatedOn <p>Creation time.</p>
     * @param string $ModifiedOn <p>Update time.</p>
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
        if (array_key_exists("DeploymentId",$param) and $param["DeploymentId"] !== null) {
            $this->DeploymentId = $param["DeploymentId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("OriginalStatus",$param) and $param["OriginalStatus"] !== null) {
            $this->OriginalStatus = $param["OriginalStatus"];
        }

        if (array_key_exists("Code",$param) and $param["Code"] !== null) {
            $this->Code = $param["Code"];
        }

        if (array_key_exists("BuildCost",$param) and $param["BuildCost"] !== null) {
            $this->BuildCost = $param["BuildCost"];
        }

        if (array_key_exists("ViaMeta",$param) and $param["ViaMeta"] !== null) {
            $this->ViaMeta = $param["ViaMeta"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }

        if (array_key_exists("RepoBranch",$param) and $param["RepoBranch"] !== null) {
            $this->RepoBranch = $param["RepoBranch"];
        }

        if (array_key_exists("RepoCommitHash",$param) and $param["RepoCommitHash"] !== null) {
            $this->RepoCommitHash = $param["RepoCommitHash"];
        }

        if (array_key_exists("RepoCommitMsg",$param) and $param["RepoCommitMsg"] !== null) {
            $this->RepoCommitMsg = $param["RepoCommitMsg"];
        }

        if (array_key_exists("PreviewUrl",$param) and $param["PreviewUrl"] !== null) {
            $this->PreviewUrl = $param["PreviewUrl"];
        }

        if (array_key_exists("ProjectUrl",$param) and $param["ProjectUrl"] !== null) {
            $this->ProjectUrl = $param["ProjectUrl"];
        }

        if (array_key_exists("UsedInProd",$param) and $param["UsedInProd"] !== null) {
            $this->UsedInProd = $param["UsedInProd"];
        }

        if (array_key_exists("CoverUrl",$param) and $param["CoverUrl"] !== null) {
            $this->CoverUrl = $param["CoverUrl"];
        }

        if (array_key_exists("MetaData",$param) and $param["MetaData"] !== null) {
            $this->MetaData = $param["MetaData"];
        }

        if (array_key_exists("DplRepoUrl",$param) and $param["DplRepoUrl"] !== null) {
            $this->DplRepoUrl = $param["DplRepoUrl"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }
    }
}
