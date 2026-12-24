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
 * AI gateway JWT credential material configuration
 *
 * @method string getAlgorithm() Obtain <p>Signature algorithm. Valid values: HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, and ES512.</p>
 * @method void setAlgorithm(string $Algorithm) Set <p>Signature algorithm. Valid values: HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, and ES512.</p>
 * @method string getKey() Obtain <p>JWT consumer identifier, iss claim.</p>
 * @method void setKey(string $Key) Set <p>JWT consumer identifier, iss claim.</p>
 * @method string getRSAPublicKey() Obtain <p>Public key in PEM format for RS/ES. Required only when Algorithm is RS256/RS384/RS512/ES256/ES384/ES512. Leave empty for HS*.</p>
 * @method void setRSAPublicKey(string $RSAPublicKey) Set <p>Public key in PEM format for RS/ES. Required only when Algorithm is RS256/RS384/RS512/ES256/ES384/ES512. Leave empty for HS*.</p>
 * @method string getSecret() Obtain <p>HS symmetric key. Required only when Algorithm is HS256/HS384/HS512. Leave empty for RS/ES*.</p>
 * @method void setSecret(string $Secret) Set <p>HS symmetric key. Required only when Algorithm is HS256/HS384/HS512. Leave empty for RS/ES*.</p>
 */
class AIGWJWTCredentialConfig extends AbstractModel
{
    /**
     * @var string <p>Signature algorithm. Valid values: HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, and ES512.</p>
     */
    public $Algorithm;

    /**
     * @var string <p>JWT consumer identifier, iss claim.</p>
     */
    public $Key;

    /**
     * @var string <p>Public key in PEM format for RS/ES. Required only when Algorithm is RS256/RS384/RS512/ES256/ES384/ES512. Leave empty for HS*.</p>
     */
    public $RSAPublicKey;

    /**
     * @var string <p>HS symmetric key. Required only when Algorithm is HS256/HS384/HS512. Leave empty for RS/ES*.</p>
     */
    public $Secret;

    /**
     * @param string $Algorithm <p>Signature algorithm. Valid values: HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, and ES512.</p>
     * @param string $Key <p>JWT consumer identifier, iss claim.</p>
     * @param string $RSAPublicKey <p>Public key in PEM format for RS/ES. Required only when Algorithm is RS256/RS384/RS512/ES256/ES384/ES512. Leave empty for HS*.</p>
     * @param string $Secret <p>HS symmetric key. Required only when Algorithm is HS256/HS384/HS512. Leave empty for RS/ES*.</p>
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
        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("RSAPublicKey",$param) and $param["RSAPublicKey"] !== null) {
            $this->RSAPublicKey = $param["RSAPublicKey"];
        }

        if (array_key_exists("Secret",$param) and $param["Secret"] !== null) {
            $this->Secret = $param["Secret"];
        }
    }
}
