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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Account details
 *
 * @method string getSrcAccount() Obtain <p>Source account</p>
 * @method void setSrcAccount(string $SrcAccount) Set <p>Source account</p>
 * @method string getSrcGrants() Obtain <p>Permissions of the source account</p>
 * @method void setSrcGrants(string $SrcGrants) Set <p>Permissions of the source account</p>
 * @method string getDstAccount() Obtain <p>Target account</p>
 * @method void setDstAccount(string $DstAccount) Set <p>Target account</p>
 * @method string getDstGrants() Obtain <p>Permissions of the target account</p>
 * @method void setDstGrants(string $DstGrants) Set <p>Permissions of the target account</p>
 */
class AccountOption extends AbstractModel
{
    /**
     * @var string <p>Source account</p>
     */
    public $SrcAccount;

    /**
     * @var string <p>Permissions of the source account</p>
     */
    public $SrcGrants;

    /**
     * @var string <p>Target account</p>
     */
    public $DstAccount;

    /**
     * @var string <p>Permissions of the target account</p>
     */
    public $DstGrants;

    /**
     * @param string $SrcAccount <p>Source account</p>
     * @param string $SrcGrants <p>Permissions of the source account</p>
     * @param string $DstAccount <p>Target account</p>
     * @param string $DstGrants <p>Permissions of the target account</p>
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
        if (array_key_exists("SrcAccount",$param) and $param["SrcAccount"] !== null) {
            $this->SrcAccount = $param["SrcAccount"];
        }

        if (array_key_exists("SrcGrants",$param) and $param["SrcGrants"] !== null) {
            $this->SrcGrants = $param["SrcGrants"];
        }

        if (array_key_exists("DstAccount",$param) and $param["DstAccount"] !== null) {
            $this->DstAccount = $param["DstAccount"];
        }

        if (array_key_exists("DstGrants",$param) and $param["DstGrants"] !== null) {
            $this->DstGrants = $param["DstGrants"];
        }
    }
}
