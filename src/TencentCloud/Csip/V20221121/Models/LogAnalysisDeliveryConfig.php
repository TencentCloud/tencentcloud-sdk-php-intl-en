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
 * Delivery Details
 *
 * @method string getProduct() Obtain <p>Product name</p>
 * @method void setProduct(string $Product) Set <p>Product name</p>
 * @method string getLogCategory() Obtain <p>Log category.</p>
 * @method void setLogCategory(string $LogCategory) Set <p>Log category.</p>
 * @method integer getSwitch() Obtain <p>Delivery switch. 1: Enabled. 0: Disabled.</p>
 * @method void setSwitch(integer $Switch) Set <p>Delivery switch. 1: Enabled. 0: Disabled.</p>
 * @method string getTopicName() Obtain <p>topic name.</p>
 * @method void setTopicName(string $TopicName) Set <p>topic name.</p>
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method array getLogSubCategory() Obtain <p>Log subcategory.</p>
 * @method void setLogSubCategory(array $LogSubCategory) Set <p>Log subcategory.</p>
 * @method integer getIsAllSubCategory() Obtain <p>Whether to include all categories.</p>
 * @method void setIsAllSubCategory(integer $IsAllSubCategory) Set <p>Whether to include all categories.</p>
 * @method string getTopicId() Obtain <p>Log topic ID.</p>
 * @method void setTopicId(string $TopicId) Set <p>Log topic ID.</p>
 * @method string getRegion() Obtain <p>Region.</p>
 * @method void setRegion(string $Region) Set <p>Region.</p>
 * @method string getLogsetName() Obtain <p>Log name.</p>
 * @method void setLogsetName(string $LogsetName) Set <p>Log name.</p>
 * @method string getLogsetId() Obtain <p>Logset ID.</p>
 * @method void setLogsetId(string $LogsetId) Set <p>Logset ID.</p>
 * @method array getUin() Obtain <p>List of source account UINs.</p>
 * @method void setUin(array $Uin) Set <p>List of source account UINs.</p>
 * @method array getMemberId() Obtain <p>Member IDs corresponding to the delivery configuration.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member IDs corresponding to the delivery configuration.</p>
 * @method integer getDeliveryStatus() Obtain <p>Delivery status. 1: Normal. 2: With errors. 3: Failed.</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) Set <p>Delivery status. 1: Normal. 2: With errors. 3: Failed.</p>
 * @method string getErrorInfo() Obtain <p>Error information.</p>
 * @method void setErrorInfo(string $ErrorInfo) Set <p>Error information.</p>
 * @method string getUpdateTime() Obtain <p>Last update time (read-only field).</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Last update time (read-only field).</p>
 * @method array getAppId() Obtain <p>List of source account AppIDs.</p>
 * @method void setAppId(array $AppId) Set <p>List of source account AppIDs.</p>
 */
class LogAnalysisDeliveryConfig extends AbstractModel
{
    /**
     * @var string <p>Product name</p>
     */
    public $Product;

    /**
     * @var string <p>Log category.</p>
     */
    public $LogCategory;

    /**
     * @var integer <p>Delivery switch. 1: Enabled. 0: Disabled.</p>
     */
    public $Switch;

    /**
     * @var string <p>topic name.</p>
     */
    public $TopicName;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var array <p>Log subcategory.</p>
     */
    public $LogSubCategory;

    /**
     * @var integer <p>Whether to include all categories.</p>
     */
    public $IsAllSubCategory;

    /**
     * @var string <p>Log topic ID.</p>
     */
    public $TopicId;

    /**
     * @var string <p>Region.</p>
     */
    public $Region;

    /**
     * @var string <p>Log name.</p>
     */
    public $LogsetName;

    /**
     * @var string <p>Logset ID.</p>
     */
    public $LogsetId;

    /**
     * @var array <p>List of source account UINs.</p>
     */
    public $Uin;

    /**
     * @var array <p>Member IDs corresponding to the delivery configuration.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Delivery status. 1: Normal. 2: With errors. 3: Failed.</p>
     */
    public $DeliveryStatus;

    /**
     * @var string <p>Error information.</p>
     */
    public $ErrorInfo;

    /**
     * @var string <p>Last update time (read-only field).</p>
     */
    public $UpdateTime;

    /**
     * @var array <p>List of source account AppIDs.</p>
     */
    public $AppId;

    /**
     * @param string $Product <p>Product name</p>
     * @param string $LogCategory <p>Log category.</p>
     * @param integer $Switch <p>Delivery switch. 1: Enabled. 0: Disabled.</p>
     * @param string $TopicName <p>topic name.</p>
     * @param string $InstanceId <p>Instance ID.</p>
     * @param array $LogSubCategory <p>Log subcategory.</p>
     * @param integer $IsAllSubCategory <p>Whether to include all categories.</p>
     * @param string $TopicId <p>Log topic ID.</p>
     * @param string $Region <p>Region.</p>
     * @param string $LogsetName <p>Log name.</p>
     * @param string $LogsetId <p>Logset ID.</p>
     * @param array $Uin <p>List of source account UINs.</p>
     * @param array $MemberId <p>Member IDs corresponding to the delivery configuration.</p>
     * @param integer $DeliveryStatus <p>Delivery status. 1: Normal. 2: With errors. 3: Failed.</p>
     * @param string $ErrorInfo <p>Error information.</p>
     * @param string $UpdateTime <p>Last update time (read-only field).</p>
     * @param array $AppId <p>List of source account AppIDs.</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("LogCategory",$param) and $param["LogCategory"] !== null) {
            $this->LogCategory = $param["LogCategory"];
        }

        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = $param["LogSubCategory"];
        }

        if (array_key_exists("IsAllSubCategory",$param) and $param["IsAllSubCategory"] !== null) {
            $this->IsAllSubCategory = $param["IsAllSubCategory"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("LogsetName",$param) and $param["LogsetName"] !== null) {
            $this->LogsetName = $param["LogsetName"];
        }

        if (array_key_exists("LogsetId",$param) and $param["LogsetId"] !== null) {
            $this->LogsetId = $param["LogsetId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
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

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }
    }
}
