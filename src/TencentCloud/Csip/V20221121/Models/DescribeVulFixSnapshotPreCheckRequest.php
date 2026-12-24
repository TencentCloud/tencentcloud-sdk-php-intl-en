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
 * DescribeVulFixSnapshotPreCheck request structure.
 *
 * @method array getFixItems() Obtain <p>List of items to fix, used to determine the actual host range selected this time.<br>Input limit: Up to 100 items, with a total of no more than 5000 instances.</p>
 * @method void setFixItems(array $FixItems) Set <p>List of items to fix, used to determine the actual host range selected this time.<br>Input limit: Up to 100 items, with a total of no more than 5000 instances.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 */
class DescribeVulFixSnapshotPreCheckRequest extends AbstractModel
{
    /**
     * @var array <p>List of items to fix, used to determine the actual host range selected this time.<br>Input limit: Up to 100 items, with a total of no more than 5000 instances.</p>
     */
    public $FixItems;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @param array $FixItems <p>List of items to fix, used to determine the actual host range selected this time.<br>Input limit: Up to 100 items, with a total of no more than 5000 instances.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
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
        if (array_key_exists("FixItems",$param) and $param["FixItems"] !== null) {
            $this->FixItems = [];
            foreach ($param["FixItems"] as $key => $value){
                $obj = new VulFixItem();
                $obj->deserialize($value);
                array_push($this->FixItems, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
