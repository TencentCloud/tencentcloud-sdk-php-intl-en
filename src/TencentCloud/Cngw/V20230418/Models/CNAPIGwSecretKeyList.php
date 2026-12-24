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
 * List of secret keys.
 *
 * @method array getSecretKeys() Obtain <p>List of secret keys.</p>
 * @method void setSecretKeys(array $SecretKeys) Set <p>List of secret keys.</p>
 * @method integer getTotalCount() Obtain <p>Total.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total.</p>
 * @method integer getExpiringSoonCount() Obtain <p>Number of currently visible and enabled consumer private API keys that expire within 7 days. This count is based on basic filters and is not affected by pagination or the ExpirationStatus filter. It is 0 when not applicable.</p>
 * @method void setExpiringSoonCount(integer $ExpiringSoonCount) Set <p>Number of currently visible and enabled consumer private API keys that expire within 7 days. This count is based on basic filters and is not affected by pagination or the ExpirationStatus filter. It is 0 when not applicable.</p>
 */
class CNAPIGwSecretKeyList extends AbstractModel
{
    /**
     * @var array <p>List of secret keys.</p>
     */
    public $SecretKeys;

    /**
     * @var integer <p>Total.</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>Number of currently visible and enabled consumer private API keys that expire within 7 days. This count is based on basic filters and is not affected by pagination or the ExpirationStatus filter. It is 0 when not applicable.</p>
     */
    public $ExpiringSoonCount;

    /**
     * @param array $SecretKeys <p>List of secret keys.</p>
     * @param integer $TotalCount <p>Total.</p>
     * @param integer $ExpiringSoonCount <p>Number of currently visible and enabled consumer private API keys that expire within 7 days. This count is based on basic filters and is not affected by pagination or the ExpirationStatus filter. It is 0 when not applicable.</p>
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
        if (array_key_exists("SecretKeys",$param) and $param["SecretKeys"] !== null) {
            $this->SecretKeys = [];
            foreach ($param["SecretKeys"] as $key => $value){
                $obj = new CNAPIGwSecretKey();
                $obj->deserialize($value);
                array_push($this->SecretKeys, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("ExpiringSoonCount",$param) and $param["ExpiringSoonCount"] !== null) {
            $this->ExpiringSoonCount = $param["ExpiringSoonCount"];
        }
    }
}
