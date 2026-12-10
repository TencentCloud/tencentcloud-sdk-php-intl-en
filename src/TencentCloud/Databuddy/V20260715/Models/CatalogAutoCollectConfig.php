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
 * Automatic metadata collection configuration after a direct-connect directory is created.
 *
 * @method string getResourceGroupId() Obtain Compute resource ID. Required. After the directory is stored, the collection orchestration verifies the resource, and the collection process verifies resource availability and network.
 * @method void setResourceGroupId(string $ResourceGroupId) Set Compute resource ID. Required. After the directory is stored, the collection orchestration verifies the resource, and the collection process verifies resource availability and network.
 * @method MetaCollectTriggerConfig getTriggerConfig() Obtain Collection scheduling configuration. Required. Reuses the existing MetaCollectTriggerConfig. After the directory is stored, the existing collection process verifies it.
 * @method void setTriggerConfig(MetaCollectTriggerConfig $TriggerConfig) Set Collection scheduling configuration. Required. Reuses the existing MetaCollectTriggerConfig. After the directory is stored, the existing collection process verifies it.
 */
class CatalogAutoCollectConfig extends AbstractModel
{
    /**
     * @var string Compute resource ID. Required. After the directory is stored, the collection orchestration verifies the resource, and the collection process verifies resource availability and network.
     */
    public $ResourceGroupId;

    /**
     * @var MetaCollectTriggerConfig Collection scheduling configuration. Required. Reuses the existing MetaCollectTriggerConfig. After the directory is stored, the existing collection process verifies it.
     */
    public $TriggerConfig;

    /**
     * @param string $ResourceGroupId Compute resource ID. Required. After the directory is stored, the collection orchestration verifies the resource, and the collection process verifies resource availability and network.
     * @param MetaCollectTriggerConfig $TriggerConfig Collection scheduling configuration. Required. Reuses the existing MetaCollectTriggerConfig. After the directory is stored, the existing collection process verifies it.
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
        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("TriggerConfig",$param) and $param["TriggerConfig"] !== null) {
            $this->TriggerConfig = new MetaCollectTriggerConfig();
            $this->TriggerConfig->deserialize($param["TriggerConfig"]);
        }
    }
}
