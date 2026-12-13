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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ListDataKeys request structure.
 *
 * @method integer getOffset() Obtain <p>Same meaning as Offset in SQL queries. Indicates that this retrieval starts from the Offset-th element of the array arranged in a certain order. The default value is 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Same meaning as Offset in SQL queries. Indicates that this retrieval starts from the Offset-th element of the array arranged in a certain order. The default value is 0.</p>
 * @method integer getLimit() Obtain <p>Same meaning as Limit in SQL queries. Indicates that a maximum of Limit elements are obtained this time. The default value is 10, and the maximum value is 200.</p>
 * @method void setLimit(integer $Limit) Set <p>Same meaning as Limit in SQL queries. Indicates that a maximum of Limit elements are obtained this time. The default value is 10, and the maximum value is 200.</p>
 * @method integer getRole() Obtain <p>Filter by creator role. The default value 0 indicates data keys created by the user, and 1 indicates data keys automatically created by other authorized cloud products.</p>
 * @method void setRole(integer $Role) Set <p>Filter by creator role. The default value 0 indicates data keys created by the user, and 1 indicates data keys automatically created by other authorized cloud products.</p>
 * @method string getHsmClusterId() Obtain <p>HSM cluster ID corresponding to KMS Advanced Edition (valid only for KMS Exclusive/Managed service instances). You can obtain it by calling the API to query the HSM cluster list or view it on the cluster page in the console.</p>
 * @method void setHsmClusterId(string $HsmClusterId) Set <p>HSM cluster ID corresponding to KMS Advanced Edition (valid only for KMS Exclusive/Managed service instances). You can obtain it by calling the API to query the HSM cluster list or view it on the cluster page in the console.</p>
 */
class ListDataKeysRequest extends AbstractModel
{
    /**
     * @var integer <p>Same meaning as Offset in SQL queries. Indicates that this retrieval starts from the Offset-th element of the array arranged in a certain order. The default value is 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Same meaning as Limit in SQL queries. Indicates that a maximum of Limit elements are obtained this time. The default value is 10, and the maximum value is 200.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Filter by creator role. The default value 0 indicates data keys created by the user, and 1 indicates data keys automatically created by other authorized cloud products.</p>
     */
    public $Role;

    /**
     * @var string <p>HSM cluster ID corresponding to KMS Advanced Edition (valid only for KMS Exclusive/Managed service instances). You can obtain it by calling the API to query the HSM cluster list or view it on the cluster page in the console.</p>
     */
    public $HsmClusterId;

    /**
     * @param integer $Offset <p>Same meaning as Offset in SQL queries. Indicates that this retrieval starts from the Offset-th element of the array arranged in a certain order. The default value is 0.</p>
     * @param integer $Limit <p>Same meaning as Limit in SQL queries. Indicates that a maximum of Limit elements are obtained this time. The default value is 10, and the maximum value is 200.</p>
     * @param integer $Role <p>Filter by creator role. The default value 0 indicates data keys created by the user, and 1 indicates data keys automatically created by other authorized cloud products.</p>
     * @param string $HsmClusterId <p>HSM cluster ID corresponding to KMS Advanced Edition (valid only for KMS Exclusive/Managed service instances). You can obtain it by calling the API to query the HSM cluster list or view it on the cluster page in the console.</p>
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
        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("HsmClusterId",$param) and $param["HsmClusterId"] !== null) {
            $this->HsmClusterId = $param["HsmClusterId"];
        }
    }
}
