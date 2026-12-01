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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Version Control - Protocol Details
 *
 * @method string getSaleStatus() Obtain Sales status. The value can be sale_out, selling, or no_selling. Wherein, "sale_out" indicates Sold Out; "selling" indicates Available for Sale; "no_selling" indicates Not Available for Sale.
 * @method void setSaleStatus(string $SaleStatus) Set Sales status. The value can be sale_out, selling, or no_selling. Wherein, "sale_out" indicates Sold Out; "selling" indicates Available for Sale; "no_selling" indicates Not Available for Sale.
 * @method string getProtocol() Obtain Protocol type. Valid values: NFS, CIFS, and TURBO.
 * @method void setProtocol(string $Protocol) Set Protocol type. Valid values: NFS, CIFS, and TURBO.
 */
class AvailableProtoStatus extends AbstractModel
{
    /**
     * @var string Sales status. The value can be sale_out, selling, or no_selling. Wherein, "sale_out" indicates Sold Out; "selling" indicates Available for Sale; "no_selling" indicates Not Available for Sale.
     */
    public $SaleStatus;

    /**
     * @var string Protocol type. Valid values: NFS, CIFS, and TURBO.
     */
    public $Protocol;

    /**
     * @param string $SaleStatus Sales status. The value can be sale_out, selling, or no_selling. Wherein, "sale_out" indicates Sold Out; "selling" indicates Available for Sale; "no_selling" indicates Not Available for Sale.
     * @param string $Protocol Protocol type. Valid values: NFS, CIFS, and TURBO.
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
        if (array_key_exists("SaleStatus",$param) and $param["SaleStatus"] !== null) {
            $this->SaleStatus = $param["SaleStatus"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }
    }
}
