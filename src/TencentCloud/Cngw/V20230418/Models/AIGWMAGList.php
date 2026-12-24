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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * List of model access groups.
 *
 * @method integer getTotalCount() Obtain <p>Total.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total.</p>
 * @method array getMagList() Obtain <p>MAG list.</p>
 * @method void setMagList(array $MagList) Set <p>MAG list.</p>
 */
class AIGWMAGList extends AbstractModel
{
    /**
     * @var integer <p>Total.</p>
     */
    public $TotalCount;

    /**
     * @var array <p>MAG list.</p>
     */
    public $MagList;

    /**
     * @param integer $TotalCount <p>Total.</p>
     * @param array $MagList <p>MAG list.</p>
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("MagList",$param) and $param["MagList"] !== null) {
            $this->MagList = [];
            foreach ($param["MagList"] as $key => $value){
                $obj = new AIGWMAGInfo();
                $obj->deserialize($value);
                array_push($this->MagList, $obj);
            }
        }
    }
}
