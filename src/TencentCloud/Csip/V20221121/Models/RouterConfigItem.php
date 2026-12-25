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
 * CKafka routing configuration grouped by access method
 *
 * @method integer getAccessMethod() Obtain Access method for CKafka
Enumeration values:
1: Access via public domain name
2: Support environment access
4: VPC internal routing integration
 * @method void setAccessMethod(integer $AccessMethod) Set Access method for CKafka
Enumeration values:
1: Access via public domain name
2: Support environment access
4: VPC internal routing integration
 * @method array getVipList() Obtain List of CKafka access addresses corresponding to the access method.
 * @method void setVipList(array $VipList) Set List of CKafka access addresses corresponding to the access method.
 */
class RouterConfigItem extends AbstractModel
{
    /**
     * @var integer Access method for CKafka
Enumeration values:
1: Access via public domain name
2: Support environment access
4: VPC internal routing integration
     */
    public $AccessMethod;

    /**
     * @var array List of CKafka access addresses corresponding to the access method.
     */
    public $VipList;

    /**
     * @param integer $AccessMethod Access method for CKafka
Enumeration values:
1: Access via public domain name
2: Support environment access
4: VPC internal routing integration
     * @param array $VipList List of CKafka access addresses corresponding to the access method.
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
        if (array_key_exists("AccessMethod",$param) and $param["AccessMethod"] !== null) {
            $this->AccessMethod = $param["AccessMethod"];
        }

        if (array_key_exists("VipList",$param) and $param["VipList"] !== null) {
            $this->VipList = [];
            foreach ($param["VipList"] as $key => $value){
                $obj = new VipConfigItem();
                $obj->deserialize($value);
                array_push($this->VipList, $obj);
            }
        }
    }
}
