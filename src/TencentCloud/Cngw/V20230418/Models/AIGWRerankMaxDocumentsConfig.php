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
 * AI gateway Rerank scenario maximum document count limit configuration
 *
 * @method boolean getEnableMaxDocuments() Obtain <p>Enable the maximum document count limit.</p>
 * @method void setEnableMaxDocuments(boolean $EnableMaxDocuments) Set <p>Enable the maximum document count limit.</p>
 * @method integer getMaxDocumentValue() Obtain <p>Maximum document count limit for the Rerank scenario.</p>
 * @method void setMaxDocumentValue(integer $MaxDocumentValue) Set <p>Maximum document count limit for the Rerank scenario.</p>
 */
class AIGWRerankMaxDocumentsConfig extends AbstractModel
{
    /**
     * @var boolean <p>Enable the maximum document count limit.</p>
     */
    public $EnableMaxDocuments;

    /**
     * @var integer <p>Maximum document count limit for the Rerank scenario.</p>
     */
    public $MaxDocumentValue;

    /**
     * @param boolean $EnableMaxDocuments <p>Enable the maximum document count limit.</p>
     * @param integer $MaxDocumentValue <p>Maximum document count limit for the Rerank scenario.</p>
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
        if (array_key_exists("EnableMaxDocuments",$param) and $param["EnableMaxDocuments"] !== null) {
            $this->EnableMaxDocuments = $param["EnableMaxDocuments"];
        }

        if (array_key_exists("MaxDocumentValue",$param) and $param["MaxDocumentValue"] !== null) {
            $this->MaxDocumentValue = $param["MaxDocumentValue"];
        }
    }
}
