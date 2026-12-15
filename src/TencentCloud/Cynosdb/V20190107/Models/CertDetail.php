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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Certificate details
 *
 * @method string getCertId() Obtain <p>Certificate ID</p>
 * @method void setCertId(string $CertId) Set <p>Certificate ID</p>
 * @method string getAlias() Obtain <p>Certificate alias</p>
 * @method void setAlias(string $Alias) Set <p>Certificate alias</p>
 * @method string getDomain() Obtain <p>Primary domain bound to the certificate</p>
 * @method void setDomain(string $Domain) Set <p>Primary domain bound to the certificate</p>
 * @method string getSource() Obtain <p>Certificate source</p>
 * @method void setSource(string $Source) Set <p>Certificate source</p>
 * @method integer getEndTime() Obtain <p>Expiration time (second-level timestamp)</p><p>Unit: second</p>
 * @method void setEndTime(integer $EndTime) Set <p>Expiration time (second-level timestamp)</p><p>Unit: second</p>
 * @method integer getRemainDays() Obtain <p>Remaining days before certificate expiration</p>
 * @method void setRemainDays(integer $RemainDays) Set <p>Remaining days before certificate expiration</p>
 * @method integer getCertStatus() Obtain <p>Certificate status. 1 indicates approved.</p>
 * @method void setCertStatus(integer $CertStatus) Set <p>Certificate status. 1 indicates approved.</p>
 */
class CertDetail extends AbstractModel
{
    /**
     * @var string <p>Certificate ID</p>
     */
    public $CertId;

    /**
     * @var string <p>Certificate alias</p>
     */
    public $Alias;

    /**
     * @var string <p>Primary domain bound to the certificate</p>
     */
    public $Domain;

    /**
     * @var string <p>Certificate source</p>
     */
    public $Source;

    /**
     * @var integer <p>Expiration time (second-level timestamp)</p><p>Unit: second</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Remaining days before certificate expiration</p>
     */
    public $RemainDays;

    /**
     * @var integer <p>Certificate status. 1 indicates approved.</p>
     */
    public $CertStatus;

    /**
     * @param string $CertId <p>Certificate ID</p>
     * @param string $Alias <p>Certificate alias</p>
     * @param string $Domain <p>Primary domain bound to the certificate</p>
     * @param string $Source <p>Certificate source</p>
     * @param integer $EndTime <p>Expiration time (second-level timestamp)</p><p>Unit: second</p>
     * @param integer $RemainDays <p>Remaining days before certificate expiration</p>
     * @param integer $CertStatus <p>Certificate status. 1 indicates approved.</p>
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
        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("RemainDays",$param) and $param["RemainDays"] !== null) {
            $this->RemainDays = $param["RemainDays"];
        }

        if (array_key_exists("CertStatus",$param) and $param["CertStatus"] !== null) {
            $this->CertStatus = $param["CertStatus"];
        }
    }
}
