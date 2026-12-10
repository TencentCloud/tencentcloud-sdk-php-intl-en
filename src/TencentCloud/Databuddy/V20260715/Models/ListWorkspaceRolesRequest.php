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
 * ListWorkspaceRoles request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method string getNameKeyword() Obtain <p>Keyword, supports fuzzy search by role name</p>
 * @method void setNameKeyword(string $NameKeyword) Set <p>Keyword, supports fuzzy search by role name</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Default value: 1</p><p>Default value: 1</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Default value: 1</p><p>Default value: 1</p>
 * @method integer getPageSize() Obtain <p>Page size. Default value: 10. The value range is [1,100]. If the value is out of range, it is automatically adjusted to the nearest boundary value.</p><p>Default value: 10</p>
 * @method void setPageSize(integer $PageSize) Set <p>Page size. Default value: 10. The value range is [1,100]. If the value is out of range, it is automatically adjusted to the nearest boundary value.</p><p>Default value: 10</p>
 */
class ListWorkspaceRolesRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Keyword, supports fuzzy search by role name</p>
     */
    public $NameKeyword;

    /**
     * @var integer <p>Page number, starting from 1. Default value: 1</p><p>Default value: 1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Page size. Default value: 10. The value range is [1,100]. If the value is out of range, it is automatically adjusted to the nearest boundary value.</p><p>Default value: 10</p>
     */
    public $PageSize;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param string $NameKeyword <p>Keyword, supports fuzzy search by role name</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Default value: 1</p><p>Default value: 1</p>
     * @param integer $PageSize <p>Page size. Default value: 10. The value range is [1,100]. If the value is out of range, it is automatically adjusted to the nearest boundary value.</p><p>Default value: 10</p>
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

        if (array_key_exists("NameKeyword",$param) and $param["NameKeyword"] !== null) {
            $this->NameKeyword = $param["NameKeyword"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
