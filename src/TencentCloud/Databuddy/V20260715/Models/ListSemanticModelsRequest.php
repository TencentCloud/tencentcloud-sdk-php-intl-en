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
 * ListSemanticModels request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method array getIdList() Obtain <p>List of model IDs. You can get the model IDs through the ListSemanticModels API.</p>
 * @method void setIdList(array $IdList) Set <p>List of model IDs. You can get the model IDs through the ListSemanticModels API.</p>
 * @method string getKeyWord() Obtain <p>[Deprecated. Use Keyword instead.] Retained for compatibility with existing callers. If both this parameter and Keyword are passed in, Keyword takes precedence.</p><p>Keyword</p>
 * @method void setKeyWord(string $KeyWord) Set <p>[Deprecated. Use Keyword instead.] Retained for compatibility with existing callers. If both this parameter and Keyword are passed in, Keyword takes precedence.</p><p>Keyword</p>
 * @method string getKeyword() Obtain <p>Keyword</p><p>Standard spelling, which replaces KeyWord. If both this field and KeyWord are passed in, this field takes precedence.</p>
 * @method void setKeyword(string $Keyword) Set <p>Keyword</p><p>Standard spelling, which replaces KeyWord. If both this field and KeyWord are passed in, this field takes precedence.</p>
 * @method array getOwnerList() Obtain <p>List of owners</p>
 * @method void setOwnerList(array $OwnerList) Set <p>List of owners</p>
 * @method array getUpdateUserList() Obtain <p>List of updaters</p>
 * @method void setUpdateUserList(array $UpdateUserList) Set <p>List of updaters</p>
 * @method string getStartUpdateTime() Obtain <p>Update start time</p>
 * @method void setStartUpdateTime(string $StartUpdateTime) Set <p>Update start time</p>
 * @method string getEndUpdateTime() Obtain <p>Update end time</p>
 * @method void setEndUpdateTime(string $EndUpdateTime) Set <p>Update end time</p>
 * @method array getMetadataStatusList() Obtain <p>List of metadata statuses</p>
 * @method void setMetadataStatusList(array $MetadataStatusList) Set <p>List of metadata statuses</p>
 * @method string getOrderByUpdateTime() Obtain <p>Sorting method.</p>
 * @method void setOrderByUpdateTime(string $OrderByUpdateTime) Set <p>Sorting method.</p>
 * @method integer getPageNumber() Obtain <p>Page number</p><p>Page number, starting from 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number</p><p>Page number, starting from 1.</p>
 * @method integer getPageSize() Obtain <p>Page size</p><p>Number of entries returned per page. Value range: [10, 200]. Default value: 10.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Page size</p><p>Number of entries returned per page. Value range: [10, 200]. Default value: 10.</p>
 * @method string getDatasourceId() Obtain <p>Filter by data source ID, associated with t_source.datasource_id (not passed in = not filtered). You can obtain it through the ListConnections API.</p>
 * @method void setDatasourceId(string $DatasourceId) Set <p>Filter by data source ID, associated with t_source.datasource_id (not passed in = not filtered). You can obtain it through the ListConnections API.</p>
 * @method boolean getFilterNullDatasource() Obtain <p>Filters semantic models that are not associated with any data source (takes effect when DatasourceId is empty and FilterNullDatasource is true).</p>
 * @method void setFilterNullDatasource(boolean $FilterNullDatasource) Set <p>Filters semantic models that are not associated with any data source (takes effect when DatasourceId is empty and FilterNullDatasource is true).</p>
 * @method string getCatalogSource() Obtain <p>Filter by catalog source. Optional. Valid values: METALAKE / SETATS (invalid values will cause InvalidParameterValue). Filters by the table_type of the semantic model's main table (main_source_id corresponds to a row in t_source), consistent with the normalization rules of SemanticModelVO.CatalogSource: SETATS only matches models whose main table is not directly connected and whose table_type = 'SETATS'; METALAKE matches models whose main table is not directly connected and whose table_type is not 'SETATS' (including existing empty or dirty table_type as a fallback). Models with a directly connected main table / without a main table (including those whose main table is a logical view) do not match any CatalogSource filter value. Not passing this parameter or passing an empty string means no filtering is applied.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Filter by catalog source. Optional. Valid values: METALAKE / SETATS (invalid values will cause InvalidParameterValue). Filters by the table_type of the semantic model's main table (main_source_id corresponds to a row in t_source), consistent with the normalization rules of SemanticModelVO.CatalogSource: SETATS only matches models whose main table is not directly connected and whose table_type = 'SETATS'; METALAKE matches models whose main table is not directly connected and whose table_type is not 'SETATS' (including existing empty or dirty table_type as a fallback). Models with a directly connected main table / without a main table (including those whose main table is a logical view) do not match any CatalogSource filter value. Not passing this parameter or passing an empty string means no filtering is applied.</p>
 * @method boolean getOrphanOnly() Obtain <p>Filters only semantic models that are not associated with any business domain. Default value: false. The model tags do not match any active business domain tags. When set to true, DomainIdList is ignored (the two are mutually exclusive).</p>
 * @method void setOrphanOnly(boolean $OrphanOnly) Set <p>Filters only semantic models that are not associated with any business domain. Default value: false. The model tags do not match any active business domain tags. When set to true, DomainIdList is ignored (the two are mutually exclusive).</p>
 * @method array getDomainIdList() Obtain <p>List of business domain IDs, used to filter by business domain. After being passed in, the system uses the tags associated with the business domains to look up the matching set of semantic model IDs, and then queries the union of this set and the input IdList. Business domain IDs can be obtained through the ListOntologyDomains API of the wedata cloud API.</p>
 * @method void setDomainIdList(array $DomainIdList) Set <p>List of business domain IDs, used to filter by business domain. After being passed in, the system uses the tags associated with the business domains to look up the matching set of semantic model IDs, and then queries the union of this set and the input IdList. Business domain IDs can be obtained through the ListOntologyDomains API of the wedata cloud API.</p>
 * @method array getOrderBys() Obtain <p>List of multi-field sorting parameters. The order of the array indicates the sorting priority. The same Name cannot be repeated. Currently, Name only supports UpdateTime - sorting by update time. Valid values for Direction: Asc - ascending order, Desc - descending order. If both OrderBys and OrderByUpdateTime are passed in, OrderBys takes precedence.</p>
 * @method void setOrderBys(array $OrderBys) Set <p>List of multi-field sorting parameters. The order of the array indicates the sorting priority. The same Name cannot be repeated. Currently, Name only supports UpdateTime - sorting by update time. Valid values for Direction: Asc - ascending order, Desc - descending order. If both OrderBys and OrderByUpdateTime are passed in, OrderBys takes precedence.</p>
 */
class ListSemanticModelsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of model IDs. You can get the model IDs through the ListSemanticModels API.</p>
     */
    public $IdList;

    /**
     * @var string <p>[Deprecated. Use Keyword instead.] Retained for compatibility with existing callers. If both this parameter and Keyword are passed in, Keyword takes precedence.</p><p>Keyword</p>
     */
    public $KeyWord;

    /**
     * @var string <p>Keyword</p><p>Standard spelling, which replaces KeyWord. If both this field and KeyWord are passed in, this field takes precedence.</p>
     */
    public $Keyword;

    /**
     * @var array <p>List of owners</p>
     */
    public $OwnerList;

    /**
     * @var array <p>List of updaters</p>
     */
    public $UpdateUserList;

    /**
     * @var string <p>Update start time</p>
     */
    public $StartUpdateTime;

    /**
     * @var string <p>Update end time</p>
     */
    public $EndUpdateTime;

    /**
     * @var array <p>List of metadata statuses</p>
     */
    public $MetadataStatusList;

    /**
     * @var string <p>Sorting method.</p>
     */
    public $OrderByUpdateTime;

    /**
     * @var integer <p>Page number</p><p>Page number, starting from 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Page size</p><p>Number of entries returned per page. Value range: [10, 200]. Default value: 10.</p>
     */
    public $PageSize;

    /**
     * @var string <p>Filter by data source ID, associated with t_source.datasource_id (not passed in = not filtered). You can obtain it through the ListConnections API.</p>
     */
    public $DatasourceId;

    /**
     * @var boolean <p>Filters semantic models that are not associated with any data source (takes effect when DatasourceId is empty and FilterNullDatasource is true).</p>
     */
    public $FilterNullDatasource;

    /**
     * @var string <p>Filter by catalog source. Optional. Valid values: METALAKE / SETATS (invalid values will cause InvalidParameterValue). Filters by the table_type of the semantic model's main table (main_source_id corresponds to a row in t_source), consistent with the normalization rules of SemanticModelVO.CatalogSource: SETATS only matches models whose main table is not directly connected and whose table_type = 'SETATS'; METALAKE matches models whose main table is not directly connected and whose table_type is not 'SETATS' (including existing empty or dirty table_type as a fallback). Models with a directly connected main table / without a main table (including those whose main table is a logical view) do not match any CatalogSource filter value. Not passing this parameter or passing an empty string means no filtering is applied.</p>
     */
    public $CatalogSource;

    /**
     * @var boolean <p>Filters only semantic models that are not associated with any business domain. Default value: false. The model tags do not match any active business domain tags. When set to true, DomainIdList is ignored (the two are mutually exclusive).</p>
     */
    public $OrphanOnly;

    /**
     * @var array <p>List of business domain IDs, used to filter by business domain. After being passed in, the system uses the tags associated with the business domains to look up the matching set of semantic model IDs, and then queries the union of this set and the input IdList. Business domain IDs can be obtained through the ListOntologyDomains API of the wedata cloud API.</p>
     */
    public $DomainIdList;

    /**
     * @var array <p>List of multi-field sorting parameters. The order of the array indicates the sorting priority. The same Name cannot be repeated. Currently, Name only supports UpdateTime - sorting by update time. Valid values for Direction: Asc - ascending order, Desc - descending order. If both OrderBys and OrderByUpdateTime are passed in, OrderBys takes precedence.</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param array $IdList <p>List of model IDs. You can get the model IDs through the ListSemanticModels API.</p>
     * @param string $KeyWord <p>[Deprecated. Use Keyword instead.] Retained for compatibility with existing callers. If both this parameter and Keyword are passed in, Keyword takes precedence.</p><p>Keyword</p>
     * @param string $Keyword <p>Keyword</p><p>Standard spelling, which replaces KeyWord. If both this field and KeyWord are passed in, this field takes precedence.</p>
     * @param array $OwnerList <p>List of owners</p>
     * @param array $UpdateUserList <p>List of updaters</p>
     * @param string $StartUpdateTime <p>Update start time</p>
     * @param string $EndUpdateTime <p>Update end time</p>
     * @param array $MetadataStatusList <p>List of metadata statuses</p>
     * @param string $OrderByUpdateTime <p>Sorting method.</p>
     * @param integer $PageNumber <p>Page number</p><p>Page number, starting from 1.</p>
     * @param integer $PageSize <p>Page size</p><p>Number of entries returned per page. Value range: [10, 200]. Default value: 10.</p>
     * @param string $DatasourceId <p>Filter by data source ID, associated with t_source.datasource_id (not passed in = not filtered). You can obtain it through the ListConnections API.</p>
     * @param boolean $FilterNullDatasource <p>Filters semantic models that are not associated with any data source (takes effect when DatasourceId is empty and FilterNullDatasource is true).</p>
     * @param string $CatalogSource <p>Filter by catalog source. Optional. Valid values: METALAKE / SETATS (invalid values will cause InvalidParameterValue). Filters by the table_type of the semantic model's main table (main_source_id corresponds to a row in t_source), consistent with the normalization rules of SemanticModelVO.CatalogSource: SETATS only matches models whose main table is not directly connected and whose table_type = 'SETATS'; METALAKE matches models whose main table is not directly connected and whose table_type is not 'SETATS' (including existing empty or dirty table_type as a fallback). Models with a directly connected main table / without a main table (including those whose main table is a logical view) do not match any CatalogSource filter value. Not passing this parameter or passing an empty string means no filtering is applied.</p>
     * @param boolean $OrphanOnly <p>Filters only semantic models that are not associated with any business domain. Default value: false. The model tags do not match any active business domain tags. When set to true, DomainIdList is ignored (the two are mutually exclusive).</p>
     * @param array $DomainIdList <p>List of business domain IDs, used to filter by business domain. After being passed in, the system uses the tags associated with the business domains to look up the matching set of semantic model IDs, and then queries the union of this set and the input IdList. Business domain IDs can be obtained through the ListOntologyDomains API of the wedata cloud API.</p>
     * @param array $OrderBys <p>List of multi-field sorting parameters. The order of the array indicates the sorting priority. The same Name cannot be repeated. Currently, Name only supports UpdateTime - sorting by update time. Valid values for Direction: Asc - ascending order, Desc - descending order. If both OrderBys and OrderByUpdateTime are passed in, OrderBys takes precedence.</p>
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

        if (array_key_exists("IdList",$param) and $param["IdList"] !== null) {
            $this->IdList = $param["IdList"];
        }

        if (array_key_exists("KeyWord",$param) and $param["KeyWord"] !== null) {
            $this->KeyWord = $param["KeyWord"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("OwnerList",$param) and $param["OwnerList"] !== null) {
            $this->OwnerList = $param["OwnerList"];
        }

        if (array_key_exists("UpdateUserList",$param) and $param["UpdateUserList"] !== null) {
            $this->UpdateUserList = $param["UpdateUserList"];
        }

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }

        if (array_key_exists("EndUpdateTime",$param) and $param["EndUpdateTime"] !== null) {
            $this->EndUpdateTime = $param["EndUpdateTime"];
        }

        if (array_key_exists("MetadataStatusList",$param) and $param["MetadataStatusList"] !== null) {
            $this->MetadataStatusList = $param["MetadataStatusList"];
        }

        if (array_key_exists("OrderByUpdateTime",$param) and $param["OrderByUpdateTime"] !== null) {
            $this->OrderByUpdateTime = $param["OrderByUpdateTime"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("FilterNullDatasource",$param) and $param["FilterNullDatasource"] !== null) {
            $this->FilterNullDatasource = $param["FilterNullDatasource"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("OrphanOnly",$param) and $param["OrphanOnly"] !== null) {
            $this->OrphanOnly = $param["OrphanOnly"];
        }

        if (array_key_exists("DomainIdList",$param) and $param["DomainIdList"] !== null) {
            $this->DomainIdList = $param["DomainIdList"];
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
