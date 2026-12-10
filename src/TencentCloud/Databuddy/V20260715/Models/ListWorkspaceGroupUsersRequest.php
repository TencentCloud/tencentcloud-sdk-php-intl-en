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
 * ListWorkspaceGroupUsers request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace id</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace id</p>
 * @method string getGroupId() Obtain <p>User group ID, which can be obtained through the ListWorkspaceGroups API</p>
 * @method void setGroupId(string $GroupId) Set <p>User group ID, which can be obtained through the ListWorkspaceGroups API</p>
 * @method string getNameKeywords() Obtain <p>Keyword, supports fuzzy search by username</p>
 * @method void setNameKeywords(string $NameKeywords) Set <p>Keyword, supports fuzzy search by username</p>
 * @method array getUserUins() Obtain <p>List of user UINs, exact filtering by UIN</p>
 * @method void setUserUins(array $UserUins) Set <p>List of user UINs, exact filtering by UIN</p>
 * @method array getOrderBys() Obtain <p>&quot;OrderBys&quot;: [{&quot;Name&quot;: &quot;CreateTime&quot;, &quot;Direction&quot;: &quot;DESC&quot; }]</p>
 * @method void setOrderBys(array $OrderBys) Set <p>&quot;OrderBys&quot;: [{&quot;Name&quot;: &quot;CreateTime&quot;, &quot;Direction&quot;: &quot;DESC&quot; }]</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Default value: 1</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Default value: 1</p>
 * @method integer getPageSize() Obtain <p>Number of entries per page</p><p>Value range: [1, 100]</p><p>Default value: 10</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of entries per page</p><p>Value range: [1, 100]</p><p>Default value: 10</p>
 */
class ListWorkspaceGroupUsersRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace id</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>User group ID, which can be obtained through the ListWorkspaceGroups API</p>
     */
    public $GroupId;

    /**
     * @var string <p>Keyword, supports fuzzy search by username</p>
     */
    public $NameKeywords;

    /**
     * @var array <p>List of user UINs, exact filtering by UIN</p>
     */
    public $UserUins;

    /**
     * @var array <p>&quot;OrderBys&quot;: [{&quot;Name&quot;: &quot;CreateTime&quot;, &quot;Direction&quot;: &quot;DESC&quot; }]</p>
     */
    public $OrderBys;

    /**
     * @var integer <p>Page number, starting from 1. Default value: 1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of entries per page</p><p>Value range: [1, 100]</p><p>Default value: 10</p>
     */
    public $PageSize;

    /**
     * @param string $WorkspaceId <p>Workspace id</p>
     * @param string $GroupId <p>User group ID, which can be obtained through the ListWorkspaceGroups API</p>
     * @param string $NameKeywords <p>Keyword, supports fuzzy search by username</p>
     * @param array $UserUins <p>List of user UINs, exact filtering by UIN</p>
     * @param array $OrderBys <p>&quot;OrderBys&quot;: [{&quot;Name&quot;: &quot;CreateTime&quot;, &quot;Direction&quot;: &quot;DESC&quot; }]</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Default value: 1</p>
     * @param integer $PageSize <p>Number of entries per page</p><p>Value range: [1, 100]</p><p>Default value: 10</p>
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

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("NameKeywords",$param) and $param["NameKeywords"] !== null) {
            $this->NameKeywords = $param["NameKeywords"];
        }

        if (array_key_exists("UserUins",$param) and $param["UserUins"] !== null) {
            $this->UserUins = $param["UserUins"];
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
    }
}
