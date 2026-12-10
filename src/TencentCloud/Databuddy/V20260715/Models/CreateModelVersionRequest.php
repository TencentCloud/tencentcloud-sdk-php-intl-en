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
 * CreateModelVersion request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name.</p>
 * @method string getSchemaName() Obtain <p>schema name.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>schema name.</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getUri() Obtain <p>Address.</p>
 * @method void setUri(string $Uri) Set <p>Address.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made.</p>
 * @method array getAliases() Obtain <p>Alias list.</p>
 * @method void setAliases(array $Aliases) Set <p>Alias list.</p>
 * @method string getComment() Obtain <p>Description.</p>
 * @method void setComment(string $Comment) Set <p>Description.</p>
 * @method array getProperties() Obtain <p>Extended information.</p>
 * @method void setProperties(array $Properties) Set <p>Extended information.</p>
 */
class CreateModelVersionRequest extends AbstractModel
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
     * @var string <p>Address.</p>
     */
    public $Uri;

    /**
     * @var string <p>Unique id of the workspace where the call is made.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>Alias list.</p>
     */
    public $Aliases;

    /**
     * @var string <p>Description.</p>
     */
    public $Comment;

    /**
     * @var array <p>Extended information.</p>
     */
    public $Properties;

    /**
     * @param string $CatalogName <p>Data catalog name.</p>
     * @param string $SchemaName <p>schema name.</p>
     * @param string $ModelName <p>Model name.</p>
     * @param string $Uri <p>Address.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made.</p>
     * @param array $Aliases <p>Alias list.</p>
     * @param string $Comment <p>Description.</p>
     * @param array $Properties <p>Extended information.</p>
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

        if (array_key_exists("Uri",$param) and $param["Uri"] !== null) {
            $this->Uri = $param["Uri"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Aliases",$param) and $param["Aliases"] !== null) {
            $this->Aliases = $param["Aliases"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }
    }
}
