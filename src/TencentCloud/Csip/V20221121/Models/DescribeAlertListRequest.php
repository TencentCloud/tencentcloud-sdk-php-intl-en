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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAlertList request structure.
 *
 * @method Filter getFilter() Obtain <p>Tag search filter.</p>
 * @method void setFilter(Filter $Filter) Set <p>Tag search filter.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getOperatedMemberId() Obtain Member ID of the Called Group Account
 * @method void setOperatedMemberId(array $OperatedMemberId) Set Member ID of the Called Group Account
 * @method integer getAssetType() Obtain <p>0: all by default; 1: asset ID; 2: domain.</p>
 * @method void setAssetType(integer $AssetType) Set <p>0: all by default; 1: asset ID; 2: domain.</p>
 */
class DescribeAlertListRequest extends AbstractModel
{
    /**
     * @var Filter <p>Tag search filter.</p>
     */
    public $Filter;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array Member ID of the Called Group Account
     */
    public $OperatedMemberId;

    /**
     * @var integer <p>0: all by default; 1: asset ID; 2: domain.</p>
     */
    public $AssetType;

    /**
     * @param Filter $Filter <p>Tag search filter.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $OperatedMemberId Member ID of the Called Group Account
     * @param integer $AssetType <p>0: all by default; 1: asset ID; 2: domain.</p>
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
        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new Filter();
            $this->Filter->deserialize($param["Filter"]);
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("OperatedMemberId",$param) and $param["OperatedMemberId"] !== null) {
            $this->OperatedMemberId = $param["OperatedMemberId"];
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }
    }
}
