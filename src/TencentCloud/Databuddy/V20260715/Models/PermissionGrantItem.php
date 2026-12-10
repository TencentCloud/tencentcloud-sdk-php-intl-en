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
 * Permission grant item (aligned with platform_business.UserEntityPermission{Subject + Entity + Permission})
 *
 * @method string getPrincipalUin() Obtain Required. User UIN or user group ID. max_len=64
 * @method void setPrincipalUin(string $PrincipalUin) Set Required. User UIN or user group ID. max_len=64
 * @method string getPrincipalType() Obtain Required. See web_standard_enum.proto -> PrincipalType (User / Group / Owner)
 * @method void setPrincipalType(string $PrincipalType) Set Required. See web_standard_enum.proto -> PrincipalType (User / Group / Owner)
 * @method string getEntityId() Obtain Required. Entity ID. max_len=128
 * @method void setEntityId(string $EntityId) Set Required. Entity ID. max_len=128
 * @method string getEntityType() Obtain Required. Entity type. Refer to the values returned by ListEntityTypeMetas.
 * @method void setEntityType(string $EntityType) Set Required. Entity type. Refer to the values returned by ListEntityTypeMetas.
 * @method string getPermission() Obtain Required. See web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE)
 * @method void setPermission(string $Permission) Set Required. See web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE)
 */
class PermissionGrantItem extends AbstractModel
{
    /**
     * @var string Required. User UIN or user group ID. max_len=64
     */
    public $PrincipalUin;

    /**
     * @var string Required. See web_standard_enum.proto -> PrincipalType (User / Group / Owner)
     */
    public $PrincipalType;

    /**
     * @var string Required. Entity ID. max_len=128
     */
    public $EntityId;

    /**
     * @var string Required. Entity type. Refer to the values returned by ListEntityTypeMetas.
     */
    public $EntityType;

    /**
     * @var string Required. See web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE)
     */
    public $Permission;

    /**
     * @param string $PrincipalUin Required. User UIN or user group ID. max_len=64
     * @param string $PrincipalType Required. See web_standard_enum.proto -> PrincipalType (User / Group / Owner)
     * @param string $EntityId Required. Entity ID. max_len=128
     * @param string $EntityType Required. Entity type. Refer to the values returned by ListEntityTypeMetas.
     * @param string $Permission Required. See web_standard_enum.proto -> PermissionType (MANAGE / EDIT / RUN / VIEW / USE)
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

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }
    }
}
