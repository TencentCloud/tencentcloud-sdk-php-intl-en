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
 * GetVolume request structure.
 *
 * @method string getCatalogName() Obtain <p>Catalog name</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Catalog name</p>
 * @method string getSchemaName() Obtain <p>schema name</p>
 * @method void setSchemaName(string $SchemaName) Set <p>schema name</p>
 * @method string getVolumeName() Obtain <p>Volume name</p>
 * @method void setVolumeName(string $VolumeName) Set <p>Volume name</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the API is called</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the API is called</p>
 * @method FetchOption getFetchOption() Obtain <p>Data retrieval option. Optional. Controls whether to return permission information and filter by permission</p>
 * @method void setFetchOption(FetchOption $FetchOption) Set <p>Data retrieval option. Optional. Controls whether to return permission information and filter by permission</p>
 */
class GetVolumeRequest extends AbstractModel
{
    /**
     * @var string <p>Catalog name</p>
     */
    public $CatalogName;

    /**
     * @var string <p>schema name</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Volume name</p>
     */
    public $VolumeName;

    /**
     * @var string <p>Unique id of the workspace where the API is called</p>
     */
    public $WorkspaceId;

    /**
     * @var FetchOption <p>Data retrieval option. Optional. Controls whether to return permission information and filter by permission</p>
     */
    public $FetchOption;

    /**
     * @param string $CatalogName <p>Catalog name</p>
     * @param string $SchemaName <p>schema name</p>
     * @param string $VolumeName <p>Volume name</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the API is called</p>
     * @param FetchOption $FetchOption <p>Data retrieval option. Optional. Controls whether to return permission information and filter by permission</p>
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

        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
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
