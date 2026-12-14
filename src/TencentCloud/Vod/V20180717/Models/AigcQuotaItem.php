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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AIGC quota
 *
 * @method string getQuotaType() Obtain <p>Quota type</p><p>Valid values:</p><ul><li>Image: AIGC image generation task</li><li>Video: AIGC video generation task</li><li>Text: AIGC text generation task</li></ul>
 * @method void setQuotaType(string $QuotaType) Set <p>Quota type</p><p>Valid values:</p><ul><li>Image: AIGC image generation task</li><li>Video: AIGC video generation task</li><li>Text: AIGC text generation task</li></ul>
 * @method string getApiToken() Obtain <p>This parameter is valid only when QuotaLimit=Text. It is used to select the ApiToken for quota limiting.</p>
 * @method void setApiToken(string $ApiToken) Set <p>This parameter is valid only when QuotaLimit=Text. It is used to select the ApiToken for quota limiting.</p>
 * @method integer getQuotaLimit() Obtain <p>Task quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
 * @method void setQuotaLimit(integer $QuotaLimit) Set <p>Task quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
 * @method integer getUsage() Obtain <p>Used quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
 * @method void setUsage(integer $Usage) Set <p>Used quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
 * @method string getQuotaPeriod() Obtain <p>Quota reset cycle.</p><p>Valid values:</p><ul><li>Day: Reset daily.</li><li>Month: Reset on a specified day each month.</li><li>Total: Never reset. The QuotaLimit parameter is the total quota.</li></ul>
 * @method void setQuotaPeriod(string $QuotaPeriod) Set <p>Quota reset cycle.</p><p>Valid values:</p><ul><li>Day: Reset daily.</li><li>Month: Reset on a specified day each month.</li><li>Total: Never reset. The QuotaLimit parameter is the total quota.</li></ul>
 * @method integer getResetDay() Obtain <p>Reset date of the monthly quota. This parameter is valid only when QuotaPeriod=Month.</p><p>If the selected date does not exist in the current month, the quota is reset at 00:00 on the 1st day of the next month.</p>
 * @method void setResetDay(integer $ResetDay) Set <p>Reset date of the monthly quota. This parameter is valid only when QuotaPeriod=Month.</p><p>If the selected date does not exist in the current month, the quota is reset at 00:00 on the 1st day of the next month.</p>
 * @method string getModelQuotaSwitch() Obtain <p>Whether to enable quota setting by model</p><p>Valid values:</p><ul><li>ON: Enable</li><li>OFF: Disable</li></ul><p>Default value: OFF</p>
 * @method void setModelQuotaSwitch(string $ModelQuotaSwitch) Set <p>Whether to enable quota setting by model</p><p>Valid values:</p><ul><li>ON: Enable</li><li>OFF: Disable</li></ul><p>Default value: OFF</p>
 * @method array getModelQuotas() Obtain <p>Quota set by model. This parameter is valid only when ModelQuotaSwitch=ON.</p>
 * @method void setModelQuotas(array $ModelQuotas) Set <p>Quota set by model. This parameter is valid only when ModelQuotaSwitch=ON.</p>
 */
class AigcQuotaItem extends AbstractModel
{
    /**
     * @var string <p>Quota type</p><p>Valid values:</p><ul><li>Image: AIGC image generation task</li><li>Video: AIGC video generation task</li><li>Text: AIGC text generation task</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>This parameter is valid only when QuotaLimit=Text. It is used to select the ApiToken for quota limiting.</p>
     */
    public $ApiToken;

    /**
     * @var integer <p>Task quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
     */
    public $QuotaLimit;

    /**
     * @var integer <p>Used quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
     */
    public $Usage;

    /**
     * @var string <p>Quota reset cycle.</p><p>Valid values:</p><ul><li>Day: Reset daily.</li><li>Month: Reset on a specified day each month.</li><li>Total: Never reset. The QuotaLimit parameter is the total quota.</li></ul>
     */
    public $QuotaPeriod;

    /**
     * @var integer <p>Reset date of the monthly quota. This parameter is valid only when QuotaPeriod=Month.</p><p>If the selected date does not exist in the current month, the quota is reset at 00:00 on the 1st day of the next month.</p>
     */
    public $ResetDay;

    /**
     * @var string <p>Whether to enable quota setting by model</p><p>Valid values:</p><ul><li>ON: Enable</li><li>OFF: Disable</li></ul><p>Default value: OFF</p>
     */
    public $ModelQuotaSwitch;

    /**
     * @var array <p>Quota set by model. This parameter is valid only when ModelQuotaSwitch=ON.</p>
     */
    public $ModelQuotas;

    /**
     * @param string $QuotaType <p>Quota type</p><p>Valid values:</p><ul><li>Image: AIGC image generation task</li><li>Video: AIGC video generation task</li><li>Text: AIGC text generation task</li></ul>
     * @param string $ApiToken <p>This parameter is valid only when QuotaLimit=Text. It is used to select the ApiToken for quota limiting.</p>
     * @param integer $QuotaLimit <p>Task quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
     * @param integer $Usage <p>Used quota</p><p>Unit:</p><ul><li>When QuotaLimit=Image, the unit is images</li><li>When QuotaLimit=Video, the unit is seconds</li><li>When QuotaLimit=Text, the unit is tokens</li></ul>
     * @param string $QuotaPeriod <p>Quota reset cycle.</p><p>Valid values:</p><ul><li>Day: Reset daily.</li><li>Month: Reset on a specified day each month.</li><li>Total: Never reset. The QuotaLimit parameter is the total quota.</li></ul>
     * @param integer $ResetDay <p>Reset date of the monthly quota. This parameter is valid only when QuotaPeriod=Month.</p><p>If the selected date does not exist in the current month, the quota is reset at 00:00 on the 1st day of the next month.</p>
     * @param string $ModelQuotaSwitch <p>Whether to enable quota setting by model</p><p>Valid values:</p><ul><li>ON: Enable</li><li>OFF: Disable</li></ul><p>Default value: OFF</p>
     * @param array $ModelQuotas <p>Quota set by model. This parameter is valid only when ModelQuotaSwitch=ON.</p>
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
        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("ApiToken",$param) and $param["ApiToken"] !== null) {
            $this->ApiToken = $param["ApiToken"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = $param["QuotaLimit"];
        }

        if (array_key_exists("Usage",$param) and $param["Usage"] !== null) {
            $this->Usage = $param["Usage"];
        }

        if (array_key_exists("QuotaPeriod",$param) and $param["QuotaPeriod"] !== null) {
            $this->QuotaPeriod = $param["QuotaPeriod"];
        }

        if (array_key_exists("ResetDay",$param) and $param["ResetDay"] !== null) {
            $this->ResetDay = $param["ResetDay"];
        }

        if (array_key_exists("ModelQuotaSwitch",$param) and $param["ModelQuotaSwitch"] !== null) {
            $this->ModelQuotaSwitch = $param["ModelQuotaSwitch"];
        }

        if (array_key_exists("ModelQuotas",$param) and $param["ModelQuotas"] !== null) {
            $this->ModelQuotas = [];
            foreach ($param["ModelQuotas"] as $key => $value){
                $obj = new AigcModelQuotaWithUsage();
                $obj->deserialize($value);
                array_push($this->ModelQuotas, $obj);
            }
        }
    }
}
