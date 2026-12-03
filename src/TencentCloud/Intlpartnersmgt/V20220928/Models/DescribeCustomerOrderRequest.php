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
namespace TencentCloud\Intlpartnersmgt\V20220928\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCustomerOrder request structure.
 *
 * @method string getStartTime() Obtain <p>Start point of the query time window. Filter by order `create_time`. Must be in the same year as `end_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-07-23 15:04:05</p>
 * @method void setStartTime(string $StartTime) Set <p>Start point of the query time window. Filter by order `create_time`. Must be in the same year as `end_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-07-23 15:04:05</p>
 * @method string getEndTime() Obtain <p>End point of the query time window. Filter by order `create_time`. Must be in the same year as `start_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-10-22 15:04:05</p>
 * @method void setEndTime(string $EndTime) Set <p>End point of the query time window. Filter by order `create_time`. Must be in the same year as `start_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-10-22 15:04:05</p>
 * @method integer getCustomerUin() Obtain <p>UIN of the queried sub-customer.</p>
 * @method void setCustomerUin(integer $CustomerUin) Set <p>UIN of the queried sub-customer.</p>
 * @method string getCustomerUinType() Obtain <p>Sub-customer type: `Customer` = direct sub-customer, `ResellerCustomer` = indirect sub-customer (sub-customer under a second-level distributor). Only a master distributor can pass `ResellerCustomer`; otherwise, no permission is returned. A sub-customer does not need to pass this parameter when querying itself.</p><p>Valid values:</p><ul><li>`Customer`: direct sub-customer</li><li>`ResellerCustomer`: indirect sub-customer</li></ul>
 * @method void setCustomerUinType(string $CustomerUinType) Set <p>Sub-customer type: `Customer` = direct sub-customer, `ResellerCustomer` = indirect sub-customer (sub-customer under a second-level distributor). Only a master distributor can pass `ResellerCustomer`; otherwise, no permission is returned. A sub-customer does not need to pass this parameter when querying itself.</p><p>Valid values:</p><ul><li>`Customer`: direct sub-customer</li><li>`ResellerCustomer`: indirect sub-customer</li></ul>
 * @method integer getPageSize() Obtain <p>Number of entries per page.</p><p>Value range: [1, 200]</p><p>Default value: 10</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of entries per page.</p><p>Value range: [1, 200]</p><p>Default value: 10</p>
 * @method integer getPage() Obtain <p>Page number.</p>
 * @method void setPage(integer $Page) Set <p>Page number.</p>
 * @method array getStatus() Obtain <p>Order display status. Multiple values are supported with OR: 1 = unpaid, 2 = processing, 5 = completed, 6 = refunded, 7 = canceled, 8 = expired, 9 = shipment failed and refunded. Passing other values returns a parameter error.</p>
 * @method void setStatus(array $Status) Set <p>Order display status. Multiple values are supported with OR: 1 = unpaid, 2 = processing, 5 = completed, 6 = refunded, 7 = canceled, 8 = expired, 9 = shipment failed and refunded. Passing other values returns a parameter error.</p>
 * @method string getOrderId() Obtain <p>Sub-order number.</p>
 * @method void setOrderId(string $OrderId) Set <p>Sub-order number.</p>
 * @method string getBigDealId() Obtain <p>Main order number.</p>
 * @method void setBigDealId(string $BigDealId) Set <p>Main order number.</p>
 */
class DescribeCustomerOrderRequest extends AbstractModel
{
    /**
     * @var string <p>Start point of the query time window. Filter by order `create_time`. Must be in the same year as `end_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-07-23 15:04:05</p>
     */
    public $StartTime;

    /**
     * @var string <p>End point of the query time window. Filter by order `create_time`. Must be in the same year as `start_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-10-22 15:04:05</p>
     */
    public $EndTime;

    /**
     * @var integer <p>UIN of the queried sub-customer.</p>
     */
    public $CustomerUin;

    /**
     * @var string <p>Sub-customer type: `Customer` = direct sub-customer, `ResellerCustomer` = indirect sub-customer (sub-customer under a second-level distributor). Only a master distributor can pass `ResellerCustomer`; otherwise, no permission is returned. A sub-customer does not need to pass this parameter when querying itself.</p><p>Valid values:</p><ul><li>`Customer`: direct sub-customer</li><li>`ResellerCustomer`: indirect sub-customer</li></ul>
     */
    public $CustomerUinType;

    /**
     * @var integer <p>Number of entries per page.</p><p>Value range: [1, 200]</p><p>Default value: 10</p>
     */
    public $PageSize;

    /**
     * @var integer <p>Page number.</p>
     */
    public $Page;

    /**
     * @var array <p>Order display status. Multiple values are supported with OR: 1 = unpaid, 2 = processing, 5 = completed, 6 = refunded, 7 = canceled, 8 = expired, 9 = shipment failed and refunded. Passing other values returns a parameter error.</p>
     */
    public $Status;

    /**
     * @var string <p>Sub-order number.</p>
     */
    public $OrderId;

    /**
     * @var string <p>Main order number.</p>
     */
    public $BigDealId;

    /**
     * @param string $StartTime <p>Start point of the query time window. Filter by order `create_time`. Must be in the same year as `end_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-07-23 15:04:05</p>
     * @param string $EndTime <p>End point of the query time window. Filter by order `create_time`. Must be in the same year as `start_time`.</p><p>Parameter format: Time format yyyy-MM-dd HH:mm:ss, for example, 2026-10-22 15:04:05</p>
     * @param integer $CustomerUin <p>UIN of the queried sub-customer.</p>
     * @param string $CustomerUinType <p>Sub-customer type: `Customer` = direct sub-customer, `ResellerCustomer` = indirect sub-customer (sub-customer under a second-level distributor). Only a master distributor can pass `ResellerCustomer`; otherwise, no permission is returned. A sub-customer does not need to pass this parameter when querying itself.</p><p>Valid values:</p><ul><li>`Customer`: direct sub-customer</li><li>`ResellerCustomer`: indirect sub-customer</li></ul>
     * @param integer $PageSize <p>Number of entries per page.</p><p>Value range: [1, 200]</p><p>Default value: 10</p>
     * @param integer $Page <p>Page number.</p>
     * @param array $Status <p>Order display status. Multiple values are supported with OR: 1 = unpaid, 2 = processing, 5 = completed, 6 = refunded, 7 = canceled, 8 = expired, 9 = shipment failed and refunded. Passing other values returns a parameter error.</p>
     * @param string $OrderId <p>Sub-order number.</p>
     * @param string $BigDealId <p>Main order number.</p>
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
        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("CustomerUin",$param) and $param["CustomerUin"] !== null) {
            $this->CustomerUin = $param["CustomerUin"];
        }

        if (array_key_exists("CustomerUinType",$param) and $param["CustomerUinType"] !== null) {
            $this->CustomerUinType = $param["CustomerUinType"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Page",$param) and $param["Page"] !== null) {
            $this->Page = $param["Page"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("OrderId",$param) and $param["OrderId"] !== null) {
            $this->OrderId = $param["OrderId"];
        }

        if (array_key_exists("BigDealId",$param) and $param["BigDealId"] !== null) {
            $this->BigDealId = $param["BigDealId"];
        }
    }
}
