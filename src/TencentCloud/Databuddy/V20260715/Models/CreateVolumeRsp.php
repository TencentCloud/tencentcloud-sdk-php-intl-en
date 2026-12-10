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
 * Returned data of model creation.
 *
 * @method Volume getVolume() Obtain Data volume information.
 * @method void setVolume(Volume $Volume) Set Data volume information.
 */
class CreateVolumeRsp extends AbstractModel
{
    /**
     * @var Volume Data volume information.
     */
    public $Volume;

    /**
     * @param Volume $Volume Data volume information.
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
        if (array_key_exists("Volume",$param) and $param["Volume"] !== null) {
            $this->Volume = new Volume();
            $this->Volume->deserialize($param["Volume"]);
        }
    }
}
