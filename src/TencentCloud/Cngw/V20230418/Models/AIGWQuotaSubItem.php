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
 * Information about the specified sub-resource of a resource object in a quota rule, for example, the information about a specified model service under the resource object "Model Service". This parameter is required when Scope=Specified (1–50 items, unique msvc_id, and QuotaLimit>0). It must be left empty when Scope=All.
 *
 * @method string getSubResourceId() Obtain <p>Sub-resource ID (for example, model service ID).</p>
 * @method void setSubResourceId(string $SubResourceId) Set <p>Sub-resource ID (for example, model service ID).</p>
 * @method integer getQuotaLimit() Obtain <p>Independent quota limit for this sub-resource. The value must be greater than 0. The unit is aligned with QuotaType (Cost: CNY, TotalToken: tokens, RequestCount: times).</p>
 * @method void setQuotaLimit(integer $QuotaLimit) Set <p>Independent quota limit for this sub-resource. The value must be greater than 0. The unit is aligned with QuotaType (Cost: CNY, TotalToken: tokens, RequestCount: times).</p>
 */
class AIGWQuotaSubItem extends AbstractModel
{
    /**
     * @var string <p>Sub-resource ID (for example, model service ID).</p>
     */
    public $SubResourceId;

    /**
     * @var integer <p>Independent quota limit for this sub-resource. The value must be greater than 0. The unit is aligned with QuotaType (Cost: CNY, TotalToken: tokens, RequestCount: times).</p>
     */
    public $QuotaLimit;

    /**
     * @param string $SubResourceId <p>Sub-resource ID (for example, model service ID).</p>
     * @param integer $QuotaLimit <p>Independent quota limit for this sub-resource. The value must be greater than 0. The unit is aligned with QuotaType (Cost: CNY, TotalToken: tokens, RequestCount: times).</p>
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
        if (array_key_exists("SubResourceId",$param) and $param["SubResourceId"] !== null) {
            $this->SubResourceId = $param["SubResourceId"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = $param["QuotaLimit"];
        }
    }
}
