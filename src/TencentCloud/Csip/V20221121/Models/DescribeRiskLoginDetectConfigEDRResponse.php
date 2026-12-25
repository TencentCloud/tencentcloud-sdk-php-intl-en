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
 * DescribeRiskLoginDetectConfigEDR response structure.
 *
 * @method integer getOverseasIPEnable() Obtain <p>Overseas IP login switch: 0 - off, 1 - on</p>
 * @method void setOverseasIPEnable(integer $OverseasIPEnable) Set <p>Overseas IP login switch: 0 - off, 1 - on</p>
 * @method integer getOverseasIPLevel() Obtain <p>Overseas IP logon alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method void setOverseasIPLevel(integer $OverseasIPLevel) Set <p>Overseas IP logon alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method integer getUnusualAreaEnable() Obtain <p>IP unusual location switch: 0-off 1-on</p>
 * @method void setUnusualAreaEnable(integer $UnusualAreaEnable) Set <p>IP unusual location switch: 0-off 1-on</p>
 * @method integer getUnusualAreaLevel() Obtain <p>Alarm level for IP login from an unusual location: 0: high risk, 1: notification, 2: medium risk, 3: low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method void setUnusualAreaLevel(integer $UnusualAreaLevel) Set <p>Alarm level for IP login from an unusual location: 0: high risk, 1: notification, 2: medium risk, 3: low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method integer getOffWorkTimeEnable() Obtain <p>Non-working hours login switch: 0-off 1-on</p>
 * @method void setOffWorkTimeEnable(integer $OffWorkTimeEnable) Set <p>Non-working hours login switch: 0-off 1-on</p>
 * @method integer getOffWorkTimeLevel() Obtain <p>Non-working time login alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method void setOffWorkTimeLevel(integer $OffWorkTimeLevel) Set <p>Non-working time login alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
 * @method string getWorkTimeStart() Obtain <p>Valid working hours start from, HH:MM (00:00-23:59)</p>
 * @method void setWorkTimeStart(string $WorkTimeStart) Set <p>Valid working hours start from, HH:MM (00:00-23:59)</p>
 * @method string getWorkTimeEnd() Obtain <p>Valid working hours end at, HH:MM (00:00-23:59)</p>
 * @method void setWorkTimeEnd(string $WorkTimeEnd) Set <p>Valid working hours end at, HH:MM (00:00-23:59)</p>
 * @method string getWorkDays() Obtain <p>Effective week, separate with commas 1-7 (1=Monday). An empty string means all</p>
 * @method void setWorkDays(string $WorkDays) Set <p>Effective week, separate with commas 1-7 (1=Monday). An empty string means all</p>
 * @method integer getAutoLearnEnable() Obtain <p>Login baseline automatic learning switch: 0-off 1-on</p>
 * @method void setAutoLearnEnable(integer $AutoLearnEnable) Set <p>Login baseline automatic learning switch: 0-off 1-on</p>
 * @method integer getScope() Obtain <p>Effective asset scope: 0 - specified hosts (Quuids or TagIds hit) 1 - all hosts</p>
 * @method void setScope(integer $Scope) Set <p>Effective asset scope: 0 - specified hosts (Quuids or TagIds hit) 1 - all hosts</p>
 * @method array getQuuids() Obtain <p>Selected host QUUID list (valid when Scope=0)</p>
 * @method void setQuuids(array $Quuids) Set <p>Selected host QUUID list (valid when Scope=0)</p>
 * @method array getExcludeQuuids() Obtain <p>Host QUUID removal list, highest priority, takes effect for ALL scopes</p>
 * @method void setExcludeQuuids(array $ExcludeQuuids) Set <p>Host QUUID removal list, highest priority, takes effect for ALL scopes</p>
 * @method array getTagIds() Obtain <p>Security center tag ID list (OR with Quuids when Scope=0)</p>
 * @method void setTagIds(array $TagIds) Set <p>Security center tag ID list (OR with Quuids when Scope=0)</p>
 * @method boolean getIsDefault() Obtain <p>true indicates the tenant has no configuration record, and this response is a default configuration constructed by payment level (not saved to the database); false indicates a saved configuration in the database</p>
 * @method void setIsDefault(boolean $IsDefault) Set <p>true indicates the tenant has no configuration record, and this response is a default configuration constructed by payment level (not saved to the database); false indicates a saved configuration in the database</p>
 * @method string getModifyTime() Obtain <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class DescribeRiskLoginDetectConfigEDRResponse extends AbstractModel
{
    /**
     * @var integer <p>Overseas IP login switch: 0 - off, 1 - on</p>
     */
    public $OverseasIPEnable;

    /**
     * @var integer <p>Overseas IP logon alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     */
    public $OverseasIPLevel;

    /**
     * @var integer <p>IP unusual location switch: 0-off 1-on</p>
     */
    public $UnusualAreaEnable;

    /**
     * @var integer <p>Alarm level for IP login from an unusual location: 0: high risk, 1: notification, 2: medium risk, 3: low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     */
    public $UnusualAreaLevel;

    /**
     * @var integer <p>Non-working hours login switch: 0-off 1-on</p>
     */
    public $OffWorkTimeEnable;

    /**
     * @var integer <p>Non-working time login alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     */
    public $OffWorkTimeLevel;

    /**
     * @var string <p>Valid working hours start from, HH:MM (00:00-23:59)</p>
     */
    public $WorkTimeStart;

    /**
     * @var string <p>Valid working hours end at, HH:MM (00:00-23:59)</p>
     */
    public $WorkTimeEnd;

    /**
     * @var string <p>Effective week, separate with commas 1-7 (1=Monday). An empty string means all</p>
     */
    public $WorkDays;

    /**
     * @var integer <p>Login baseline automatic learning switch: 0-off 1-on</p>
     */
    public $AutoLearnEnable;

    /**
     * @var integer <p>Effective asset scope: 0 - specified hosts (Quuids or TagIds hit) 1 - all hosts</p>
     */
    public $Scope;

    /**
     * @var array <p>Selected host QUUID list (valid when Scope=0)</p>
     */
    public $Quuids;

    /**
     * @var array <p>Host QUUID removal list, highest priority, takes effect for ALL scopes</p>
     */
    public $ExcludeQuuids;

    /**
     * @var array <p>Security center tag ID list (OR with Quuids when Scope=0)</p>
     */
    public $TagIds;

    /**
     * @var boolean <p>true indicates the tenant has no configuration record, and this response is a default configuration constructed by payment level (not saved to the database); false indicates a saved configuration in the database</p>
     */
    public $IsDefault;

    /**
     * @var string <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
     */
    public $ModifyTime;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param integer $OverseasIPEnable <p>Overseas IP login switch: 0 - off, 1 - on</p>
     * @param integer $OverseasIPLevel <p>Overseas IP logon alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     * @param integer $UnusualAreaEnable <p>IP unusual location switch: 0-off 1-on</p>
     * @param integer $UnusualAreaLevel <p>Alarm level for IP login from an unusual location: 0: high risk, 1: notification, 2: medium risk, 3: low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     * @param integer $OffWorkTimeEnable <p>Non-working hours login switch: 0-off 1-on</p>
     * @param integer $OffWorkTimeLevel <p>Non-working time login alarm level: 0 high risk, 1 notification, 2 medium risk, 3 low risk</p><p>Enumeration values:</p><ul><li>0: High risk</li><li>1: Notification</li><li>2: Medium risk</li><li>3: Low risk</li></ul>
     * @param string $WorkTimeStart <p>Valid working hours start from, HH:MM (00:00-23:59)</p>
     * @param string $WorkTimeEnd <p>Valid working hours end at, HH:MM (00:00-23:59)</p>
     * @param string $WorkDays <p>Effective week, separate with commas 1-7 (1=Monday). An empty string means all</p>
     * @param integer $AutoLearnEnable <p>Login baseline automatic learning switch: 0-off 1-on</p>
     * @param integer $Scope <p>Effective asset scope: 0 - specified hosts (Quuids or TagIds hit) 1 - all hosts</p>
     * @param array $Quuids <p>Selected host QUUID list (valid when Scope=0)</p>
     * @param array $ExcludeQuuids <p>Host QUUID removal list, highest priority, takes effect for ALL scopes</p>
     * @param array $TagIds <p>Security center tag ID list (OR with Quuids when Scope=0)</p>
     * @param boolean $IsDefault <p>true indicates the tenant has no configuration record, and this response is a default configuration constructed by payment level (not saved to the database); false indicates a saved configuration in the database</p>
     * @param string $ModifyTime <p>Last modification time (YYYY-MM-DD HH:MM:SS). It is an empty string when IsDefault=true.</p>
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
        if (array_key_exists("OverseasIPEnable",$param) and $param["OverseasIPEnable"] !== null) {
            $this->OverseasIPEnable = $param["OverseasIPEnable"];
        }

        if (array_key_exists("OverseasIPLevel",$param) and $param["OverseasIPLevel"] !== null) {
            $this->OverseasIPLevel = $param["OverseasIPLevel"];
        }

        if (array_key_exists("UnusualAreaEnable",$param) and $param["UnusualAreaEnable"] !== null) {
            $this->UnusualAreaEnable = $param["UnusualAreaEnable"];
        }

        if (array_key_exists("UnusualAreaLevel",$param) and $param["UnusualAreaLevel"] !== null) {
            $this->UnusualAreaLevel = $param["UnusualAreaLevel"];
        }

        if (array_key_exists("OffWorkTimeEnable",$param) and $param["OffWorkTimeEnable"] !== null) {
            $this->OffWorkTimeEnable = $param["OffWorkTimeEnable"];
        }

        if (array_key_exists("OffWorkTimeLevel",$param) and $param["OffWorkTimeLevel"] !== null) {
            $this->OffWorkTimeLevel = $param["OffWorkTimeLevel"];
        }

        if (array_key_exists("WorkTimeStart",$param) and $param["WorkTimeStart"] !== null) {
            $this->WorkTimeStart = $param["WorkTimeStart"];
        }

        if (array_key_exists("WorkTimeEnd",$param) and $param["WorkTimeEnd"] !== null) {
            $this->WorkTimeEnd = $param["WorkTimeEnd"];
        }

        if (array_key_exists("WorkDays",$param) and $param["WorkDays"] !== null) {
            $this->WorkDays = $param["WorkDays"];
        }

        if (array_key_exists("AutoLearnEnable",$param) and $param["AutoLearnEnable"] !== null) {
            $this->AutoLearnEnable = $param["AutoLearnEnable"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Quuids",$param) and $param["Quuids"] !== null) {
            $this->Quuids = $param["Quuids"];
        }

        if (array_key_exists("ExcludeQuuids",$param) and $param["ExcludeQuuids"] !== null) {
            $this->ExcludeQuuids = $param["ExcludeQuuids"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
