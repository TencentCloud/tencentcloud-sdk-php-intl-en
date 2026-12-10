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
 * GetQuery request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID. This parameter is required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. This parameter is required.</p>
 * @method boolean getIncludeContent() Obtain <p>Specifies whether to return the SQL script content. true: return; false: do not return. The default value is false.</p>
 * @method void setIncludeContent(boolean $IncludeContent) Set <p>Specifies whether to return the SQL script content. true: return; false: do not return. The default value is false.</p>
 * @method string getQueryId() Obtain <p>SQL script ID. Specify either this parameter or QueryPath.</p>
 * @method void setQueryId(string $QueryId) Set <p>SQL script ID. Specify either this parameter or QueryPath.</p>
 * @method string getQueryPath() Obtain <p>SQL script path. Specify either this parameter or QueryId.</p>
 * @method void setQueryPath(string $QueryPath) Set <p>SQL script path. Specify either this parameter or QueryId.</p>
 * @method string getVersionId() Obtain <p>Version id. If this parameter is not specified, the current version is read.</p>
 * @method void setVersionId(string $VersionId) Set <p>Version id. If this parameter is not specified, the current version is read.</p>
 */
class GetQueryRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. This parameter is required.</p>
     */
    public $WorkspaceId;

    /**
     * @var boolean <p>Specifies whether to return the SQL script content. true: return; false: do not return. The default value is false.</p>
     */
    public $IncludeContent;

    /**
     * @var string <p>SQL script ID. Specify either this parameter or QueryPath.</p>
     */
    public $QueryId;

    /**
     * @var string <p>SQL script path. Specify either this parameter or QueryId.</p>
     */
    public $QueryPath;

    /**
     * @var string <p>Version id. If this parameter is not specified, the current version is read.</p>
     */
    public $VersionId;

    /**
     * @param string $WorkspaceId <p>Workspace ID. This parameter is required.</p>
     * @param boolean $IncludeContent <p>Specifies whether to return the SQL script content. true: return; false: do not return. The default value is false.</p>
     * @param string $QueryId <p>SQL script ID. Specify either this parameter or QueryPath.</p>
     * @param string $QueryPath <p>SQL script path. Specify either this parameter or QueryId.</p>
     * @param string $VersionId <p>Version id. If this parameter is not specified, the current version is read.</p>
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

        if (array_key_exists("IncludeContent",$param) and $param["IncludeContent"] !== null) {
            $this->IncludeContent = $param["IncludeContent"];
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryPath",$param) and $param["QueryPath"] !== null) {
            $this->QueryPath = $param["QueryPath"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
