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
 * SQL script details response.
 *
 * @method string getAppId() Obtain <p>Application ID.</p>
 * @method void setAppId(string $AppId) Set <p>Application ID.</p>
 * @method string getCreateTime() Obtain <p>Creation timestamp (in milliseconds).</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation timestamp (in milliseconds).</p>
 * @method string getCreateUserUin() Obtain <p>UIN of the creator of the SQL script.</p>
 * @method void setCreateUserUin(string $CreateUserUin) Set <p>UIN of the creator of the SQL script.</p>
 * @method string getInchargeUserUin() Obtain <p>UIN of the owner of the SQL script.</p>
 * @method void setInchargeUserUin(string $InchargeUserUin) Set <p>UIN of the owner of the SQL script.</p>
 * @method string getParentFolderId() Obtain <p>Parent folder ID. This parameter is empty for the root directory.</p>
 * @method void setParentFolderId(string $ParentFolderId) Set <p>Parent folder ID. This parameter is empty for the root directory.</p>
 * @method string getPath() Obtain <p>Full path of the node, consisting of the names of all nodes, for example, /aaa/bbb/ccc.sql.</p>
 * @method void setPath(string $Path) Set <p>Full path of the node, consisting of the names of all nodes, for example, /aaa/bbb/ccc.sql.</p>
 * @method string getPermissions() Obtain <p>Permission information.</p>
 * @method void setPermissions(string $Permissions) Set <p>Permission information.</p>
 * @method QueryConfig getQueryConfig() Obtain <p>SQL script configuration.</p>
 * @method void setQueryConfig(QueryConfig $QueryConfig) Set <p>SQL script configuration.</p>
 * @method string getQueryId() Obtain <p>SQL script ID.</p>
 * @method void setQueryId(string $QueryId) Set <p>SQL script ID.</p>
 * @method string getQueryName() Obtain <p>SQL script name.</p>
 * @method void setQueryName(string $QueryName) Set <p>SQL script name.</p>
 * @method boolean getReleaseStatus() Obtain <p>Whether it has been published.</p>
 * @method void setReleaseStatus(boolean $ReleaseStatus) Set <p>Whether it has been published.</p>
 * @method string getStatus() Obtain <p>Status: active or deleted.</p>
 * @method void setStatus(string $Status) Set <p>Status: active or deleted.</p>
 * @method QueryStorage getStorage() Obtain <p>SQL script storage information.</p>
 * @method void setStorage(QueryStorage $Storage) Set <p>SQL script storage information.</p>
 * @method string getUpdateTime() Obtain <p>Update timestamp (in milliseconds).</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update timestamp (in milliseconds).</p>
 * @method string getUpdateUserUin() Obtain <p>UIN of the user who last operated the SQL script.</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) Set <p>UIN of the user who last operated the SQL script.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID.</p>
 */
class QueryRsp extends AbstractModel
{
    /**
     * @var string <p>Application ID.</p>
     */
    public $AppId;

    /**
     * @var string <p>Creation timestamp (in milliseconds).</p>
     */
    public $CreateTime;

    /**
     * @var string <p>UIN of the creator of the SQL script.</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>UIN of the owner of the SQL script.</p>
     */
    public $InchargeUserUin;

    /**
     * @var string <p>Parent folder ID. This parameter is empty for the root directory.</p>
     */
    public $ParentFolderId;

    /**
     * @var string <p>Full path of the node, consisting of the names of all nodes, for example, /aaa/bbb/ccc.sql.</p>
     */
    public $Path;

    /**
     * @var string <p>Permission information.</p>
     */
    public $Permissions;

    /**
     * @var QueryConfig <p>SQL script configuration.</p>
     */
    public $QueryConfig;

    /**
     * @var string <p>SQL script ID.</p>
     */
    public $QueryId;

    /**
     * @var string <p>SQL script name.</p>
     */
    public $QueryName;

    /**
     * @var boolean <p>Whether it has been published.</p>
     */
    public $ReleaseStatus;

    /**
     * @var string <p>Status: active or deleted.</p>
     */
    public $Status;

    /**
     * @var QueryStorage <p>SQL script storage information.</p>
     */
    public $Storage;

    /**
     * @var string <p>Update timestamp (in milliseconds).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>UIN of the user who last operated the SQL script.</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @param string $AppId <p>Application ID.</p>
     * @param string $CreateTime <p>Creation timestamp (in milliseconds).</p>
     * @param string $CreateUserUin <p>UIN of the creator of the SQL script.</p>
     * @param string $InchargeUserUin <p>UIN of the owner of the SQL script.</p>
     * @param string $ParentFolderId <p>Parent folder ID. This parameter is empty for the root directory.</p>
     * @param string $Path <p>Full path of the node, consisting of the names of all nodes, for example, /aaa/bbb/ccc.sql.</p>
     * @param string $Permissions <p>Permission information.</p>
     * @param QueryConfig $QueryConfig <p>SQL script configuration.</p>
     * @param string $QueryId <p>SQL script ID.</p>
     * @param string $QueryName <p>SQL script name.</p>
     * @param boolean $ReleaseStatus <p>Whether it has been published.</p>
     * @param string $Status <p>Status: active or deleted.</p>
     * @param QueryStorage $Storage <p>SQL script storage information.</p>
     * @param string $UpdateTime <p>Update timestamp (in milliseconds).</p>
     * @param string $UpdateUserUin <p>UIN of the user who last operated the SQL script.</p>
     * @param string $WorkspaceId <p>Workspace ID.</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("InchargeUserUin",$param) and $param["InchargeUserUin"] !== null) {
            $this->InchargeUserUin = $param["InchargeUserUin"];
        }

        if (array_key_exists("ParentFolderId",$param) and $param["ParentFolderId"] !== null) {
            $this->ParentFolderId = $param["ParentFolderId"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Permissions",$param) and $param["Permissions"] !== null) {
            $this->Permissions = $param["Permissions"];
        }

        if (array_key_exists("QueryConfig",$param) and $param["QueryConfig"] !== null) {
            $this->QueryConfig = new QueryConfig();
            $this->QueryConfig->deserialize($param["QueryConfig"]);
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("ReleaseStatus",$param) and $param["ReleaseStatus"] !== null) {
            $this->ReleaseStatus = $param["ReleaseStatus"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Storage",$param) and $param["Storage"] !== null) {
            $this->Storage = new QueryStorage();
            $this->Storage->deserialize($param["Storage"]);
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
