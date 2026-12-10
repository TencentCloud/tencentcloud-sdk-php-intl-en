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
 * Name identifier. It is used as a returned entry in the name list APIs for each level (catalog/schema/table/view, and so on).
 *
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method array getNamespace() Obtain <p>Namespace.</p>
 * @method void setNamespace(array $Namespace) Set <p>Namespace.</p>
 * @method string getCatalogSource() Obtain <p>Metadata source. Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). The response body always returns the specific source value, and CATALOG_SOURCE_ALL is not returned.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Metadata source. Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). The response body always returns the specific source value, and CATALOG_SOURCE_ALL is not returned.</p>
 * @method string getStatus() Obtain <p>TCLAKE Catalog values: 0 (registering), 1 (pending test), 2 (connected), 3 (connection failed), 4 (deleting), and 5 (deleted). <br>SETATS Catalog values: Creating=30, Available=31, Deleted=32, Scaling=33, Isolated=34, Failed=35, and unknown=0.</p>
 * @method void setStatus(string $Status) Set <p>TCLAKE Catalog values: 0 (registering), 1 (pending test), 2 (connected), 3 (connection failed), 4 (deleting), and 5 (deleted). <br>SETATS Catalog values: Creating=30, Available=31, Deleted=32, Scaling=33, Isolated=34, Failed=35, and unknown=0.</p>
 * @method string getConnectionId() Obtain Data source connection ID. It is returned only when the source is CONNECTION.
 * @method void setConnectionId(string $ConnectionId) Set Data source connection ID. It is returned only when the source is CONNECTION.
 * @method string getConnectionName() Obtain Data source connection name. It is returned only when CatalogSource=CONNECTION.
 * @method void setConnectionName(string $ConnectionName) Set Data source connection name. It is returned only when CatalogSource=CONNECTION.
 */
class NameIdentifier extends AbstractModel
{
    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var array <p>Namespace.</p>
     */
    public $Namespace;

    /**
     * @var string <p>Metadata source. Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). The response body always returns the specific source value, and CATALOG_SOURCE_ALL is not returned.</p>
     */
    public $CatalogSource;

    /**
     * @var string <p>TCLAKE Catalog values: 0 (registering), 1 (pending test), 2 (connected), 3 (connection failed), 4 (deleting), and 5 (deleted). <br>SETATS Catalog values: Creating=30, Available=31, Deleted=32, Scaling=33, Isolated=34, Failed=35, and unknown=0.</p>
     */
    public $Status;

    /**
     * @var string Data source connection ID. It is returned only when the source is CONNECTION.
     */
    public $ConnectionId;

    /**
     * @var string Data source connection name. It is returned only when CatalogSource=CONNECTION.
     */
    public $ConnectionName;

    /**
     * @param string $Name <p>Name.</p>
     * @param array $Namespace <p>Namespace.</p>
     * @param string $CatalogSource <p>Metadata source. Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). The response body always returns the specific source value, and CATALOG_SOURCE_ALL is not returned.</p>
     * @param string $Status <p>TCLAKE Catalog values: 0 (registering), 1 (pending test), 2 (connected), 3 (connection failed), 4 (deleting), and 5 (deleted). <br>SETATS Catalog values: Creating=30, Available=31, Deleted=32, Scaling=33, Isolated=34, Failed=35, and unknown=0.</p>
     * @param string $ConnectionId Data source connection ID. It is returned only when the source is CONNECTION.
     * @param string $ConnectionName Data source connection name. It is returned only when CatalogSource=CONNECTION.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("ConnectionName",$param) and $param["ConnectionName"] !== null) {
            $this->ConnectionName = $param["ConnectionName"];
        }
    }
}
