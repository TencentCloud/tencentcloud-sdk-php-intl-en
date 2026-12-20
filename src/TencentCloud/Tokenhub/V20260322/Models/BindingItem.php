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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Bind a resource item
 *
 * @method string getResourceId() Obtain <p>Resource ID (model ID or service ID).</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID (model ID or service ID).</p>
 * @method string getResourceType() Obtain <p>Resource type. Value: endpoint (inference service), model. It is recommended to bind endpoint. Binding model is about to go offline. API keys already bound to model are still usable, but the console will not show the model bound list.</p><p>Enumeration values:</p><ul><li>endpoint: bind to endpoint (default inference service or custom inference service)</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type. Value: endpoint (inference service), model. It is recommended to bind endpoint. Binding model is about to go offline. API keys already bound to model are still usable, but the console will not show the model bound list.</p><p>Enumeration values:</p><ul><li>endpoint: bind to endpoint (default inference service or custom inference service)</li></ul>
 * @method string getStatus() Obtain <p>Resource status</p>
 * @method void setStatus(string $Status) Set <p>Resource status</p>
 */
class BindingItem extends AbstractModel
{
    /**
     * @var string <p>Resource ID (model ID or service ID).</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Resource type. Value: endpoint (inference service), model. It is recommended to bind endpoint. Binding model is about to go offline. API keys already bound to model are still usable, but the console will not show the model bound list.</p><p>Enumeration values:</p><ul><li>endpoint: bind to endpoint (default inference service or custom inference service)</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>Resource status</p>
     */
    public $Status;

    /**
     * @param string $ResourceId <p>Resource ID (model ID or service ID).</p>
     * @param string $ResourceType <p>Resource type. Value: endpoint (inference service), model. It is recommended to bind endpoint. Binding model is about to go offline. API keys already bound to model are still usable, but the console will not show the model bound list.</p><p>Enumeration values:</p><ul><li>endpoint: bind to endpoint (default inference service or custom inference service)</li></ul>
     * @param string $Status <p>Resource status</p>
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
