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
 * GetView request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name.</p>
 * @method string getSchemaName() Obtain <p>Database name.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>Database name.</p>
 * @method string getViewName() Obtain <p>View name.</p>
 * @method void setViewName(string $ViewName) Set <p>View name.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made.</p>
 * @method FetchOption getFetchOption() Obtain <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
 * @method void setFetchOption(FetchOption $FetchOption) Set <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
 */
class GetViewRequest extends AbstractModel
{
    /**
     * @var string <p>Data catalog name.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Database name.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>View name.</p>
     */
    public $ViewName;

    /**
     * @var string <p>Unique id of the workspace where the call is made.</p>
     */
    public $WorkspaceId;

    /**
     * @var FetchOption <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
     */
    public $FetchOption;

    /**
     * @param string $CatalogName <p>Data catalog name.</p>
     * @param string $SchemaName <p>Database name.</p>
     * @param string $ViewName <p>View name.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made.</p>
     * @param FetchOption $FetchOption <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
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

        if (array_key_exists("ViewName",$param) and $param["ViewName"] !== null) {
            $this->ViewName = $param["ViewName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("FetchOption",$param) and $param["FetchOption"] !== null) {
            $this->FetchOption = new FetchOption();
            $this->FetchOption->deserialize($param["FetchOption"]);
        }
    }
}
