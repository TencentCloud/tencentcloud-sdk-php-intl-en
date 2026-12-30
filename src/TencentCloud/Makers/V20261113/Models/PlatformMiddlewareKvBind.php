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
 * KV namespace binding of the platform request middleware
 *
 * @method string getId() Obtain <p>Binding record ID.</p>
 * @method void setId(string $Id) Set <p>Binding record ID.</p>
 * @method string getZoneId() Obtain <p>ID of the site to which it belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>ID of the site to which it belongs.</p>
 * @method string getNamespaceId() Obtain <p>Namespace ID, which is the same as OeKvNsId in other KV APIs.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>Namespace ID, which is the same as OeKvNsId in other KV APIs.</p>
 * @method string getVarName() Obtain <p>Global variable name used in scripts.</p>
 * @method void setVarName(string $VarName) Set <p>Global variable name used in scripts.</p>
 * @method string getNamespace() Obtain <p>Namespace name.</p>
 * @method void setNamespace(string $Namespace) Set <p>Namespace name.</p>
 * @method string getCreatedOn() Obtain <p>Creation time.</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Creation time.</p>
 * @method string getModifiedOn() Obtain <p>Last modified time.</p>
 * @method void setModifiedOn(string $ModifiedOn) Set <p>Last modified time.</p>
 */
class PlatformMiddlewareKvBind extends AbstractModel
{
    /**
     * @var string <p>Binding record ID.</p>
     */
    public $Id;

    /**
     * @var string <p>ID of the site to which it belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Namespace ID, which is the same as OeKvNsId in other KV APIs.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>Global variable name used in scripts.</p>
     */
    public $VarName;

    /**
     * @var string <p>Namespace name.</p>
     */
    public $Namespace;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedOn;

    /**
     * @var string <p>Last modified time.</p>
     */
    public $ModifiedOn;

    /**
     * @param string $Id <p>Binding record ID.</p>
     * @param string $ZoneId <p>ID of the site to which it belongs.</p>
     * @param string $NamespaceId <p>Namespace ID, which is the same as OeKvNsId in other KV APIs.</p>
     * @param string $VarName <p>Global variable name used in scripts.</p>
     * @param string $Namespace <p>Namespace name.</p>
     * @param string $CreatedOn <p>Creation time.</p>
     * @param string $ModifiedOn <p>Last modified time.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("VarName",$param) and $param["VarName"] !== null) {
            $this->VarName = $param["VarName"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }
    }
}
