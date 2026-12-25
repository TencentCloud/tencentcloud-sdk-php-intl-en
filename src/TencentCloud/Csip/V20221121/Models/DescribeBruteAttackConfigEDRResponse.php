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
 * DescribeBruteAttackConfigEDR response structure.
 *
 * @method array getRules() Obtain <p>Currently effective gear selection of the custom rule (judgment rules), 1-5 rules; when IsDefault=true, it is the subset shown for the default rule set (3 rules by default)</p>
 * @method void setRules(array $Rules) Set <p>Currently effective gear selection of the custom rule (judgment rules), 1-5 rules; when IsDefault=true, it is the subset shown for the default rule set (3 rules by default)</p>
 * @method integer getBanByRule() Obtain <p>Custom rule blocking switch: 0-off 1-on</p>
 * @method void setBanByRule(integer $BanByRule) Set <p>Custom rule blocking switch: 0-off 1-on</p>
 * @method integer getBanBlackIp() Obtain <p>Built-in block IP blocking switch: 0-off 1-on</p>
 * @method void setBanBlackIp(integer $BanBlackIp) Set <p>Built-in block IP blocking switch: 0-off 1-on</p>
 * @method integer getBanVulIp() Obtain <p>Built-in vulnerability IP blocking switch: 0 - off, 1 - on</p>
 * @method void setBanVulIp(integer $BanVulIp) Set <p>Built-in vulnerability IP blocking switch: 0 - off, 1 - on</p>
 * @method integer getBanTtl() Obtain <p>Blocking duration, in seconds; default value is 3600 when IsDefault=true</p>
 * @method void setBanTtl(integer $BanTtl) Set <p>Blocking duration, in seconds; default value is 3600 when IsDefault=true</p>
 * @method integer getCustomScope() Obtain <p>Asset scope where the custom rule takes effect: 0 - specified hosts (hit by CustomQuuids or CustomTagIds) 1 - all hosts</p>
 * @method void setCustomScope(integer $CustomScope) Set <p>Asset scope where the custom rule takes effect: 0 - specified hosts (hit by CustomQuuids or CustomTagIds) 1 - all hosts</p>
 * @method array getCustomQuuids() Obtain <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
 * @method void setCustomQuuids(array $CustomQuuids) Set <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
 * @method array getCustomExcludeQuuids() Obtain <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
 * @method void setCustomExcludeQuuids(array $CustomExcludeQuuids) Set <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
 * @method array getCustomTagIds() Obtain <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
 * @method void setCustomTagIds(array $CustomTagIds) Set <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
 * @method integer getSystemScope() Obtain <p>Asset scope where the built-in rule takes effect: 0 - specified hosts (hit by SystemQuuids or SystemTagIds) 1 - all hosts</p>
 * @method void setSystemScope(integer $SystemScope) Set <p>Asset scope where the built-in rule takes effect: 0 - specified hosts (hit by SystemQuuids or SystemTagIds) 1 - all hosts</p>
 * @method array getSystemQuuids() Obtain <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
 * @method void setSystemQuuids(array $SystemQuuids) Set <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
 * @method array getSystemExcludeQuuids() Obtain <p>Built-in rule - remove Host QUUID list, highest priority, effective for all SystemScope</p>
 * @method void setSystemExcludeQuuids(array $SystemExcludeQuuids) Set <p>Built-in rule - remove Host QUUID list, highest priority, effective for all SystemScope</p>
 * @method array getSystemTagIds() Obtain <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is in OR relationship with SystemQuuids)</p>
 * @method void setSystemTagIds(array $SystemTagIds) Set <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is in OR relationship with SystemQuuids)</p>
 * @method boolean getIsDefault() Obtain <p>true indicates the tenant has never saved judgment rules, and Rules and BanTtl are default values (not stored). false indicates the saved configuration in the database</p>
 * @method void setIsDefault(boolean $IsDefault) Set <p>true indicates the tenant has never saved judgment rules, and Rules and BanTtl are default values (not stored). false indicates the saved configuration in the database</p>
 * @method string getModifyTime() Obtain <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
 * @method integer getOpenSmartMode() Obtain <p>Whether intelligent allowlisting is enabled</p><p>Enumeration values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
 * @method void setOpenSmartMode(integer $OpenSmartMode) Set <p>Whether intelligent allowlisting is enabled</p><p>Enumeration values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class DescribeBruteAttackConfigEDRResponse extends AbstractModel
{
    /**
     * @var array <p>Currently effective gear selection of the custom rule (judgment rules), 1-5 rules; when IsDefault=true, it is the subset shown for the default rule set (3 rules by default)</p>
     */
    public $Rules;

    /**
     * @var integer <p>Custom rule blocking switch: 0-off 1-on</p>
     */
    public $BanByRule;

    /**
     * @var integer <p>Built-in block IP blocking switch: 0-off 1-on</p>
     */
    public $BanBlackIp;

    /**
     * @var integer <p>Built-in vulnerability IP blocking switch: 0 - off, 1 - on</p>
     */
    public $BanVulIp;

    /**
     * @var integer <p>Blocking duration, in seconds; default value is 3600 when IsDefault=true</p>
     */
    public $BanTtl;

    /**
     * @var integer <p>Asset scope where the custom rule takes effect: 0 - specified hosts (hit by CustomQuuids or CustomTagIds) 1 - all hosts</p>
     */
    public $CustomScope;

    /**
     * @var array <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
     */
    public $CustomQuuids;

    /**
     * @var array <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
     */
    public $CustomExcludeQuuids;

    /**
     * @var array <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
     */
    public $CustomTagIds;

    /**
     * @var integer <p>Asset scope where the built-in rule takes effect: 0 - specified hosts (hit by SystemQuuids or SystemTagIds) 1 - all hosts</p>
     */
    public $SystemScope;

    /**
     * @var array <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
     */
    public $SystemQuuids;

    /**
     * @var array <p>Built-in rule - remove Host QUUID list, highest priority, effective for all SystemScope</p>
     */
    public $SystemExcludeQuuids;

    /**
     * @var array <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is in OR relationship with SystemQuuids)</p>
     */
    public $SystemTagIds;

    /**
     * @var boolean <p>true indicates the tenant has never saved judgment rules, and Rules and BanTtl are default values (not stored). false indicates the saved configuration in the database</p>
     */
    public $IsDefault;

    /**
     * @var string <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
     */
    public $ModifyTime;

    /**
     * @var integer <p>Whether intelligent allowlisting is enabled</p><p>Enumeration values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
     */
    public $OpenSmartMode;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param array $Rules <p>Currently effective gear selection of the custom rule (judgment rules), 1-5 rules; when IsDefault=true, it is the subset shown for the default rule set (3 rules by default)</p>
     * @param integer $BanByRule <p>Custom rule blocking switch: 0-off 1-on</p>
     * @param integer $BanBlackIp <p>Built-in block IP blocking switch: 0-off 1-on</p>
     * @param integer $BanVulIp <p>Built-in vulnerability IP blocking switch: 0 - off, 1 - on</p>
     * @param integer $BanTtl <p>Blocking duration, in seconds; default value is 3600 when IsDefault=true</p>
     * @param integer $CustomScope <p>Asset scope where the custom rule takes effect: 0 - specified hosts (hit by CustomQuuids or CustomTagIds) 1 - all hosts</p>
     * @param array $CustomQuuids <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
     * @param array $CustomExcludeQuuids <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
     * @param array $CustomTagIds <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
     * @param integer $SystemScope <p>Asset scope where the built-in rule takes effect: 0 - specified hosts (hit by SystemQuuids or SystemTagIds) 1 - all hosts</p>
     * @param array $SystemQuuids <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
     * @param array $SystemExcludeQuuids <p>Built-in rule - remove Host QUUID list, highest priority, effective for all SystemScope</p>
     * @param array $SystemTagIds <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is in OR relationship with SystemQuuids)</p>
     * @param boolean $IsDefault <p>true indicates the tenant has never saved judgment rules, and Rules and BanTtl are default values (not stored). false indicates the saved configuration in the database</p>
     * @param string $ModifyTime <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
     * @param integer $OpenSmartMode <p>Whether intelligent allowlisting is enabled</p><p>Enumeration values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
     * @param string $RequestId The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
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
        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new BruteAttackConfigRuleEDR();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("BanByRule",$param) and $param["BanByRule"] !== null) {
            $this->BanByRule = $param["BanByRule"];
        }

        if (array_key_exists("BanBlackIp",$param) and $param["BanBlackIp"] !== null) {
            $this->BanBlackIp = $param["BanBlackIp"];
        }

        if (array_key_exists("BanVulIp",$param) and $param["BanVulIp"] !== null) {
            $this->BanVulIp = $param["BanVulIp"];
        }

        if (array_key_exists("BanTtl",$param) and $param["BanTtl"] !== null) {
            $this->BanTtl = $param["BanTtl"];
        }

        if (array_key_exists("CustomScope",$param) and $param["CustomScope"] !== null) {
            $this->CustomScope = $param["CustomScope"];
        }

        if (array_key_exists("CustomQuuids",$param) and $param["CustomQuuids"] !== null) {
            $this->CustomQuuids = $param["CustomQuuids"];
        }

        if (array_key_exists("CustomExcludeQuuids",$param) and $param["CustomExcludeQuuids"] !== null) {
            $this->CustomExcludeQuuids = $param["CustomExcludeQuuids"];
        }

        if (array_key_exists("CustomTagIds",$param) and $param["CustomTagIds"] !== null) {
            $this->CustomTagIds = $param["CustomTagIds"];
        }

        if (array_key_exists("SystemScope",$param) and $param["SystemScope"] !== null) {
            $this->SystemScope = $param["SystemScope"];
        }

        if (array_key_exists("SystemQuuids",$param) and $param["SystemQuuids"] !== null) {
            $this->SystemQuuids = $param["SystemQuuids"];
        }

        if (array_key_exists("SystemExcludeQuuids",$param) and $param["SystemExcludeQuuids"] !== null) {
            $this->SystemExcludeQuuids = $param["SystemExcludeQuuids"];
        }

        if (array_key_exists("SystemTagIds",$param) and $param["SystemTagIds"] !== null) {
            $this->SystemTagIds = $param["SystemTagIds"];
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("OpenSmartMode",$param) and $param["OpenSmartMode"] !== null) {
            $this->OpenSmartMode = $param["OpenSmartMode"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
