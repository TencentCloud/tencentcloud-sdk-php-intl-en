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
 * Saved item of the platform request middleware KV binding
 *
 * @method string getNamespaceId() Obtain <p>KV namespace ID of the site, used to specify the namespace associated with the request middleware KV binding.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>KV namespace ID of the site, used to specify the namespace associated with the request middleware KV binding.</p>
 * @method string getVarName() Obtain <p>Global variable name used in scripts. It cannot be MAKERS_KV_CACHE.</p>
 * @method void setVarName(string $VarName) Set <p>Global variable name used in scripts. It cannot be MAKERS_KV_CACHE.</p>
 */
class PlatformMiddlewareKvBindItem extends AbstractModel
{
    /**
     * @var string <p>KV namespace ID of the site, used to specify the namespace associated with the request middleware KV binding.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>Global variable name used in scripts. It cannot be MAKERS_KV_CACHE.</p>
     */
    public $VarName;

    /**
     * @param string $NamespaceId <p>KV namespace ID of the site, used to specify the namespace associated with the request middleware KV binding.</p>
     * @param string $VarName <p>Global variable name used in scripts. It cannot be MAKERS_KV_CACHE.</p>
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
        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("VarName",$param) and $param["VarName"] !== null) {
            $this->VarName = $param["VarName"];
        }
    }
}
