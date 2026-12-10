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
 * ListWorkspaces request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Exact match by workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Exact match by workspace ID.</p>
 * @method string getWorkspaceKeyword() Obtain <p>Fuzzy match by workspace name.</p>
 * @method void setWorkspaceKeyword(string $WorkspaceKeyword) Set <p>Fuzzy match by workspace name.</p>
 * @method array getStatusList() Obtain <p>Filter by workspace status (multiple selection): 0=Unspecified 1=Creating 2=Failed to create 3=Running normally 4=Deleted</p>
 * @method void setStatusList(array $StatusList) Set <p>Filter by workspace status (multiple selection): 0=Unspecified 1=Creating 2=Failed to create 3=Running normally 4=Deleted</p>
 * @method array getOrderBys() Obtain <p>Sort by multiple fields, for example, [{Name: 'CreateTime', Direction: 'Desc'}]. If a single field is passed in, sorting is performed by that field. By default, sorting is performed by creation time in descending order.</p>
 * @method void setOrderBys(array $OrderBys) Set <p>Sort by multiple fields, for example, [{Name: 'CreateTime', Direction: 'Desc'}]. If a single field is passed in, sorting is performed by that field. By default, sorting is performed by creation time in descending order.</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Default value: 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Default value: 1.</p>
 * @method integer getPageSize() Obtain <p>Number of items per page. Default value: 10. Minimum value: 10. Maximum value: 100.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page. Default value: 10. Minimum value: 10. Maximum value: 100.</p>
 * @method array getWorkspaceRegion() Obtain <p>Filter by workspace region (multiple selection), for example, ap-guangzhou.</p>
 * @method void setWorkspaceRegion(array $WorkspaceRegion) Set <p>Filter by workspace region (multiple selection), for example, ap-guangzhou.</p>
 * @method array getCreator() Obtain <p>Filter by creator UIN (multiple selection).</p>
 * @method void setCreator(array $Creator) Set <p>Filter by creator UIN (multiple selection).</p>
 */
class ListWorkspacesRequest extends AbstractModel
{
    /**
     * @var string <p>Exact match by workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Fuzzy match by workspace name.</p>
     */
    public $WorkspaceKeyword;

    /**
     * @var array <p>Filter by workspace status (multiple selection): 0=Unspecified 1=Creating 2=Failed to create 3=Running normally 4=Deleted</p>
     */
    public $StatusList;

    /**
     * @var array <p>Sort by multiple fields, for example, [{Name: 'CreateTime', Direction: 'Desc'}]. If a single field is passed in, sorting is performed by that field. By default, sorting is performed by creation time in descending order.</p>
     */
    public $OrderBys;

    /**
     * @var integer <p>Page number, starting from 1. Default value: 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page. Default value: 10. Minimum value: 10. Maximum value: 100.</p>
     */
    public $PageSize;

    /**
     * @var array <p>Filter by workspace region (multiple selection), for example, ap-guangzhou.</p>
     */
    public $WorkspaceRegion;

    /**
     * @var array <p>Filter by creator UIN (multiple selection).</p>
     */
    public $Creator;

    /**
     * @param string $WorkspaceId <p>Exact match by workspace ID.</p>
     * @param string $WorkspaceKeyword <p>Fuzzy match by workspace name.</p>
     * @param array $StatusList <p>Filter by workspace status (multiple selection): 0=Unspecified 1=Creating 2=Failed to create 3=Running normally 4=Deleted</p>
     * @param array $OrderBys <p>Sort by multiple fields, for example, [{Name: 'CreateTime', Direction: 'Desc'}]. If a single field is passed in, sorting is performed by that field. By default, sorting is performed by creation time in descending order.</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Default value: 1.</p>
     * @param integer $PageSize <p>Number of items per page. Default value: 10. Minimum value: 10. Maximum value: 100.</p>
     * @param array $WorkspaceRegion <p>Filter by workspace region (multiple selection), for example, ap-guangzhou.</p>
     * @param array $Creator <p>Filter by creator UIN (multiple selection).</p>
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

        if (array_key_exists("WorkspaceKeyword",$param) and $param["WorkspaceKeyword"] !== null) {
            $this->WorkspaceKeyword = $param["WorkspaceKeyword"];
        }

        if (array_key_exists("StatusList",$param) and $param["StatusList"] !== null) {
            $this->StatusList = $param["StatusList"];
        }

        if (array_key_exists("OrderBys",$param) and $param["OrderBys"] !== null) {
            $this->OrderBys = [];
            foreach ($param["OrderBys"] as $key => $value){
                $obj = new OrderBy();
                $obj->deserialize($value);
                array_push($this->OrderBys, $obj);
            }
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("WorkspaceRegion",$param) and $param["WorkspaceRegion"] !== null) {
            $this->WorkspaceRegion = $param["WorkspaceRegion"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }
    }
}
