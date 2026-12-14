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
 * ListAnalysisSpaces request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
 * @method integer getSpaceType() Obtain <p>Filter by analysis space type. Valid values: 1 (regular space, default) and 2 (temporary analysis space). null or 0 is treated as 1.</p>
 * @method void setSpaceType(integer $SpaceType) Set <p>Filter by analysis space type. Valid values: 1 (regular space, default) and 2 (temporary analysis space). null or 0 is treated as 1.</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. If not specified, the default value is 1. If explicitly specified, the value must be greater than or equal to 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. If not specified, the default value is 1. If explicitly specified, the value must be greater than or equal to 1.</p>
 * @method integer getPageSize() Obtain <p>Number of items per page. If not specified, the default value is 10. If explicitly specified, the value must be between 10 and 200.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page. If not specified, the default value is 10. If explicitly specified, the value must be between 10 and 200.</p>
 * @method string getKeyword() Obtain <p>Name keyword.</p>
 * @method void setKeyword(string $Keyword) Set <p>Name keyword.</p>
 * @method array getAnalysisSpaceIds() Obtain <p>List of analysis space IDs, which can be obtained through the ListAnalysisSpaces API.</p>
 * @method void setAnalysisSpaceIds(array $AnalysisSpaceIds) Set <p>List of analysis space IDs, which can be obtained through the ListAnalysisSpaces API.</p>
 * @method integer getStartUpdateTime() Obtain <p>Start update time, in milliseconds timestamp.</p>
 * @method void setStartUpdateTime(integer $StartUpdateTime) Set <p>Start update time, in milliseconds timestamp.</p>
 */
class ListAnalysisSpacesRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Filter by analysis space type. Valid values: 1 (regular space, default) and 2 (temporary analysis space). null or 0 is treated as 1.</p>
     */
    public $SpaceType;

    /**
     * @var integer <p>Page number, starting from 1. If not specified, the default value is 1. If explicitly specified, the value must be greater than or equal to 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page. If not specified, the default value is 10. If explicitly specified, the value must be between 10 and 200.</p>
     */
    public $PageSize;

    /**
     * @var string <p>Name keyword.</p>
     */
    public $Keyword;

    /**
     * @var array <p>List of analysis space IDs, which can be obtained through the ListAnalysisSpaces API.</p>
     */
    public $AnalysisSpaceIds;

    /**
     * @var integer <p>Start update time, in milliseconds timestamp.</p>
     */
    public $StartUpdateTime;

    /**
     * @param string $WorkspaceId <p>Workspace ID, which can be obtained from the current DataBuddy workspace context.</p>
     * @param integer $SpaceType <p>Filter by analysis space type. Valid values: 1 (regular space, default) and 2 (temporary analysis space). null or 0 is treated as 1.</p>
     * @param integer $PageNumber <p>Page number, starting from 1. If not specified, the default value is 1. If explicitly specified, the value must be greater than or equal to 1.</p>
     * @param integer $PageSize <p>Number of items per page. If not specified, the default value is 10. If explicitly specified, the value must be between 10 and 200.</p>
     * @param string $Keyword <p>Name keyword.</p>
     * @param array $AnalysisSpaceIds <p>List of analysis space IDs, which can be obtained through the ListAnalysisSpaces API.</p>
     * @param integer $StartUpdateTime <p>Start update time, in milliseconds timestamp.</p>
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

        if (array_key_exists("SpaceType",$param) and $param["SpaceType"] !== null) {
            $this->SpaceType = $param["SpaceType"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("AnalysisSpaceIds",$param) and $param["AnalysisSpaceIds"] !== null) {
            $this->AnalysisSpaceIds = $param["AnalysisSpaceIds"];
        }

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }
    }
}
