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
 * ListFeatureTables request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID.</p>
 * @method string getKeyword() Obtain <p>Keyword.</p>
 * @method void setKeyword(string $Keyword) Set <p>Keyword.</p>
 * @method array getCatalogNames() Obtain <p>List of Catalog directories.</p>
 * @method void setCatalogNames(array $CatalogNames) Set <p>List of Catalog directories.</p>
 * @method array getTags() Obtain <p>Tag list.</p>
 * @method void setTags(array $Tags) Set <p>Tag list.</p>
 * @method boolean getOwnerMe() Obtain <p>Items I'm responsible for.</p>
 * @method void setOwnerMe(boolean $OwnerMe) Set <p>Items I'm responsible for.</p>
 * @method integer getMaxResults() Obtain <p>Maximum number of results. Optional. Value range: 1–50.</p>
 * @method void setMaxResults(integer $MaxResults) Set <p>Maximum number of results. Optional. Value range: 1–50.</p>
 * @method string getPageToken() Obtain <p>Paging token (Base64-encoded). Optional.</p>
 * @method void setPageToken(string $PageToken) Set <p>Paging token (Base64-encoded). Optional.</p>
 * @method array getOrderBys() Obtain <p>Sorting. Name: CreateTime/ModifiedTime. Direction: Desc/Asc.</p>
 * @method void setOrderBys(array $OrderBys) Set <p>Sorting. Name: CreateTime/ModifiedTime. Direction: Desc/Asc.</p>
 */
class ListFeatureTablesRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Keyword.</p>
     */
    public $Keyword;

    /**
     * @var array <p>List of Catalog directories.</p>
     */
    public $CatalogNames;

    /**
     * @var array <p>Tag list.</p>
     */
    public $Tags;

    /**
     * @var boolean <p>Items I'm responsible for.</p>
     */
    public $OwnerMe;

    /**
     * @var integer <p>Maximum number of results. Optional. Value range: 1–50.</p>
     */
    public $MaxResults;

    /**
     * @var string <p>Paging token (Base64-encoded). Optional.</p>
     */
    public $PageToken;

    /**
     * @var array <p>Sorting. Name: CreateTime/ModifiedTime. Direction: Desc/Asc.</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>Workspace ID.</p>
     * @param string $Keyword <p>Keyword.</p>
     * @param array $CatalogNames <p>List of Catalog directories.</p>
     * @param array $Tags <p>Tag list.</p>
     * @param boolean $OwnerMe <p>Items I'm responsible for.</p>
     * @param integer $MaxResults <p>Maximum number of results. Optional. Value range: 1–50.</p>
     * @param string $PageToken <p>Paging token (Base64-encoded). Optional.</p>
     * @param array $OrderBys <p>Sorting. Name: CreateTime/ModifiedTime. Direction: Desc/Asc.</p>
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

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("CatalogNames",$param) and $param["CatalogNames"] !== null) {
            $this->CatalogNames = $param["CatalogNames"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("OwnerMe",$param) and $param["OwnerMe"] !== null) {
            $this->OwnerMe = $param["OwnerMe"];
        }

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("PageToken",$param) and $param["PageToken"] !== null) {
            $this->PageToken = $param["PageToken"];
        }

        if (array_key_exists("OrderBys",$param) and $param["OrderBys"] !== null) {
            $this->OrderBys = [];
            foreach ($param["OrderBys"] as $key => $value){
                $obj = new OrderBy();
                $obj->deserialize($value);
                array_push($this->OrderBys, $obj);
            }
        }
    }
}
