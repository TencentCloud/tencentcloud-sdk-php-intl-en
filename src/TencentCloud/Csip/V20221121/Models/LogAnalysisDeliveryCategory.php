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
 * Delivery configuration of a log category
 *
 * @method string getProduct() Obtain <p>Product name.</p>
 * @method void setProduct(string $Product) Set <p>Product name.</p>
 * @method string getLogCategory() Obtain <p>Log category.</p>
 * @method void setLogCategory(string $LogCategory) Set <p>Log category.</p>
 * @method integer getSwitch() Obtain <p>Category-level shipping switch. 0: Disabled; 1: Enabled.</p>
 * @method void setSwitch(integer $Switch) Set <p>Category-level shipping switch. 0: Disabled; 1: Enabled.</p>
 * @method integer getDeliveryStatus() Obtain <p>Category-level aggregation shipping status. Read-only field, ignored when writing. 0: Not configured; 1: Normal; 2: Abnormal; 4: Disabled.</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) Set <p>Category-level aggregation shipping status. Read-only field, ignored when writing. 0: Not configured; 1: Normal; 2: Abnormal; 4: Disabled.</p>
 * @method array getRuleGroups() Obtain <p>All shipping rule groups under this category. The request is the complete set: Rule groups that exist in the database but are not submitted this time will be deleted.</p>
 * @method void setRuleGroups(array $RuleGroups) Set <p>All shipping rule groups under this category. The request is the complete set: Rule groups that exist in the database but are not submitted this time will be deleted.</p>
 */
class LogAnalysisDeliveryCategory extends AbstractModel
{
    /**
     * @var string <p>Product name.</p>
     */
    public $Product;

    /**
     * @var string <p>Log category.</p>
     */
    public $LogCategory;

    /**
     * @var integer <p>Category-level shipping switch. 0: Disabled; 1: Enabled.</p>
     */
    public $Switch;

    /**
     * @var integer <p>Category-level aggregation shipping status. Read-only field, ignored when writing. 0: Not configured; 1: Normal; 2: Abnormal; 4: Disabled.</p>
     */
    public $DeliveryStatus;

    /**
     * @var array <p>All shipping rule groups under this category. The request is the complete set: Rule groups that exist in the database but are not submitted this time will be deleted.</p>
     */
    public $RuleGroups;

    /**
     * @param string $Product <p>Product name.</p>
     * @param string $LogCategory <p>Log category.</p>
     * @param integer $Switch <p>Category-level shipping switch. 0: Disabled; 1: Enabled.</p>
     * @param integer $DeliveryStatus <p>Category-level aggregation shipping status. Read-only field, ignored when writing. 0: Not configured; 1: Normal; 2: Abnormal; 4: Disabled.</p>
     * @param array $RuleGroups <p>All shipping rule groups under this category. The request is the complete set: Rule groups that exist in the database but are not submitted this time will be deleted.</p>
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

        if (array_key_exists("DeliveryStatus",$param) and $param["DeliveryStatus"] !== null) {
            $this->DeliveryStatus = $param["DeliveryStatus"];
        }

        if (array_key_exists("RuleGroups",$param) and $param["RuleGroups"] !== null) {
            $this->RuleGroups = [];
            foreach ($param["RuleGroups"] as $key => $value){
                $obj = new LogAnalysisDeliveryRuleGroup();
                $obj->deserialize($value);
                array_push($this->RuleGroups, $obj);
            }
        }
    }
}
