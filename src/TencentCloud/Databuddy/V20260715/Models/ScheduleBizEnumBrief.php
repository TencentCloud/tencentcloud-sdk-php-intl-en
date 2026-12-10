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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Enumeration item statistics (such as the quantity distribution of running statuses and error codes)
 *
 * @method string getLabelKey() Obtain Enumeration tag key
 * @method void setLabelKey(string $LabelKey) Set Enumeration tag key
 * @method string getLabelValue() Obtain Enumeration tag value
 * @method void setLabelValue(string $LabelValue) Set Enumeration tag value
 * @method integer getCount() Obtain Number of enumeration item statistics
 * @method void setCount(integer $Count) Set Number of enumeration item statistics
 */
class ScheduleBizEnumBrief extends AbstractModel
{
    /**
     * @var string Enumeration tag key
     */
    public $LabelKey;

    /**
     * @var string Enumeration tag value
     */
    public $LabelValue;

    /**
     * @var integer Number of enumeration item statistics
     */
    public $Count;

    /**
     * @param string $LabelKey Enumeration tag key
     * @param string $LabelValue Enumeration tag value
     * @param integer $Count Number of enumeration item statistics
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
        if (array_key_exists("LabelKey",$param) and $param["LabelKey"] !== null) {
            $this->LabelKey = $param["LabelKey"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }
    }
}
