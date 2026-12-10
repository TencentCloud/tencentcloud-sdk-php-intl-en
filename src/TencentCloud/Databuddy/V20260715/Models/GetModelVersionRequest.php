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
 * GetModelVersion request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name.</p>
 * @method string getSchemaName() Obtain <p>schema name.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>schema name.</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method integer getModelVersion() Obtain <p>Model version number.</p>
 * @method void setModelVersion(integer $ModelVersion) Set <p>Model version number.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made.</p>
 */
class GetModelVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Data catalog name.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>schema name.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var integer <p>Model version number.</p>
     */
    public $ModelVersion;

    /**
     * @var string <p>Unique id of the workspace where the call is made.</p>
     */
    public $WorkspaceId;

    /**
     * @param string $CatalogName <p>Data catalog name.</p>
     * @param string $SchemaName <p>schema name.</p>
     * @param string $ModelName <p>Model name.</p>
     * @param integer $ModelVersion <p>Model version number.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made.</p>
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
        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ModelVersion",$param) and $param["ModelVersion"] !== null) {
            $this->ModelVersion = $param["ModelVersion"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
