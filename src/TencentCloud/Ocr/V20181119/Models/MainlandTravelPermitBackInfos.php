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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Back side fields of Mainland Travel Permits for Hong Kong, Macao and Taiwan Residents
 *
 * @method string getType() Obtain String ID Type, e.g., Mainland Travel Permit for Taiwan Residents, Mainland Travel Permit for Hong Kong and Macao Residents
 * @method void setType(string $Type) Set String ID Type, e.g., Mainland Travel Permit for Taiwan Residents, Mainland Travel Permit for Hong Kong and Macao Residents
 * @method string getName() Obtain Chinese Name on the back side of the card
 * @method void setName(string $Name) Set Chinese Name on the back side of the card
 * @method string getIDNumber() Obtain ID Number on the back side of the card
 * @method void setIDNumber(string $IDNumber) Set ID Number on the back side of the card
 * @method string getHistoryNumber() Obtain Previous Permit Number
 * @method void setHistoryNumber(string $HistoryNumber) Set Previous Permit Number
 */
class MainlandTravelPermitBackInfos extends AbstractModel
{
    /**
     * @var string String ID Type, e.g., Mainland Travel Permit for Taiwan Residents, Mainland Travel Permit for Hong Kong and Macao Residents
     */
    public $Type;

    /**
     * @var string Chinese Name on the back side of the card
     */
    public $Name;

    /**
     * @var string ID Number on the back side of the card
     */
    public $IDNumber;

    /**
     * @var string Previous Permit Number
     */
    public $HistoryNumber;

    /**
     * @param string $Type String ID Type, e.g., Mainland Travel Permit for Taiwan Residents, Mainland Travel Permit for Hong Kong and Macao Residents
     * @param string $Name Chinese Name on the back side of the card
     * @param string $IDNumber ID Number on the back side of the card
     * @param string $HistoryNumber Previous Permit Number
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("IDNumber",$param) and $param["IDNumber"] !== null) {
            $this->IDNumber = $param["IDNumber"];
        }

        if (array_key_exists("HistoryNumber",$param) and $param["HistoryNumber"] !== null) {
            $this->HistoryNumber = $param["HistoryNumber"];
        }
    }
}
