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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Product log storage language configuration entry
 *
 * @method string getProduct() Obtain <p>Product code</p>
 * @method void setProduct(string $Product) Set <p>Product code</p>
 * @method string getLanguage() Obtain <p>Language for log storage. Valid values: zh and en.</p>
 * @method void setLanguage(string $Language) Set <p>Language for log storage. Valid values: zh and en.</p>
 * @method integer getAppId() Obtain <p>Member AppId</p>
 * @method void setAppId(integer $AppId) Set <p>Member AppId</p>
 */
class LogAnalysisStorageLanguageEntry extends AbstractModel
{
    /**
     * @var string <p>Product code</p>
     */
    public $Product;

    /**
     * @var string <p>Language for log storage. Valid values: zh and en.</p>
     */
    public $Language;

    /**
     * @var integer <p>Member AppId</p>
     */
    public $AppId;

    /**
     * @param string $Product <p>Product code</p>
     * @param string $Language <p>Language for log storage. Valid values: zh and en.</p>
     * @param integer $AppId <p>Member AppId</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("Language",$param) and $param["Language"] !== null) {
            $this->Language = $param["Language"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }
    }
}
