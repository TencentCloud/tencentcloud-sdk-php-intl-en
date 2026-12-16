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
 * AddConsoleUsers request structure.
 *
 * @method array getRoleIds() Obtain <p>List of role IDs, which can be obtained through the ListConsoleRoles API.</p><p>Valid values:</p><ul><li>2001: Console administrator</li><li>2002: Console member</li></ul>
 * @method void setRoleIds(array $RoleIds) Set <p>List of role IDs, which can be obtained through the ListConsoleRoles API.</p><p>Valid values:</p><ul><li>2001: Console administrator</li><li>2002: Console member</li></ul>
 * @method array getUserUins() Obtain <p>List of user UINs. A maximum of 100 UINs can be passed in at a time. Either this parameter or UserNames must be passed in. If both are passed in or neither is passed in, an error will be returned. Only accounts that already exist in CAM can be added.</p>
 * @method void setUserUins(array $UserUins) Set <p>List of user UINs. A maximum of 100 UINs can be passed in at a time. Either this parameter or UserNames must be passed in. If both are passed in or neither is passed in, an error will be returned. Only accounts that already exist in CAM can be added.</p>
 * @method array getUserNames() Obtain <p>List of SSO account names for the roles to create. Either this parameter or UserUins must be passed in. If both are passed in or neither is passed in, an error will be returned.</p><p>Input limits: Letters, digits, and the characters +=,.@-_. A maximum of 64 characters.</p>
 * @method void setUserNames(array $UserNames) Set <p>List of SSO account names for the roles to create. Either this parameter or UserUins must be passed in. If both are passed in or neither is passed in, an error will be returned.</p><p>Input limits: Letters, digits, and the characters +=,.@-_. A maximum of 64 characters.</p>
 * @method string getCamRoleId() Obtain <p>Cam role ID</p><p>ID of the role whose identity provider type is SAML and that supports console login. You can call the GetRole API to obtain the Role ID: https://www.tencentcloud.com/document/product/598/36221?from_cn_redirect=1</p>
 * @method void setCamRoleId(string $CamRoleId) Set <p>Cam role ID</p><p>ID of the role whose identity provider type is SAML and that supports console login. You can call the GetRole API to obtain the Role ID: https://www.tencentcloud.com/document/product/598/36221?from_cn_redirect=1</p>
 */
class AddConsoleUsersRequest extends AbstractModel
{
    /**
     * @var array <p>List of role IDs, which can be obtained through the ListConsoleRoles API.</p><p>Valid values:</p><ul><li>2001: Console administrator</li><li>2002: Console member</li></ul>
     */
    public $RoleIds;

    /**
     * @var array <p>List of user UINs. A maximum of 100 UINs can be passed in at a time. Either this parameter or UserNames must be passed in. If both are passed in or neither is passed in, an error will be returned. Only accounts that already exist in CAM can be added.</p>
     */
    public $UserUins;

    /**
     * @var array <p>List of SSO account names for the roles to create. Either this parameter or UserUins must be passed in. If both are passed in or neither is passed in, an error will be returned.</p><p>Input limits: Letters, digits, and the characters +=,.@-_. A maximum of 64 characters.</p>
     */
    public $UserNames;

    /**
     * @var string <p>Cam role ID</p><p>ID of the role whose identity provider type is SAML and that supports console login. You can call the GetRole API to obtain the Role ID: https://www.tencentcloud.com/document/product/598/36221?from_cn_redirect=1</p>
     */
    public $CamRoleId;

    /**
     * @param array $RoleIds <p>List of role IDs, which can be obtained through the ListConsoleRoles API.</p><p>Valid values:</p><ul><li>2001: Console administrator</li><li>2002: Console member</li></ul>
     * @param array $UserUins <p>List of user UINs. A maximum of 100 UINs can be passed in at a time. Either this parameter or UserNames must be passed in. If both are passed in or neither is passed in, an error will be returned. Only accounts that already exist in CAM can be added.</p>
     * @param array $UserNames <p>List of SSO account names for the roles to create. Either this parameter or UserUins must be passed in. If both are passed in or neither is passed in, an error will be returned.</p><p>Input limits: Letters, digits, and the characters +=,.@-_. A maximum of 64 characters.</p>
     * @param string $CamRoleId <p>Cam role ID</p><p>ID of the role whose identity provider type is SAML and that supports console login. You can call the GetRole API to obtain the Role ID: https://www.tencentcloud.com/document/product/598/36221?from_cn_redirect=1</p>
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
        if (array_key_exists("RoleIds",$param) and $param["RoleIds"] !== null) {
            $this->RoleIds = $param["RoleIds"];
        }

        if (array_key_exists("UserUins",$param) and $param["UserUins"] !== null) {
            $this->UserUins = $param["UserUins"];
        }

        if (array_key_exists("UserNames",$param) and $param["UserNames"] !== null) {
            $this->UserNames = $param["UserNames"];
        }

        if (array_key_exists("CamRoleId",$param) and $param["CamRoleId"] !== null) {
            $this->CamRoleId = $param["CamRoleId"];
        }
    }
}
