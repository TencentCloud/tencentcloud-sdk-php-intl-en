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
 * DescribeMigrateAccountList request structure.
 *
 * @method string getJobId() Obtain <p>Task ID</p>
 * @method void setJobId(string $JobId) Set <p>Task ID</p>
 * @method string getAccount() Obtain <p>Account</p>
 * @method void setAccount(string $Account) Set <p>Account</p>
 * @method integer getLimit() Obtain <p>Pagination.</p>
 * @method void setLimit(integer $Limit) Set <p>Pagination.</p>
 * @method integer getOffset() Obtain <p>Page size</p>
 * @method void setOffset(integer $Offset) Set <p>Page size</p>
 */
class DescribeMigrateAccountListRequest extends AbstractModel
{
    /**
     * @var string <p>Task ID</p>
     */
    public $JobId;

    /**
     * @var string <p>Account</p>
     */
    public $Account;

    /**
     * @var integer <p>Pagination.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Page size</p>
     */
    public $Offset;

    /**
     * @param string $JobId <p>Task ID</p>
     * @param string $Account <p>Account</p>
     * @param integer $Limit <p>Pagination.</p>
     * @param integer $Offset <p>Page size</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
