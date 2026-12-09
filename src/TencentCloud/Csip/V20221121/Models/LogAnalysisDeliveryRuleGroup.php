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
 * A single delivery rule group: a batch of log subtypes delivered to one destination. A rule group has no ID, and the array index is its number.
 *
 * @method array getLogSubCategory() Obtain <p>Log subcategories delivered by this group.</p>
 * @method void setLogSubCategory(array $LogSubCategory) Set <p>Log subcategories delivered by this group.</p>
 * @method integer getIsAllSubCategory() Obtain <p>Whether to deliver all subcategories under this category. 0: No; 1: Yes.</p>
 * @method void setIsAllSubCategory(integer $IsAllSubCategory) Set <p>Whether to deliver all subcategories under this category. 0: No; 1: Yes.</p>
 * @method string getRegion() Obtain <p>Target region.</p>
 * @method void setRegion(string $Region) Set <p>Target region.</p>
 * @method string getLogsetId() Obtain <p>Logset ID.</p>
 * @method void setLogsetId(string $LogsetId) Set <p>Logset ID.</p>
 * @method string getLogsetName() Obtain <p>Logset name.</p>
 * @method void setLogsetName(string $LogsetName) Set <p>Logset name.</p>
 * @method string getTopicId() Obtain <p>Kafka TopicId / CLS TopicId</p>
 * @method void setTopicId(string $TopicId) Set <p>Kafka TopicId / CLS TopicId</p>
 * @method string getTopicName() Obtain <p>Kafka TopicName</p>
 * @method void setTopicName(string $TopicName) Set <p>Kafka TopicName</p>
 * @method string getInstanceId() Obtain <p>CLS delivery task ID. Read-only field, ignored when writing.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>CLS delivery task ID. Read-only field, ignored when writing.</p>
 * @method integer getDeliveryStatus() Obtain <p>Delivery status of this rule group. Read-only field, ignored when writing.</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) Set <p>Delivery status of this rule group. Read-only field, ignored when writing.</p>
 * @method string getErrorInfo() Obtain <p>Error message of this rule group. Read-only field, ignored when writing.</p>
 * @method void setErrorInfo(string $ErrorInfo) Set <p>Error message of this rule group. Read-only field, ignored when writing.</p>
 * @method string getUpdateTime() Obtain <p>Last updated time. Read-only field, ignored when writing.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Last updated time. Read-only field, ignored when writing.</p>
 */
class LogAnalysisDeliveryRuleGroup extends AbstractModel
{
    /**
     * @var array <p>Log subcategories delivered by this group.</p>
     */
    public $LogSubCategory;

    /**
     * @var integer <p>Whether to deliver all subcategories under this category. 0: No; 1: Yes.</p>
     */
    public $IsAllSubCategory;

    /**
     * @var string <p>Target region.</p>
     */
    public $Region;

    /**
     * @var string <p>Logset ID.</p>
     */
    public $LogsetId;

    /**
     * @var string <p>Logset name.</p>
     */
    public $LogsetName;

    /**
     * @var string <p>Kafka TopicId / CLS TopicId</p>
     */
    public $TopicId;

    /**
     * @var string <p>Kafka TopicName</p>
     */
    public $TopicName;

    /**
     * @var string <p>CLS delivery task ID. Read-only field, ignored when writing.</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>Delivery status of this rule group. Read-only field, ignored when writing.</p>
     */
    public $DeliveryStatus;

    /**
     * @var string <p>Error message of this rule group. Read-only field, ignored when writing.</p>
     */
    public $ErrorInfo;

    /**
     * @var string <p>Last updated time. Read-only field, ignored when writing.</p>
     */
    public $UpdateTime;

    /**
     * @param array $LogSubCategory <p>Log subcategories delivered by this group.</p>
     * @param integer $IsAllSubCategory <p>Whether to deliver all subcategories under this category. 0: No; 1: Yes.</p>
     * @param string $Region <p>Target region.</p>
     * @param string $LogsetId <p>Logset ID.</p>
     * @param string $LogsetName <p>Logset name.</p>
     * @param string $TopicId <p>Kafka TopicId / CLS TopicId</p>
     * @param string $TopicName <p>Kafka TopicName</p>
     * @param string $InstanceId <p>CLS delivery task ID. Read-only field, ignored when writing.</p>
     * @param integer $DeliveryStatus <p>Delivery status of this rule group. Read-only field, ignored when writing.</p>
     * @param string $ErrorInfo <p>Error message of this rule group. Read-only field, ignored when writing.</p>
     * @param string $UpdateTime <p>Last updated time. Read-only field, ignored when writing.</p>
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
        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = $param["LogSubCategory"];
        }

        if (array_key_exists("IsAllSubCategory",$param) and $param["IsAllSubCategory"] !== null) {
            $this->IsAllSubCategory = $param["IsAllSubCategory"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("LogsetId",$param) and $param["LogsetId"] !== null) {
            $this->LogsetId = $param["LogsetId"];
        }

        if (array_key_exists("LogsetName",$param) and $param["LogsetName"] !== null) {
            $this->LogsetName = $param["LogsetName"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("DeliveryStatus",$param) and $param["DeliveryStatus"] !== null) {
            $this->DeliveryStatus = $param["DeliveryStatus"];
        }

        if (array_key_exists("ErrorInfo",$param) and $param["ErrorInfo"] !== null) {
            $this->ErrorInfo = $param["ErrorInfo"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
