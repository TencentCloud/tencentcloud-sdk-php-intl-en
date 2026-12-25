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
 * ModifyBruteAttackConfigEDR request structure.
 *
 * @method array getRules() Obtain <p>Custom rule (determining rule) gear selection, 1-5 rules; each TimeRange takes values 1, 5, 10, 15, 20, 30, 60 and cannot be duplicated, LoginFailTimes is more than 0; full coverage by 5 gears, unused gears are set to 0</p>
 * @method void setRules(array $Rules) Set <p>Custom rule (determining rule) gear selection, 1-5 rules; each TimeRange takes values 1, 5, 10, 15, 20, 30, 60 and cannot be duplicated, LoginFailTimes is more than 0; full coverage by 5 gears, unused gears are set to 0</p>
 * @method integer getBanByRule() Obtain <p>Custom rule blocking switch: 0-off, 1-on</p>
 * @method void setBanByRule(integer $BanByRule) Set <p>Custom rule blocking switch: 0-off, 1-on</p>
 * @method integer getBanBlackIp() Obtain <p>Built-in block IP blocking switch: 0-off 1-on</p>
 * @method void setBanBlackIp(integer $BanBlackIp) Set <p>Built-in block IP blocking switch: 0-off 1-on</p>
 * @method integer getBanVulIp() Obtain <p>Built-in vulnerability IP blocking switch: 0-off 1-on</p>
 * @method void setBanVulIp(integer $BanVulIp) Set <p>Built-in vulnerability IP blocking switch: 0-off 1-on</p>
 * @method integer getBanTtl() Obtain <p>Default block duration, in seconds, minimum 300</p>
 * @method void setBanTtl(integer $BanTtl) Set <p>Default block duration, in seconds, minimum 300</p>
 * @method integer getCustomScope() Obtain <p>Asset scope where the custom rule takes effect: 0 - specified hosts; 1 - all hosts. When it is 0, CustomQuuids and CustomTagIds cannot be empty at the same time.</p>
 * @method void setCustomScope(integer $CustomScope) Set <p>Asset scope where the custom rule takes effect: 0 - specified hosts; 1 - all hosts. When it is 0, CustomQuuids and CustomTagIds cannot be empty at the same time.</p>
 * @method integer getSystemScope() Obtain <p>Built-in rule effective asset scope: 0-specified hosts 1-all hosts; when set to 0, SystemQuuids and SystemTagIds cannot be empty at the same time</p>
 * @method void setSystemScope(integer $SystemScope) Set <p>Built-in rule effective asset scope: 0-specified hosts 1-all hosts; when set to 0, SystemQuuids and SystemTagIds cannot be empty at the same time</p>
 * @method integer getOpenSmartMode() Obtain <p>Whether to enable intelligent allowlisting</p><p>Enumeration values:</p><ul><li>0: Off</li><li>1: On</li></ul>
 * @method void setOpenSmartMode(integer $OpenSmartMode) Set <p>Whether to enable intelligent allowlisting</p><p>Enumeration values:</p><ul><li>0: Off</li><li>1: On</li></ul>
 * @method array getMemberId() Obtain <p>Group account member id</p>
 * @method void setMemberId(array $MemberId) Set <p>Group account member id</p>
 * @method array getCustomQuuids() Obtain <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
 * @method void setCustomQuuids(array $CustomQuuids) Set <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
 * @method array getCustomExcludeQuuids() Obtain <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
 * @method void setCustomExcludeQuuids(array $CustomExcludeQuuids) Set <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
 * @method array getCustomTagIds() Obtain <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
 * @method void setCustomTagIds(array $CustomTagIds) Set <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
 * @method array getSystemQuuids() Obtain <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
 * @method void setSystemQuuids(array $SystemQuuids) Set <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
 * @method array getSystemExcludeQuuids() Obtain <p>Built-in rule - remove Host QUUID list, highest priority, takes effect for ALL SystemScope</p>
 * @method void setSystemExcludeQuuids(array $SystemExcludeQuuids) Set <p>Built-in rule - remove Host QUUID list, highest priority, takes effect for ALL SystemScope</p>
 * @method array getSystemTagIds() Obtain <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is OR with SystemQuuids)</p>
 * @method void setSystemTagIds(array $SystemTagIds) Set <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is OR with SystemQuuids)</p>
 */
class ModifyBruteAttackConfigEDRRequest extends AbstractModel
{
    /**
     * @var array <p>Custom rule (determining rule) gear selection, 1-5 rules; each TimeRange takes values 1, 5, 10, 15, 20, 30, 60 and cannot be duplicated, LoginFailTimes is more than 0; full coverage by 5 gears, unused gears are set to 0</p>
     */
    public $Rules;

    /**
     * @var integer <p>Custom rule blocking switch: 0-off, 1-on</p>
     */
    public $BanByRule;

    /**
     * @var integer <p>Built-in block IP blocking switch: 0-off 1-on</p>
     */
    public $BanBlackIp;

    /**
     * @var integer <p>Built-in vulnerability IP blocking switch: 0-off 1-on</p>
     */
    public $BanVulIp;

    /**
     * @var integer <p>Default block duration, in seconds, minimum 300</p>
     */
    public $BanTtl;

    /**
     * @var integer <p>Asset scope where the custom rule takes effect: 0 - specified hosts; 1 - all hosts. When it is 0, CustomQuuids and CustomTagIds cannot be empty at the same time.</p>
     */
    public $CustomScope;

    /**
     * @var integer <p>Built-in rule effective asset scope: 0-specified hosts 1-all hosts; when set to 0, SystemQuuids and SystemTagIds cannot be empty at the same time</p>
     */
    public $SystemScope;

    /**
     * @var integer <p>Whether to enable intelligent allowlisting</p><p>Enumeration values:</p><ul><li>0: Off</li><li>1: On</li></ul>
     */
    public $OpenSmartMode;

    /**
     * @var array <p>Group account member id</p>
     */
    public $MemberId;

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
     * @var array <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
     */
    public $SystemQuuids;

    /**
     * @var array <p>Built-in rule - remove Host QUUID list, highest priority, takes effect for ALL SystemScope</p>
     */
    public $SystemExcludeQuuids;

    /**
     * @var array <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is OR with SystemQuuids)</p>
     */
    public $SystemTagIds;

    /**
     * @param array $Rules <p>Custom rule (determining rule) gear selection, 1-5 rules; each TimeRange takes values 1, 5, 10, 15, 20, 30, 60 and cannot be duplicated, LoginFailTimes is more than 0; full coverage by 5 gears, unused gears are set to 0</p>
     * @param integer $BanByRule <p>Custom rule blocking switch: 0-off, 1-on</p>
     * @param integer $BanBlackIp <p>Built-in block IP blocking switch: 0-off 1-on</p>
     * @param integer $BanVulIp <p>Built-in vulnerability IP blocking switch: 0-off 1-on</p>
     * @param integer $BanTtl <p>Default block duration, in seconds, minimum 300</p>
     * @param integer $CustomScope <p>Asset scope where the custom rule takes effect: 0 - specified hosts; 1 - all hosts. When it is 0, CustomQuuids and CustomTagIds cannot be empty at the same time.</p>
     * @param integer $SystemScope <p>Built-in rule effective asset scope: 0-specified hosts 1-all hosts; when set to 0, SystemQuuids and SystemTagIds cannot be empty at the same time</p>
     * @param integer $OpenSmartMode <p>Whether to enable intelligent allowlisting</p><p>Enumeration values:</p><ul><li>0: Off</li><li>1: On</li></ul>
     * @param array $MemberId <p>Group account member id</p>
     * @param array $CustomQuuids <p>Custom rule - selected host QUUID list (valid when CustomScope=0)</p>
     * @param array $CustomExcludeQuuids <p>Custom rule - remove Host QUUID list, highest priority, effective for all CustomScope</p>
     * @param array $CustomTagIds <p>Custom rule - Security center tag ID list (when CustomScope=0, it is in OR relationship with CustomQuuids)</p>
     * @param array $SystemQuuids <p>Built-in rule - selected host QUUID list (valid when SystemScope=0)</p>
     * @param array $SystemExcludeQuuids <p>Built-in rule - remove Host QUUID list, highest priority, takes effect for ALL SystemScope</p>
     * @param array $SystemTagIds <p>Built-in rule - Security center tag ID list (when SystemScope=0, it is OR with SystemQuuids)</p>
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
                $obj = new BruteAttackConfigRuleEDRInput();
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

        if (array_key_exists("SystemScope",$param) and $param["SystemScope"] !== null) {
            $this->SystemScope = $param["SystemScope"];
        }

        if (array_key_exists("OpenSmartMode",$param) and $param["OpenSmartMode"] !== null) {
            $this->OpenSmartMode = $param["OpenSmartMode"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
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

        if (array_key_exists("SystemQuuids",$param) and $param["SystemQuuids"] !== null) {
            $this->SystemQuuids = $param["SystemQuuids"];
        }

        if (array_key_exists("SystemExcludeQuuids",$param) and $param["SystemExcludeQuuids"] !== null) {
            $this->SystemExcludeQuuids = $param["SystemExcludeQuuids"];
        }

        if (array_key_exists("SystemTagIds",$param) and $param["SystemTagIds"] !== null) {
            $this->SystemTagIds = $param["SystemTagIds"];
        }
    }
}
