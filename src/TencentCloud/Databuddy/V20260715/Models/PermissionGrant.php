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
 * PermissionGrant: permission grant (OpenAPI specification field), aligned with the standardized OpenAPI permission grant format.
 *
 * @method string getPrincipalUin() Obtain User UIN or user group ID.
 * @method void setPrincipalUin(string $PrincipalUin) Set User UIN or user group ID.
 * @method string getPrincipalType() Obtain Reference: web_standard_enum.proto -> PrincipalType (User / Group / Owner).
 * @method void setPrincipalType(string $PrincipalType) Set Reference: web_standard_enum.proto -> PrincipalType (User / Group / Owner).
 * @method string getPrincipalName() Obtain Username or user group name.
 * @method void setPrincipalName(string $PrincipalName) Set Username or user group name.
 * @method string getPermission() Obtain Reference: web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE).
 * @method void setPermission(string $Permission) Set Reference: web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE).
 * @method boolean getIsInherit() Obtain Indicates whether it is inherited from the parent.
 * @method void setIsInherit(boolean $IsInherit) Set Indicates whether it is inherited from the parent.
 * @method boolean getIsOwner() Obtain Indicates whether it is the entity owner.
 * @method void setIsOwner(boolean $IsOwner) Set Indicates whether it is the entity owner.
 * @method boolean getIsAdmin() Obtain Indicates whether it is a system administrator.
 * @method void setIsAdmin(boolean $IsAdmin) Set Indicates whether it is a system administrator.
 */
class PermissionGrant extends AbstractModel
{
    /**
     * @var string User UIN or user group ID.
     */
    public $PrincipalUin;

    /**
     * @var string Reference: web_standard_enum.proto -> PrincipalType (User / Group / Owner).
     */
    public $PrincipalType;

    /**
     * @var string Username or user group name.
     */
    public $PrincipalName;

    /**
     * @var string Reference: web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE).
     */
    public $Permission;

    /**
     * @var boolean Indicates whether it is inherited from the parent.
     */
    public $IsInherit;

    /**
     * @var boolean Indicates whether it is the entity owner.
     */
    public $IsOwner;

    /**
     * @var boolean Indicates whether it is a system administrator.
     */
    public $IsAdmin;

    /**
     * @param string $PrincipalUin User UIN or user group ID.
     * @param string $PrincipalType Reference: web_standard_enum.proto -> PrincipalType (User / Group / Owner).
     * @param string $PrincipalName Username or user group name.
     * @param string $Permission Reference: web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE).
     * @param boolean $IsInherit Indicates whether it is inherited from the parent.
     * @param boolean $IsOwner Indicates whether it is the entity owner.
     * @param boolean $IsAdmin Indicates whether it is a system administrator.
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
        if (array_key_exists("PrincipalUin",$param) and $param["PrincipalUin"] !== null) {
            $this->PrincipalUin = $param["PrincipalUin"];
        }

        if (array_key_exists("PrincipalType",$param) and $param["PrincipalType"] !== null) {
            $this->PrincipalType = $param["PrincipalType"];
        }

        if (array_key_exists("PrincipalName",$param) and $param["PrincipalName"] !== null) {
            $this->PrincipalName = $param["PrincipalName"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("IsInherit",$param) and $param["IsInherit"] !== null) {
            $this->IsInherit = $param["IsInherit"];
        }

        if (array_key_exists("IsOwner",$param) and $param["IsOwner"] !== null) {
            $this->IsOwner = $param["IsOwner"];
        }

        if (array_key_exists("IsAdmin",$param) and $param["IsAdmin"] !== null) {
            $this->IsAdmin = $param["IsAdmin"];
        }
    }
}
