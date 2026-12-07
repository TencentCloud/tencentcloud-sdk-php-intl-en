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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Entry in the device ranking of a superapp.
 *
 * @method integer getDeviceNum() Obtain <p>Number of active devices.</p>
 * @method void setDeviceNum(integer $DeviceNum) Set <p>Number of active devices.</p>
 * @method integer getMNPEngineType() Obtain <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method void setMNPEngineType(integer $MNPEngineType) Set <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method string getMNPId() Obtain <p>Mini program appid.</p>
 * @method void setMNPId(string $MNPId) Set <p>Mini program appid.</p>
 * @method string getMNPName() Obtain <p>Mini program name.</p>
 * @method void setMNPName(string $MNPName) Set <p>Mini program name.</p>
 * @method integer getRank() Obtain <p>Rank.</p>
 * @method void setRank(integer $Rank) Set <p>Rank.</p>
 */
class DescribeDeviceRankData extends AbstractModel
{
    /**
     * @var integer <p>Number of active devices.</p>
     */
    public $DeviceNum;

    /**
     * @var integer <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     */
    public $MNPEngineType;

    /**
     * @var string <p>Mini program appid.</p>
     */
    public $MNPId;

    /**
     * @var string <p>Mini program name.</p>
     */
    public $MNPName;

    /**
     * @var integer <p>Rank.</p>
     */
    public $Rank;

    /**
     * @param integer $DeviceNum <p>Number of active devices.</p>
     * @param integer $MNPEngineType <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     * @param string $MNPId <p>Mini program appid.</p>
     * @param string $MNPName <p>Mini program name.</p>
     * @param integer $Rank <p>Rank.</p>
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
        if (array_key_exists("DeviceNum",$param) and $param["DeviceNum"] !== null) {
            $this->DeviceNum = $param["DeviceNum"];
        }

        if (array_key_exists("MNPEngineType",$param) and $param["MNPEngineType"] !== null) {
            $this->MNPEngineType = $param["MNPEngineType"];
        }

        if (array_key_exists("MNPId",$param) and $param["MNPId"] !== null) {
            $this->MNPId = $param["MNPId"];
        }

        if (array_key_exists("MNPName",$param) and $param["MNPName"] !== null) {
            $this->MNPName = $param["MNPName"];
        }

        if (array_key_exists("Rank",$param) and $param["Rank"] !== null) {
            $this->Rank = $param["Rank"];
        }
    }
}
