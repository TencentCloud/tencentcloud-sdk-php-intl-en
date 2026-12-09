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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeWorkspaces request structure.
 *
 * @method array getSpaceIds() Obtain <p>List of cluster IDs. This parameter can be used to specify the list of clusters to query.<br>If this parameter is not specified, information of clusters within the Limit quantity is returned.</p>
 * @method void setSpaceIds(array $SpaceIds) Set <p>List of cluster IDs. This parameter can be used to specify the list of clusters to query.<br>If this parameter is not specified, information of clusters within the Limit quantity is returned.</p>
 * @method integer getOffset() Obtain <p>Offset. Default value: 0. For more information about <code>Offset</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. Default value: 0. For more information about <code>Offset</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
 * @method integer getLimit() Obtain <p>Number of returned results. Default value: 20. Maximum value: 100. For more information about <code>Limit</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned results. Default value: 20. Maximum value: 100. For more information about <code>Limit</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
 * @method array getFilters() Obtain <ul>   <li>     <strong>zone</strong>     <p style="padding-left: 30px;">Filter by <strong>AZ</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-id</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>cvm-instance-id</strong>     <p style="padding-left: 30px;">Filter by <strong>CVM instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-state</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace status</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-name</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace alias</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-charge-type</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance billing mode</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-key</strong>     <p style="padding-left: 30px;">Filter by <strong>tag key</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-value</strong>     <p style="padding-left: 30px;">Filter by <strong>tag value</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li> </ul> <p style="padding-left: 30px;">The maximum number of <code>Filters</code> per request is 10, and the maximum number of <code>Filter.Values</code> is 5.</p>
 * @method void setFilters(array $Filters) Set <ul>   <li>     <strong>zone</strong>     <p style="padding-left: 30px;">Filter by <strong>AZ</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-id</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>cvm-instance-id</strong>     <p style="padding-left: 30px;">Filter by <strong>CVM instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-state</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace status</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-name</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace alias</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-charge-type</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance billing mode</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-key</strong>     <p style="padding-left: 30px;">Filter by <strong>tag key</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-value</strong>     <p style="padding-left: 30px;">Filter by <strong>tag value</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li> </ul> <p style="padding-left: 30px;">The maximum number of <code>Filters</code> per request is 10, and the maximum number of <code>Filter.Values</code> is 5.</p>
 */
class DescribeWorkspacesRequest extends AbstractModel
{
    /**
     * @var array <p>List of cluster IDs. This parameter can be used to specify the list of clusters to query.<br>If this parameter is not specified, information of clusters within the Limit quantity is returned.</p>
     */
    public $SpaceIds;

    /**
     * @var integer <p>Offset. Default value: 0. For more information about <code>Offset</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of returned results. Default value: 20. Maximum value: 100. For more information about <code>Limit</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
     */
    public $Limit;

    /**
     * @var array <ul>   <li>     <strong>zone</strong>     <p style="padding-left: 30px;">Filter by <strong>AZ</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-id</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>cvm-instance-id</strong>     <p style="padding-left: 30px;">Filter by <strong>CVM instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-state</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace status</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-name</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace alias</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-charge-type</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance billing mode</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-key</strong>     <p style="padding-left: 30px;">Filter by <strong>tag key</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-value</strong>     <p style="padding-left: 30px;">Filter by <strong>tag value</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li> </ul> <p style="padding-left: 30px;">The maximum number of <code>Filters</code> per request is 10, and the maximum number of <code>Filter.Values</code> is 5.</p>
     */
    public $Filters;

    /**
     * @param array $SpaceIds <p>List of cluster IDs. This parameter can be used to specify the list of clusters to query.<br>If this parameter is not specified, information of clusters within the Limit quantity is returned.</p>
     * @param integer $Offset <p>Offset. Default value: 0. For more information about <code>Offset</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
     * @param integer $Limit <p>Number of returned results. Default value: 20. Maximum value: 100. For more information about <code>Limit</code>, see the relevant section in API <a href="https://www.tencentcloud.com/document/api/213/15688?from_cn_redirect=1">Overview</a>.</p>
     * @param array $Filters <ul>   <li>     <strong>zone</strong>     <p style="padding-left: 30px;">Filter by <strong>AZ</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-id</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>cvm-instance-id</strong>     <p style="padding-left: 30px;">Filter by <strong>CVM instance ID</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-state</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace status</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-name</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace alias</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>space-charge-type</strong>     <p style="padding-left: 30px;">Filter by <strong>workspace instance billing mode</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-key</strong>     <p style="padding-left: 30px;">Filter by <strong>tag key</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li>     <li>     <strong>tag-value</strong>     <p style="padding-left: 30px;">Filter by <strong>tag value</strong>.</p>     <p style="padding-left: 30px;">Type: String</p>     <p style="padding-left: 30px;">Required: No</p></li> </ul> <p style="padding-left: 30px;">The maximum number of <code>Filters</code> per request is 10, and the maximum number of <code>Filter.Values</code> is 5.</p>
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
        if (array_key_exists("SpaceIds",$param) and $param["SpaceIds"] !== null) {
            $this->SpaceIds = $param["SpaceIds"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
