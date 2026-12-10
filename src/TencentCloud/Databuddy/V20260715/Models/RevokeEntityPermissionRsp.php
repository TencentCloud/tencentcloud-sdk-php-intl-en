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
 * Recycle entity permission response
 *
 * @method boolean getAllSuccess() Obtain Indicates whether all permissions are recycled successfully.
 * @method void setAllSuccess(boolean $AllSuccess) Set Indicates whether all permissions are recycled successfully.
 * @method array getFailedItems() Obtain Items failed to be recycled.
 * @method void setFailedItems(array $FailedItems) Set Items failed to be recycled.
 */
class RevokeEntityPermissionRsp extends AbstractModel
{
    /**
     * @var boolean Indicates whether all permissions are recycled successfully.
     */
    public $AllSuccess;

    /**
     * @var array Items failed to be recycled.
     */
    public $FailedItems;

    /**
     * @param boolean $AllSuccess Indicates whether all permissions are recycled successfully.
     * @param array $FailedItems Items failed to be recycled.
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
        if (array_key_exists("AllSuccess",$param) and $param["AllSuccess"] !== null) {
            $this->AllSuccess = $param["AllSuccess"];
        }

        if (array_key_exists("FailedItems",$param) and $param["FailedItems"] !== null) {
            $this->FailedItems = [];
            foreach ($param["FailedItems"] as $key => $value){
                $obj = new PermissionFailItem();
                $obj->deserialize($value);
                array_push($this->FailedItems, $obj);
            }
        }
    }
}
