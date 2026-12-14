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
 * Response to storage location modification.
 *
 * @method LocationInfo getLocation() Obtain Details of the modified storage location.
 * @method void setLocation(LocationInfo $Location) Set Details of the modified storage location.
 * @method CosEventSubscription getFileEventSubscription() Obtain COS file event subscription details (empty if not subscribed).
 * @method void setFileEventSubscription(CosEventSubscription $FileEventSubscription) Set COS file event subscription details (empty if not subscribed).
 */
class UpdateLocationRsp extends AbstractModel
{
    /**
     * @var LocationInfo Details of the modified storage location.
     */
    public $Location;

    /**
     * @var CosEventSubscription COS file event subscription details (empty if not subscribed).
     */
    public $FileEventSubscription;

    /**
     * @param LocationInfo $Location Details of the modified storage location.
     * @param CosEventSubscription $FileEventSubscription COS file event subscription details (empty if not subscribed).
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
        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = new LocationInfo();
            $this->Location->deserialize($param["Location"]);
        }

        if (array_key_exists("FileEventSubscription",$param) and $param["FileEventSubscription"] !== null) {
            $this->FileEventSubscription = new CosEventSubscription();
            $this->FileEventSubscription->deserialize($param["FileEventSubscription"]);
        }
    }
}
