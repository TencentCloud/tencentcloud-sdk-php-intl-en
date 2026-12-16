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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeClusterDatabases request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method array getFuzzyDBNames() Obtain <p>DB name (fuzzy match supported).</p>
 * @method void setFuzzyDBNames(array $FuzzyDBNames) Set <p>DB name (fuzzy match supported).</p>
 * @method integer getOffset() Obtain <p>Pagination offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset.</p>
 * @method integer getLimit() Obtain <p>Pagination limit.</p>
 * @method void setLimit(integer $Limit) Set <p>Pagination limit.</p>
 */
class DescribeClusterDatabasesRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var array <p>DB name (fuzzy match supported).</p>
     */
    public $FuzzyDBNames;

    /**
     * @var integer <p>Pagination offset.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Pagination limit.</p>
     */
    public $Limit;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param array $FuzzyDBNames <p>DB name (fuzzy match supported).</p>
     * @param integer $Offset <p>Pagination offset.</p>
     * @param integer $Limit <p>Pagination limit.</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("FuzzyDBNames",$param) and $param["FuzzyDBNames"] !== null) {
            $this->FuzzyDBNames = $param["FuzzyDBNames"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
