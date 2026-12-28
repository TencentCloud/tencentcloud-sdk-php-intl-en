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
 * KV namespace metadata.
 *
 * @method string getNamespaceId() Obtain <p>Namespace ID.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>Namespace ID.</p>
 * @method string getName() Obtain <p>Namespace name.</p>
 * @method void setName(string $Name) Set <p>Namespace name.</p>
 */
class KVNamespaceItem extends AbstractModel
{
    /**
     * @var string <p>Namespace ID.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>Namespace name.</p>
     */
    public $Name;

    /**
     * @param string $NamespaceId <p>Namespace ID.</p>
     * @param string $Name <p>Namespace name.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }
    }
}
