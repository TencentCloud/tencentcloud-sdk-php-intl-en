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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * User host permission
 *
 * @method string getDbUserName() Obtain <p>Authorized user.</p>
 * @method void setDbUserName(string $DbUserName) Set <p>Authorized user.</p>
 * @method string getDbHost() Obtain <p>Client ip.</p>
 * @method void setDbHost(string $DbHost) Set <p>Client ip.</p>
 * @method string getDbPrivilege() Obtain <p>User permission.</p>
 * @method void setDbPrivilege(string $DbPrivilege) Set <p>User permission.</p>
 * @method array getPrivilegeList() Obtain <p>List of permission details.</p>
 * @method void setPrivilegeList(array $PrivilegeList) Set <p>List of permission details.</p>
 */
class UserHostPrivilege extends AbstractModel
{
    /**
     * @var string <p>Authorized user.</p>
     */
    public $DbUserName;

    /**
     * @var string <p>Client ip.</p>
     */
    public $DbHost;

    /**
     * @var string <p>User permission.</p>
     */
    public $DbPrivilege;

    /**
     * @var array <p>List of permission details.</p>
     */
    public $PrivilegeList;

    /**
     * @param string $DbUserName <p>Authorized user.</p>
     * @param string $DbHost <p>Client ip.</p>
     * @param string $DbPrivilege <p>User permission.</p>
     * @param array $PrivilegeList <p>List of permission details.</p>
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
        if (array_key_exists("DbUserName",$param) and $param["DbUserName"] !== null) {
            $this->DbUserName = $param["DbUserName"];
        }

        if (array_key_exists("DbHost",$param) and $param["DbHost"] !== null) {
            $this->DbHost = $param["DbHost"];
        }

        if (array_key_exists("DbPrivilege",$param) and $param["DbPrivilege"] !== null) {
            $this->DbPrivilege = $param["DbPrivilege"];
        }

        if (array_key_exists("PrivilegeList",$param) and $param["PrivilegeList"] !== null) {
            $this->PrivilegeList = $param["PrivilegeList"];
        }
    }
}
