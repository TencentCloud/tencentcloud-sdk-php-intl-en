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
 * Model and supplier details
 *
 * @method string getModel() Obtain <p>Model name.</p>
 * @method void setModel(string $Model) Set <p>Model name.</p>
 * @method string getProvider() Obtain <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
 * @method void setProvider(string $Provider) Set <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
 */
class AIGWAllowedModel extends AbstractModel
{
    /**
     * @var string <p>Model name.</p>
     */
    public $Model;

    /**
     * @var string <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
     */
    public $Provider;

    /**
     * @param string $Model <p>Model name.</p>
     * @param string $Provider <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }
    }
}
