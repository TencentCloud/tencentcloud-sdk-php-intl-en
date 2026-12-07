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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeIncrementalMigrationStrategyInfos request structure.
 *
 * @method integer getSubAppId() Obtain <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method void setSubAppId(integer $SubAppId) Set <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method array getFilters() Obtain Filter criteria. The maximum of Filters.Values is `20`. If the length of Filters is `0`, there are no filter condition restrictions during queries. Detailed filter criteria: <li>BucketId<br>   Filter by [<strong>bucket id</strong>]<br>   Type: String<br>   Required: No<br></li><li>StrategyId<br>   Filter by [<strong>policy ID</strong>].<br>   Type: String<br>   Required: No</li>
 * @method void setFilters(array $Filters) Set Filter criteria. The maximum of Filters.Values is `20`. If the length of Filters is `0`, there are no filter condition restrictions during queries. Detailed filter criteria: <li>BucketId<br>   Filter by [<strong>bucket id</strong>]<br>   Type: String<br>   Required: No<br></li><li>StrategyId<br>   Filter by [<strong>policy ID</strong>].<br>   Type: String<br>   Required: No</li>
 * @method SortBy getSortBy() Obtain Sorting of returned results. Valid values of SortBy.Field: <li>UpdateTime: Creation time.</li>If left blank, the default value of SortBy.Field is `UpdateTime`, and the default value of SortBy.Order is `Desc`.
 * @method void setSortBy(SortBy $SortBy) Set Sorting of returned results. Valid values of SortBy.Field: <li>UpdateTime: Creation time.</li>If left blank, the default value of SortBy.Field is `UpdateTime`, and the default value of SortBy.Order is `Desc`.
 * @method integer getOffset() Obtain Starting offset amount for pagination return. Default value: `0`.
 * @method void setOffset(integer $Offset) Set Starting offset amount for pagination return. Default value: `0`.
 * @method integer getLimit() Obtain Number of records returned in pages. Default value is `20`. Maximum value is `100`.
 * @method void setLimit(integer $Limit) Set Number of records returned in pages. Default value is `20`. Maximum value is `100`.
 */
class DescribeIncrementalMigrationStrategyInfosRequest extends AbstractModel
{
    /**
     * @var integer <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     */
    public $SubAppId;

    /**
     * @var array Filter criteria. The maximum of Filters.Values is `20`. If the length of Filters is `0`, there are no filter condition restrictions during queries. Detailed filter criteria: <li>BucketId<br>   Filter by [<strong>bucket id</strong>]<br>   Type: String<br>   Required: No<br></li><li>StrategyId<br>   Filter by [<strong>policy ID</strong>].<br>   Type: String<br>   Required: No</li>
     */
    public $Filters;

    /**
     * @var SortBy Sorting of returned results. Valid values of SortBy.Field: <li>UpdateTime: Creation time.</li>If left blank, the default value of SortBy.Field is `UpdateTime`, and the default value of SortBy.Order is `Desc`.
     */
    public $SortBy;

    /**
     * @var integer Starting offset amount for pagination return. Default value: `0`.
     */
    public $Offset;

    /**
     * @var integer Number of records returned in pages. Default value is `20`. Maximum value is `100`.
     */
    public $Limit;

    /**
     * @param integer $SubAppId <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     * @param array $Filters Filter criteria. The maximum of Filters.Values is `20`. If the length of Filters is `0`, there are no filter condition restrictions during queries. Detailed filter criteria: <li>BucketId<br>   Filter by [<strong>bucket id</strong>]<br>   Type: String<br>   Required: No<br></li><li>StrategyId<br>   Filter by [<strong>policy ID</strong>].<br>   Type: String<br>   Required: No</li>
     * @param SortBy $SortBy Sorting of returned results. Valid values of SortBy.Field: <li>UpdateTime: Creation time.</li>If left blank, the default value of SortBy.Field is `UpdateTime`, and the default value of SortBy.Order is `Desc`.
     * @param integer $Offset Starting offset amount for pagination return. Default value: `0`.
     * @param integer $Limit Number of records returned in pages. Default value is `20`. Maximum value is `100`.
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("SortBy",$param) and $param["SortBy"] !== null) {
            $this->SortBy = new SortBy();
            $this->SortBy->deserialize($param["SortBy"]);
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
