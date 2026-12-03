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
 * Data returned by querying the order list of sub-customers
 *
 * @method string getBigDealId() Obtain <p>Large order number.</p>
 * @method void setBigDealId(string $BigDealId) Set <p>Large order number.</p>
 * @method string getOrderId() Obtain <p>Sub-order number.</p>
 * @method void setOrderId(string $OrderId) Set <p>Sub-order number.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getPayTime() Obtain <p>Payment time.</p>
 * @method void setPayTime(string $PayTime) Set <p>Payment time.</p>
 * @method integer getStatus() Obtain <p>Order status.</p><p>Valid values:</p><ul><li>1: Unpaid</li><li>2: Processing</li><li>5: Completed</li><li>7: Canceled</li><li>8: Expired</li></ul>
 * @method void setStatus(integer $Status) Set <p>Order status.</p><p>Valid values:</p><ul><li>1: Unpaid</li><li>2: Processing</li><li>5: Completed</li><li>7: Canceled</li><li>8: Expired</li></ul>
 * @method string getAction() Obtain <p>Transaction type.</p><p>Valid values:</p><ul><li>prePurchase: Prepaid new purchase</li><li>preUpgrade: Prepaid upgrade</li><li>preDowngrade: Prepaid downgrade</li><li>preRenew: Prepaid renewal</li><li>preRefund: Prepaid refund</li><li>preModifyBand: Prepaid bandwidth adjustment</li><li>postPurchase: Postpaid new purchase</li><li>postModify: Postpaid configuration change</li></ul>
 * @method void setAction(string $Action) Set <p>Transaction type.</p><p>Valid values:</p><ul><li>prePurchase: Prepaid new purchase</li><li>preUpgrade: Prepaid upgrade</li><li>preDowngrade: Prepaid downgrade</li><li>preRenew: Prepaid renewal</li><li>preRefund: Prepaid refund</li><li>preModifyBand: Prepaid bandwidth adjustment</li><li>postPurchase: Postpaid new purchase</li><li>postModify: Postpaid configuration change</li></ul>
 * @method integer getPayMode() Obtain <p>Billing mode.</p><p>Valid values:</p><ul><li>0: Postpaid</li><li>1: Prepaid</li><li>2: Reserved instance</li><li>5: Spot instance</li></ul>
 * @method void setPayMode(integer $PayMode) Set <p>Billing mode.</p><p>Valid values:</p><ul><li>0: Postpaid</li><li>1: Prepaid</li><li>2: Reserved instance</li><li>5: Spot instance</li></ul>
 * @method integer getPayerUin() Obtain <p>Payer uin.</p>
 * @method void setPayerUin(integer $PayerUin) Set <p>Payer uin.</p>
 * @method integer getOwnerUin() Obtain <p>Order owner uin.</p>
 * @method void setOwnerUin(integer $OwnerUin) Set <p>Order owner uin.</p>
 * @method integer getAdminUin() Obtain <p>Group management uin.</p>
 * @method void setAdminUin(integer $AdminUin) Set <p>Group management uin.</p>
 * @method integer getOperatorUin() Obtain <p>Operator.</p>
 * @method void setOperatorUin(integer $OperatorUin) Set <p>Operator.</p>
 * @method string getProductCode() Obtain <p>Product code.</p>
 * @method void setProductCode(string $ProductCode) Set <p>Product code.</p>
 * @method string getProductName() Obtain <p>Product code name.</p>
 * @method void setProductName(string $ProductName) Set <p>Product code name.</p>
 * @method string getSubProductCode() Obtain <p>Subproduct code.</p>
 * @method void setSubProductCode(string $SubProductCode) Set <p>Subproduct code.</p>
 * @method string getSubProductName() Obtain <p>Subproduct code name.</p>
 * @method void setSubProductName(string $SubProductName) Set <p>Subproduct code name.</p>
 * @method string getResourceId() Obtain <p>Resource id.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource id.</p>
 * @method array getProductInfo() Obtain <p>Product details.</p>
 * @method void setProductInfo(array $ProductInfo) Set <p>Product details.</p>
 * @method string getTimeSpan() Obtain <p>Duration.</p>
 * @method void setTimeSpan(string $TimeSpan) Set <p>Duration.</p>
 * @method string getTimeUnit() Obtain <p>Time unit.</p>
 * @method void setTimeUnit(string $TimeUnit) Set <p>Time unit.</p>
 * @method string getCurrency() Obtain <p>Currency.</p>
 * @method void setCurrency(string $Currency) Set <p>Currency.</p>
 * @method string getOriginalCost() Obtain <p>Original price.</p>
 * @method void setOriginalCost(string $OriginalCost) Set <p>Original price.</p>
 * @method string getDiscountCost() Obtain <p>Discounted price.</p>
 * @method void setDiscountCost(string $DiscountCost) Set <p>Discounted price.</p>
 * @method string getVoucherDecline() Obtain <p>Voucher expense.</p>
 * @method void setVoucherDecline(string $VoucherDecline) Set <p>Voucher expense.</p>
 * @method string getTax() Obtain <p>Tax.</p>
 * @method void setTax(string $Tax) Set <p>Tax.</p>
 * @method string getTotalCost() Obtain <p>Total amount.</p>
 * @method void setTotalCost(string $TotalCost) Set <p>Total amount.</p>
 */
class CustomerOrderData extends AbstractModel
{
    /**
     * @var string <p>Large order number.</p>
     */
    public $BigDealId;

    /**
     * @var string <p>Sub-order number.</p>
     */
    public $OrderId;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Payment time.</p>
     */
    public $PayTime;

    /**
     * @var integer <p>Order status.</p><p>Valid values:</p><ul><li>1: Unpaid</li><li>2: Processing</li><li>5: Completed</li><li>7: Canceled</li><li>8: Expired</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Transaction type.</p><p>Valid values:</p><ul><li>prePurchase: Prepaid new purchase</li><li>preUpgrade: Prepaid upgrade</li><li>preDowngrade: Prepaid downgrade</li><li>preRenew: Prepaid renewal</li><li>preRefund: Prepaid refund</li><li>preModifyBand: Prepaid bandwidth adjustment</li><li>postPurchase: Postpaid new purchase</li><li>postModify: Postpaid configuration change</li></ul>
     */
    public $Action;

    /**
     * @var integer <p>Billing mode.</p><p>Valid values:</p><ul><li>0: Postpaid</li><li>1: Prepaid</li><li>2: Reserved instance</li><li>5: Spot instance</li></ul>
     */
    public $PayMode;

    /**
     * @var integer <p>Payer uin.</p>
     */
    public $PayerUin;

    /**
     * @var integer <p>Order owner uin.</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>Group management uin.</p>
     */
    public $AdminUin;

    /**
     * @var integer <p>Operator.</p>
     */
    public $OperatorUin;

    /**
     * @var string <p>Product code.</p>
     */
    public $ProductCode;

    /**
     * @var string <p>Product code name.</p>
     */
    public $ProductName;

    /**
     * @var string <p>Subproduct code.</p>
     */
    public $SubProductCode;

    /**
     * @var string <p>Subproduct code name.</p>
     */
    public $SubProductName;

    /**
     * @var string <p>Resource id.</p>
     */
    public $ResourceId;

    /**
     * @var array <p>Product details.</p>
     */
    public $ProductInfo;

    /**
     * @var string <p>Duration.</p>
     */
    public $TimeSpan;

    /**
     * @var string <p>Time unit.</p>
     */
    public $TimeUnit;

    /**
     * @var string <p>Currency.</p>
     */
    public $Currency;

    /**
     * @var string <p>Original price.</p>
     */
    public $OriginalCost;

    /**
     * @var string <p>Discounted price.</p>
     */
    public $DiscountCost;

    /**
     * @var string <p>Voucher expense.</p>
     */
    public $VoucherDecline;

    /**
     * @var string <p>Tax.</p>
     */
    public $Tax;

    /**
     * @var string <p>Total amount.</p>
     */
    public $TotalCost;

    /**
     * @param string $BigDealId <p>Large order number.</p>
     * @param string $OrderId <p>Sub-order number.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $PayTime <p>Payment time.</p>
     * @param integer $Status <p>Order status.</p><p>Valid values:</p><ul><li>1: Unpaid</li><li>2: Processing</li><li>5: Completed</li><li>7: Canceled</li><li>8: Expired</li></ul>
     * @param string $Action <p>Transaction type.</p><p>Valid values:</p><ul><li>prePurchase: Prepaid new purchase</li><li>preUpgrade: Prepaid upgrade</li><li>preDowngrade: Prepaid downgrade</li><li>preRenew: Prepaid renewal</li><li>preRefund: Prepaid refund</li><li>preModifyBand: Prepaid bandwidth adjustment</li><li>postPurchase: Postpaid new purchase</li><li>postModify: Postpaid configuration change</li></ul>
     * @param integer $PayMode <p>Billing mode.</p><p>Valid values:</p><ul><li>0: Postpaid</li><li>1: Prepaid</li><li>2: Reserved instance</li><li>5: Spot instance</li></ul>
     * @param integer $PayerUin <p>Payer uin.</p>
     * @param integer $OwnerUin <p>Order owner uin.</p>
     * @param integer $AdminUin <p>Group management uin.</p>
     * @param integer $OperatorUin <p>Operator.</p>
     * @param string $ProductCode <p>Product code.</p>
     * @param string $ProductName <p>Product code name.</p>
     * @param string $SubProductCode <p>Subproduct code.</p>
     * @param string $SubProductName <p>Subproduct code name.</p>
     * @param string $ResourceId <p>Resource id.</p>
     * @param array $ProductInfo <p>Product details.</p>
     * @param string $TimeSpan <p>Duration.</p>
     * @param string $TimeUnit <p>Time unit.</p>
     * @param string $Currency <p>Currency.</p>
     * @param string $OriginalCost <p>Original price.</p>
     * @param string $DiscountCost <p>Discounted price.</p>
     * @param string $VoucherDecline <p>Voucher expense.</p>
     * @param string $Tax <p>Tax.</p>
     * @param string $TotalCost <p>Total amount.</p>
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
        if (array_key_exists("BigDealId",$param) and $param["BigDealId"] !== null) {
            $this->BigDealId = $param["BigDealId"];
        }

        if (array_key_exists("OrderId",$param) and $param["OrderId"] !== null) {
            $this->OrderId = $param["OrderId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("PayTime",$param) and $param["PayTime"] !== null) {
            $this->PayTime = $param["PayTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Action",$param) and $param["Action"] !== null) {
            $this->Action = $param["Action"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("PayerUin",$param) and $param["PayerUin"] !== null) {
            $this->PayerUin = $param["PayerUin"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("AdminUin",$param) and $param["AdminUin"] !== null) {
            $this->AdminUin = $param["AdminUin"];
        }

        if (array_key_exists("OperatorUin",$param) and $param["OperatorUin"] !== null) {
            $this->OperatorUin = $param["OperatorUin"];
        }

        if (array_key_exists("ProductCode",$param) and $param["ProductCode"] !== null) {
            $this->ProductCode = $param["ProductCode"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("SubProductCode",$param) and $param["SubProductCode"] !== null) {
            $this->SubProductCode = $param["SubProductCode"];
        }

        if (array_key_exists("SubProductName",$param) and $param["SubProductName"] !== null) {
            $this->SubProductName = $param["SubProductName"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ProductInfo",$param) and $param["ProductInfo"] !== null) {
            $this->ProductInfo = [];
            foreach ($param["ProductInfo"] as $key => $value){
                $obj = new ProductInfo();
                $obj->deserialize($value);
                array_push($this->ProductInfo, $obj);
            }
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("OriginalCost",$param) and $param["OriginalCost"] !== null) {
            $this->OriginalCost = $param["OriginalCost"];
        }

        if (array_key_exists("DiscountCost",$param) and $param["DiscountCost"] !== null) {
            $this->DiscountCost = $param["DiscountCost"];
        }

        if (array_key_exists("VoucherDecline",$param) and $param["VoucherDecline"] !== null) {
            $this->VoucherDecline = $param["VoucherDecline"];
        }

        if (array_key_exists("Tax",$param) and $param["Tax"] !== null) {
            $this->Tax = $param["Tax"];
        }

        if (array_key_exists("TotalCost",$param) and $param["TotalCost"] !== null) {
            $this->TotalCost = $param["TotalCost"];
        }
    }
}
