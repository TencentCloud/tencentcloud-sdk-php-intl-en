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
 * ModifyShareQuota request structure.
 *
 * @method array getModuleList() Obtain Editable items of the shared account for each billing module. At least one item is required, and duplicate items for the same module are not allowed.
 * @method void setModuleList(array $ModuleList) Set Editable items of the shared account for each billing module. At least one item is required, and duplicate items for the same module are not allowed.
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 */
class ModifyShareQuotaRequest extends AbstractModel
{
    /**
     * @var array Editable items of the shared account for each billing module. At least one item is required, and duplicate items for the same module are not allowed.
     */
    public $ModuleList;

    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @param array $ModuleList Editable items of the shared account for each billing module. At least one item is required, and duplicate items for the same module are not allowed.
     * @param array $MemberId <p>Member id of the group account.</p>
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
        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = [];
            foreach ($param["ModuleList"] as $key => $value){
                $obj = new ModifyShareQuotaModule();
                $obj->deserialize($value);
                array_push($this->ModuleList, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
