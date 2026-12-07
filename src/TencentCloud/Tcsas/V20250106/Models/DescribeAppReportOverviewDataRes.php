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
 * Response of the superapp overview API.
 *
 * @method integer getMAU() Obtain <p>Number of monthly active users (MAU).</p>
 * @method void setMAU(integer $MAU) Set <p>Number of monthly active users (MAU).</p>
 * @method integer getMNPNum() Obtain <p>Number of created mini programs and mini games.</p>
 * @method void setMNPNum(integer $MNPNum) Set <p>Number of created mini programs and mini games.</p>
 * @method integer getOnlineMNPNum() Obtain <p>Number of released mini programs and mini games.</p>
 * @method void setOnlineMNPNum(integer $OnlineMNPNum) Set <p>Number of released mini programs and mini games.</p>
 */
class DescribeAppReportOverviewDataRes extends AbstractModel
{
    /**
     * @var integer <p>Number of monthly active users (MAU).</p>
     */
    public $MAU;

    /**
     * @var integer <p>Number of created mini programs and mini games.</p>
     */
    public $MNPNum;

    /**
     * @var integer <p>Number of released mini programs and mini games.</p>
     */
    public $OnlineMNPNum;

    /**
     * @param integer $MAU <p>Number of monthly active users (MAU).</p>
     * @param integer $MNPNum <p>Number of created mini programs and mini games.</p>
     * @param integer $OnlineMNPNum <p>Number of released mini programs and mini games.</p>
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
        if (array_key_exists("MAU",$param) and $param["MAU"] !== null) {
            $this->MAU = $param["MAU"];
        }

        if (array_key_exists("MNPNum",$param) and $param["MNPNum"] !== null) {
            $this->MNPNum = $param["MNPNum"];
        }

        if (array_key_exists("OnlineMNPNum",$param) and $param["OnlineMNPNum"] !== null) {
            $this->OnlineMNPNum = $param["OnlineMNPNum"];
        }
    }
}
