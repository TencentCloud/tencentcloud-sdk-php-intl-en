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
 * SearchAsset request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method integer getMaxResults() Obtain <p>Maximum number of results. Default value: 30. Optional value range: 30–50.</p>
 * @method void setMaxResults(integer $MaxResults) Set <p>Maximum number of results. Default value: 30. Optional value range: 30–50.</p>
 * @method string getKeyword() Obtain <p>Keyword</p>
 * @method void setKeyword(string $Keyword) Set <p>Keyword</p>
 * @method array getAssetTypes() Obtain <p>List of asset types. For the types, see the response of ListEntityTypeMetas.</p>
 * @method void setAssetTypes(array $AssetTypes) Set <p>List of asset types. For the types, see the response of ListEntityTypeMetas.</p>
 * @method string getPageToken() Obtain <p>Pagination token. Set it to the NextPageToken returned on the previous page.</p>
 * @method void setPageToken(string $PageToken) Set <p>Pagination token. Set it to the NextPageToken returned on the previous page.</p>
 * @method array getOwner() Obtain <p>Search by asset owner.</p><ul><li>my: assets I own (when "my" is included, other uin values do not take effect)</li><li>uin: specified user uin</li></ul>
 * @method void setOwner(array $Owner) Set <p>Search by asset owner.</p><ul><li>my: assets I own (when "my" is included, other uin values do not take effect)</li><li>uin: specified user uin</li></ul>
 * @method array getTagIds() Obtain <p>Tag IDs</p>
 * @method void setTagIds(array $TagIds) Set <p>Tag IDs</p>
 * @method array getTagValueIds() Obtain <p>Tag value IDs</p>
 * @method void setTagValueIds(array $TagValueIds) Set <p>Tag value IDs</p>
 * @method string getModifiedTime() Obtain <p>Update time, a 13-digit timestamp.</p>
 * @method void setModifiedTime(string $ModifiedTime) Set <p>Update time, a 13-digit timestamp.</p>
 * @method array getCatalogNames() Obtain <p>List of data catalogs</p>
 * @method void setCatalogNames(array $CatalogNames) Set <p>List of data catalogs</p>
 * @method array getWorkspacePaths() Obtain <p>Workspace path filter (for non-catalog assets)</p>
 * @method void setWorkspacePaths(array $WorkspacePaths) Set <p>Workspace path filter (for non-catalog assets)</p>
 * @method boolean getEnableHybridSearch() Obtain <p>Whether to enable hybrid search.</p>
 * @method void setEnableHybridSearch(boolean $EnableHybridSearch) Set <p>Whether to enable hybrid search.</p>
 * @method array getFieldTagIds() Obtain <p>List of field tag IDs (optional). Use case: Search for assets (tables) by tags on fields, and return assets that contain the field tags. Difference from TagIds: TagIds filters by table-level tags, while FieldTagIds filters by field-level tags. Specification: An int64 array, with a maximum of 20 tag IDs for filtering at the same time.</p>
 * @method void setFieldTagIds(array $FieldTagIds) Set <p>List of field tag IDs (optional). Use case: Search for assets (tables) by tags on fields, and return assets that contain the field tags. Difference from TagIds: TagIds filters by table-level tags, while FieldTagIds filters by field-level tags. Specification: An int64 array, with a maximum of 20 tag IDs for filtering at the same time.</p>
 * @method array getOrderBys() Obtain <p>Sorting. If this parameter is empty, results are sorted by relevance in descending order by default.</p><p>Name:<br>PopularityQuantity: Popularity</p><p>Direction:<br>Desc: Descending order<br>Asc: Ascending order</p>
 * @method void setOrderBys(array $OrderBys) Set <p>Sorting. If this parameter is empty, results are sorted by relevance in descending order by default.</p><p>Name:<br>PopularityQuantity: Popularity</p><p>Direction:<br>Desc: Descending order<br>Asc: Ascending order</p>
 */
class SearchAssetRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Maximum number of results. Default value: 30. Optional value range: 30–50.</p>
     */
    public $MaxResults;

    /**
     * @var string <p>Keyword</p>
     */
    public $Keyword;

    /**
     * @var array <p>List of asset types. For the types, see the response of ListEntityTypeMetas.</p>
     */
    public $AssetTypes;

    /**
     * @var string <p>Pagination token. Set it to the NextPageToken returned on the previous page.</p>
     */
    public $PageToken;

    /**
     * @var array <p>Search by asset owner.</p><ul><li>my: assets I own (when "my" is included, other uin values do not take effect)</li><li>uin: specified user uin</li></ul>
     */
    public $Owner;

    /**
     * @var array <p>Tag IDs</p>
     */
    public $TagIds;

    /**
     * @var array <p>Tag value IDs</p>
     */
    public $TagValueIds;

    /**
     * @var string <p>Update time, a 13-digit timestamp.</p>
     */
    public $ModifiedTime;

    /**
     * @var array <p>List of data catalogs</p>
     */
    public $CatalogNames;

    /**
     * @var array <p>Workspace path filter (for non-catalog assets)</p>
     */
    public $WorkspacePaths;

    /**
     * @var boolean <p>Whether to enable hybrid search.</p>
     */
    public $EnableHybridSearch;

    /**
     * @var array <p>List of field tag IDs (optional). Use case: Search for assets (tables) by tags on fields, and return assets that contain the field tags. Difference from TagIds: TagIds filters by table-level tags, while FieldTagIds filters by field-level tags. Specification: An int64 array, with a maximum of 20 tag IDs for filtering at the same time.</p>
     */
    public $FieldTagIds;

    /**
     * @var array <p>Sorting. If this parameter is empty, results are sorted by relevance in descending order by default.</p><p>Name:<br>PopularityQuantity: Popularity</p><p>Direction:<br>Desc: Descending order<br>Asc: Ascending order</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param integer $MaxResults <p>Maximum number of results. Default value: 30. Optional value range: 30–50.</p>
     * @param string $Keyword <p>Keyword</p>
     * @param array $AssetTypes <p>List of asset types. For the types, see the response of ListEntityTypeMetas.</p>
     * @param string $PageToken <p>Pagination token. Set it to the NextPageToken returned on the previous page.</p>
     * @param array $Owner <p>Search by asset owner.</p><ul><li>my: assets I own (when "my" is included, other uin values do not take effect)</li><li>uin: specified user uin</li></ul>
     * @param array $TagIds <p>Tag IDs</p>
     * @param array $TagValueIds <p>Tag value IDs</p>
     * @param string $ModifiedTime <p>Update time, a 13-digit timestamp.</p>
     * @param array $CatalogNames <p>List of data catalogs</p>
     * @param array $WorkspacePaths <p>Workspace path filter (for non-catalog assets)</p>
     * @param boolean $EnableHybridSearch <p>Whether to enable hybrid search.</p>
     * @param array $FieldTagIds <p>List of field tag IDs (optional). Use case: Search for assets (tables) by tags on fields, and return assets that contain the field tags. Difference from TagIds: TagIds filters by table-level tags, while FieldTagIds filters by field-level tags. Specification: An int64 array, with a maximum of 20 tag IDs for filtering at the same time.</p>
     * @param array $OrderBys <p>Sorting. If this parameter is empty, results are sorted by relevance in descending order by default.</p><p>Name:<br>PopularityQuantity: Popularity</p><p>Direction:<br>Desc: Descending order<br>Asc: Ascending order</p>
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

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("AssetTypes",$param) and $param["AssetTypes"] !== null) {
            $this->AssetTypes = $param["AssetTypes"];
        }

        if (array_key_exists("PageToken",$param) and $param["PageToken"] !== null) {
            $this->PageToken = $param["PageToken"];
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = $param["Owner"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("TagValueIds",$param) and $param["TagValueIds"] !== null) {
            $this->TagValueIds = $param["TagValueIds"];
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("CatalogNames",$param) and $param["CatalogNames"] !== null) {
            $this->CatalogNames = $param["CatalogNames"];
        }

        if (array_key_exists("WorkspacePaths",$param) and $param["WorkspacePaths"] !== null) {
            $this->WorkspacePaths = $param["WorkspacePaths"];
        }

        if (array_key_exists("EnableHybridSearch",$param) and $param["EnableHybridSearch"] !== null) {
            $this->EnableHybridSearch = $param["EnableHybridSearch"];
        }

        if (array_key_exists("FieldTagIds",$param) and $param["FieldTagIds"] !== null) {
            $this->FieldTagIds = $param["FieldTagIds"];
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
