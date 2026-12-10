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
 * UpdateModelVersion request structure.
 *
 * @method string getCatalogName() Obtain <p>Catalog name. This parameter is required.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Catalog name. This parameter is required.</p>
 * @method string getSchemaName() Obtain <p>Schema name. This parameter is required.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>Schema name. This parameter is required.</p>
 * @method string getModelName() Obtain <p>Model name. This parameter is required.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name. This parameter is required.</p>
 * @method integer getModelVersion() Obtain <p>Model version. This parameter is required.</p>
 * @method void setModelVersion(integer $ModelVersion) Set <p>Model version. This parameter is required.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made. This parameter is required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made. This parameter is required.</p>
 * @method array getAddedAliases() Obtain <p>Alias to add. This parameter is optional.</p>
 * @method void setAddedAliases(array $AddedAliases) Set <p>Alias to add. This parameter is optional.</p>
 * @method array getRemovedAliases() Obtain <p>Alias to remove. This parameter is optional.</p>
 * @method void setRemovedAliases(array $RemovedAliases) Set <p>Alias to remove. This parameter is optional.</p>
 * @method string getNewComment() Obtain <p>New comment. This parameter is optional. If it is empty, the comment will not be modified.</p>
 * @method void setNewComment(string $NewComment) Set <p>New comment. This parameter is optional. If it is empty, the comment will not be modified.</p>
 */
class UpdateModelVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Catalog name. This parameter is required.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Schema name. This parameter is required.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Model name. This parameter is required.</p>
     */
    public $ModelName;

    /**
     * @var integer <p>Model version. This parameter is required.</p>
     */
    public $ModelVersion;

    /**
     * @var string <p>Unique id of the workspace where the call is made. This parameter is required.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>Alias to add. This parameter is optional.</p>
     */
    public $AddedAliases;

    /**
     * @var array <p>Alias to remove. This parameter is optional.</p>
     */
    public $RemovedAliases;

    /**
     * @var string <p>New comment. This parameter is optional. If it is empty, the comment will not be modified.</p>
     */
    public $NewComment;

    /**
     * @param string $CatalogName <p>Catalog name. This parameter is required.</p>
     * @param string $SchemaName <p>Schema name. This parameter is required.</p>
     * @param string $ModelName <p>Model name. This parameter is required.</p>
     * @param integer $ModelVersion <p>Model version. This parameter is required.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made. This parameter is required.</p>
     * @param array $AddedAliases <p>Alias to add. This parameter is optional.</p>
     * @param array $RemovedAliases <p>Alias to remove. This parameter is optional.</p>
     * @param string $NewComment <p>New comment. This parameter is optional. If it is empty, the comment will not be modified.</p>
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

        if (array_key_exists("AddedAliases",$param) and $param["AddedAliases"] !== null) {
            $this->AddedAliases = $param["AddedAliases"];
        }

        if (array_key_exists("RemovedAliases",$param) and $param["RemovedAliases"] !== null) {
            $this->RemovedAliases = $param["RemovedAliases"];
        }

        if (array_key_exists("NewComment",$param) and $param["NewComment"] !== null) {
            $this->NewComment = $param["NewComment"];
        }
    }
}
