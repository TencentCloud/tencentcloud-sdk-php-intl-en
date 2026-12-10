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
 * Failed permission operation items (aligned with platform_business.FailItem{UserEntityPermission + FailReason}).
 *
 * @method PermissionGrantItem getGrant() Obtain Failed authorization item.
 * @method void setGrant(PermissionGrantItem $Grant) Set Failed authorization item.
 * @method string getFailReason() Obtain Failure cause.
 * @method void setFailReason(string $FailReason) Set Failure cause.
 */
class PermissionFailItem extends AbstractModel
{
    /**
     * @var PermissionGrantItem Failed authorization item.
     */
    public $Grant;

    /**
     * @var string Failure cause.
     */
    public $FailReason;

    /**
     * @param PermissionGrantItem $Grant Failed authorization item.
     * @param string $FailReason Failure cause.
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
        if (array_key_exists("Grant",$param) and $param["Grant"] !== null) {
            $this->Grant = new PermissionGrantItem();
            $this->Grant->deserialize($param["Grant"]);
        }

        if (array_key_exists("FailReason",$param) and $param["FailReason"] !== null) {
            $this->FailReason = $param["FailReason"];
        }
    }
}
