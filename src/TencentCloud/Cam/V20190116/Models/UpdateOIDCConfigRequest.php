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
namespace TencentCloud\Cam\V20190116\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateOIDCConfig request structure.
 *
 * @method string getIdentityUrl() Obtain <p>Identity provider URL</p>
 * @method void setIdentityUrl(string $IdentityUrl) Set <p>Identity provider URL</p>
 * @method array getClientId() Obtain <p>Client ID</p>
 * @method void setClientId(array $ClientId) Set <p>Client ID</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getIdentityKey() Obtain <p>Signature public key, base64 required</p>
 * @method void setIdentityKey(string $IdentityKey) Set <p>Signature public key, base64 required</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method integer getAutoRotateKey() Obtain <p>OIDC public key automatic rotation switch</p><p>Enumeration values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul><p>Default value: 0</p>
 * @method void setAutoRotateKey(integer $AutoRotateKey) Set <p>OIDC public key automatic rotation switch</p><p>Enumeration values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul><p>Default value: 0</p>
 */
class UpdateOIDCConfigRequest extends AbstractModel
{
    /**
     * @var string <p>Identity provider URL</p>
     */
    public $IdentityUrl;

    /**
     * @var array <p>Client ID</p>
     */
    public $ClientId;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Signature public key, base64 required</p>
     */
    public $IdentityKey;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var integer <p>OIDC public key automatic rotation switch</p><p>Enumeration values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul><p>Default value: 0</p>
     */
    public $AutoRotateKey;

    /**
     * @param string $IdentityUrl <p>Identity provider URL</p>
     * @param array $ClientId <p>Client ID</p>
     * @param string $Name <p>Name.</p>
     * @param string $IdentityKey <p>Signature public key, base64 required</p>
     * @param string $Description <p>Description.</p>
     * @param integer $AutoRotateKey <p>OIDC public key automatic rotation switch</p><p>Enumeration values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul><p>Default value: 0</p>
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
        if (array_key_exists("IdentityUrl",$param) and $param["IdentityUrl"] !== null) {
            $this->IdentityUrl = $param["IdentityUrl"];
        }

        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("IdentityKey",$param) and $param["IdentityKey"] !== null) {
            $this->IdentityKey = $param["IdentityKey"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AutoRotateKey",$param) and $param["AutoRotateKey"] !== null) {
            $this->AutoRotateKey = $param["AutoRotateKey"];
        }
    }
}
