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
 * Consumer with the highest Token usage.
 *
 * @method string getConsumerId() Obtain <p>Consumer Id.</p>
 * @method void setConsumerId(string $ConsumerId) Set <p>Consumer Id.</p>
 * @method string getConsumerName() Obtain <p>Consumer name.</p>
 * @method void setConsumerName(string $ConsumerName) Set <p>Consumer name.</p>
 * @method integer getTotalTokens() Obtain <p>Number of tokens consumed by this consumer.</p>
 * @method void setTotalTokens(integer $TotalTokens) Set <p>Number of tokens consumed by this consumer.</p>
 */
class AIGWTopConsumersItem extends AbstractModel
{
    /**
     * @var string <p>Consumer Id.</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>Consumer name.</p>
     */
    public $ConsumerName;

    /**
     * @var integer <p>Number of tokens consumed by this consumer.</p>
     */
    public $TotalTokens;

    /**
     * @param string $ConsumerId <p>Consumer Id.</p>
     * @param string $ConsumerName <p>Consumer name.</p>
     * @param integer $TotalTokens <p>Number of tokens consumed by this consumer.</p>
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
        if (array_key_exists("ConsumerId",$param) and $param["ConsumerId"] !== null) {
            $this->ConsumerId = $param["ConsumerId"];
        }

        if (array_key_exists("ConsumerName",$param) and $param["ConsumerName"] !== null) {
            $this->ConsumerName = $param["ConsumerName"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }
    }
}
