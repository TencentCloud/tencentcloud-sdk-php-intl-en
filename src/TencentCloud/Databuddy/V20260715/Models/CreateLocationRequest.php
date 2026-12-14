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
 * CreateLocation request structure.
 *
 * @method CosEventSubscription getFileEventSubscription() Obtain COS file event subscription configuration. Optional. If not set, no subscription is made (only effective for COS-type locations). If set, subscribe to COS bucket events delivered to CKafka before creating the Location. If creation fails, the subscription is automatically rolled back.
 * @method void setFileEventSubscription(CosEventSubscription $FileEventSubscription) Set COS file event subscription configuration. Optional. If not set, no subscription is made (only effective for COS-type locations). If set, subscribe to COS bucket events delivered to CKafka before creating the Location. If creation fails, the subscription is automatically rolled back.
 */
class CreateLocationRequest extends AbstractModel
{
    /**
     * @var CosEventSubscription COS file event subscription configuration. Optional. If not set, no subscription is made (only effective for COS-type locations). If set, subscribe to COS bucket events delivered to CKafka before creating the Location. If creation fails, the subscription is automatically rolled back.
     */
    public $FileEventSubscription;

    /**
     * @param CosEventSubscription $FileEventSubscription COS file event subscription configuration. Optional. If not set, no subscription is made (only effective for COS-type locations). If set, subscribe to COS bucket events delivered to CKafka before creating the Location. If creation fails, the subscription is automatically rolled back.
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
        if (array_key_exists("FileEventSubscription",$param) and $param["FileEventSubscription"] !== null) {
            $this->FileEventSubscription = new CosEventSubscription();
            $this->FileEventSubscription->deserialize($param["FileEventSubscription"]);
        }
    }
}
