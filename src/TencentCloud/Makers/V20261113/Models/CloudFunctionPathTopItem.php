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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Top items of cloud function and Agent request paths
 *
 * @method string getPath() Obtain <p>Request path</p>
 * @method void setPath(string $Path) Set <p>Request path</p>
 * @method integer getCalls() Obtain <p>Number of invocations</p>
 * @method void setCalls(integer $Calls) Set <p>Number of invocations</p>
 */
class CloudFunctionPathTopItem extends AbstractModel
{
    /**
     * @var string <p>Request path</p>
     */
    public $Path;

    /**
     * @var integer <p>Number of invocations</p>
     */
    public $Calls;

    /**
     * @param string $Path <p>Request path</p>
     * @param integer $Calls <p>Number of invocations</p>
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
        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Calls",$param) and $param["Calls"] !== null) {
            $this->Calls = $param["Calls"];
        }
    }
}
