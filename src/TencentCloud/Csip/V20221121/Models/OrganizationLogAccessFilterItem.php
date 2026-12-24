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
 * A filter condition for group member log access
 *
 * @method string getName() Obtain <p>Filter field. Multiple filter conditions are in an AND relationship. Common is in an OR relationship among Uin, NickName, and MemberId.</p>
Valid values:
Common: searches Uin, NickName, and MemberId simultaneously.
Uin: root account UIN.
NickName: account nickname.
MemberId: member ID.
AppId:AppId
NodeName: department name.
 * @method void setName(string $Name) Set <p>Filter field. Multiple filter conditions are in an AND relationship. Common is in an OR relationship among Uin, NickName, and MemberId.</p>
Valid values:
Common: searches Uin, NickName, and MemberId simultaneously.
Uin: root account UIN.
NickName: account nickname.
MemberId: member ID.
AppId:AppId
NodeName: department name.
 * @method array getValues() Obtain <p>Filter value.</p>
 * @method void setValues(array $Values) Set <p>Filter value.</p>
 * @method integer getOperatorType() Obtain <p>Comparison method.</p>
Valid values:
1: Equal to.
6: Not equal to.
7: In list.
8: Not in list.
9: Fuzzy match.
13: Non-fuzzy match.
 * @method void setOperatorType(integer $OperatorType) Set <p>Comparison method.</p>
Valid values:
1: Equal to.
6: Not equal to.
7: In list.
8: Not in list.
9: Fuzzy match.
13: Non-fuzzy match.
 */
class OrganizationLogAccessFilterItem extends AbstractModel
{
    /**
     * @var string <p>Filter field. Multiple filter conditions are in an AND relationship. Common is in an OR relationship among Uin, NickName, and MemberId.</p>
Valid values:
Common: searches Uin, NickName, and MemberId simultaneously.
Uin: root account UIN.
NickName: account nickname.
MemberId: member ID.
AppId:AppId
NodeName: department name.
     */
    public $Name;

    /**
     * @var array <p>Filter value.</p>
     */
    public $Values;

    /**
     * @var integer <p>Comparison method.</p>
Valid values:
1: Equal to.
6: Not equal to.
7: In list.
8: Not in list.
9: Fuzzy match.
13: Non-fuzzy match.
     */
    public $OperatorType;

    /**
     * @param string $Name <p>Filter field. Multiple filter conditions are in an AND relationship. Common is in an OR relationship among Uin, NickName, and MemberId.</p>
Valid values:
Common: searches Uin, NickName, and MemberId simultaneously.
Uin: root account UIN.
NickName: account nickname.
MemberId: member ID.
AppId:AppId
NodeName: department name.
     * @param array $Values <p>Filter value.</p>
     * @param integer $OperatorType <p>Comparison method.</p>
Valid values:
1: Equal to.
6: Not equal to.
7: In list.
8: Not in list.
9: Fuzzy match.
13: Non-fuzzy match.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }

        if (array_key_exists("OperatorType",$param) and $param["OperatorType"] !== null) {
            $this->OperatorType = $param["OperatorType"];
        }
    }
}
