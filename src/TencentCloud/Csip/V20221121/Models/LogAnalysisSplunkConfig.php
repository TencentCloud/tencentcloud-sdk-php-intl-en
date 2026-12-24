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
 * Configuration of the splunk delivery target.
 *
 * @method integer getNetworkType() Obtain <p>Network type. Valid values: 1 (private network) and 2 (public network).</p>
 * @method void setNetworkType(integer $NetworkType) Set <p>Network type. Valid values: 1 (private network) and 2 (public network).</p>
 * @method integer getServiceType() Obtain <p>Service type. Valid values: 1 (CLB), 2 (CVM), 3 (CCN), and 4 (Direct Connect gateway).</p>
 * @method void setServiceType(integer $ServiceType) Set <p>Service type. Valid values: 1 (CLB), 2 (CVM), 3 (CCN), and 4 (Direct Connect gateway).</p>
 * @method string getHECIp() Obtain <p>clbVip of HEC on the destination account side or public HEC IP.</p>
 * @method void setHECIp(string $HECIp) Set <p>clbVip of HEC on the destination account side or public HEC IP.</p>
 * @method integer getHECPort() Obtain <p>HEC port on the destination account side.</p>
 * @method void setHECPort(integer $HECPort) Set <p>HEC port on the destination account side.</p>
 * @method string getHECToken() Obtain <p>HEC Token</p>
 * @method void setHECToken(string $HECToken) Set <p>HEC Token</p>
 * @method string getCustomUri() Obtain <p>Custom URI.</p>
 * @method void setCustomUri(string $CustomUri) Set <p>Custom URI.</p>
 * @method string getSourceType() Obtain <p>Source type.</p>
 * @method void setSourceType(string $SourceType) Set <p>Source type.</p>
 * @method string getIndexName() Obtain <p>Index name.</p>
 * @method void setIndexName(string $IndexName) Set <p>Index name.</p>
 * @method string getSPLUNKUin() Obtain <p>Destination account UIN.</p>
 * @method void setSPLUNKUin(string $SPLUNKUin) Set <p>Destination account UIN.</p>
 * @method string getRegion() Obtain <p>Region.</p>
 * @method void setRegion(string $Region) Set <p>Region.</p>
 * @method string getZone() Obtain <p>Region.</p>
 * @method void setZone(string $Zone) Set <p>Region.</p>
 * @method string getAz() Obtain <p>AZ.</p>
 * @method void setAz(string $Az) Set <p>AZ.</p>
 * @method string getVpcId() Obtain <p>VPC.</p>
 * @method void setVpcId(string $VpcId) Set <p>VPC.</p>
 * @method integer getInstanceStatus() Obtain <p>Delivery status. 1: Healthy, 2: Warning, 3: Abnormal.</p>
 * @method void setInstanceStatus(integer $InstanceStatus) Set <p>Delivery status. 1: Healthy, 2: Warning, 3: Abnormal.</p>
 * @method integer getAuthType() Obtain <p>Authentication method. 0: None, 1: SSL.</p>
 * @method void setAuthType(integer $AuthType) Set <p>Authentication method. 0: None, 1: SSL.</p>
 * @method integer getEnableIndexer() Obtain <p>Whether to enable the indexer. 0/1</p>
 * @method void setEnableIndexer(integer $EnableIndexer) Set <p>Whether to enable the indexer. 0/1</p>
 * @method string getSource() Obtain <p>Data source.</p>
 * @method void setSource(string $Source) Set <p>Data source.</p>
 */
class LogAnalysisSplunkConfig extends AbstractModel
{
    /**
     * @var integer <p>Network type. Valid values: 1 (private network) and 2 (public network).</p>
     */
    public $NetworkType;

    /**
     * @var integer <p>Service type. Valid values: 1 (CLB), 2 (CVM), 3 (CCN), and 4 (Direct Connect gateway).</p>
     */
    public $ServiceType;

    /**
     * @var string <p>clbVip of HEC on the destination account side or public HEC IP.</p>
     */
    public $HECIp;

    /**
     * @var integer <p>HEC port on the destination account side.</p>
     */
    public $HECPort;

    /**
     * @var string <p>HEC Token</p>
     */
    public $HECToken;

    /**
     * @var string <p>Custom URI.</p>
     */
    public $CustomUri;

    /**
     * @var string <p>Source type.</p>
     */
    public $SourceType;

    /**
     * @var string <p>Index name.</p>
     */
    public $IndexName;

    /**
     * @var string <p>Destination account UIN.</p>
     */
    public $SPLUNKUin;

    /**
     * @var string <p>Region.</p>
     */
    public $Region;

    /**
     * @var string <p>Region.</p>
     */
    public $Zone;

    /**
     * @var string <p>AZ.</p>
     */
    public $Az;

    /**
     * @var string <p>VPC.</p>
     */
    public $VpcId;

    /**
     * @var integer <p>Delivery status. 1: Healthy, 2: Warning, 3: Abnormal.</p>
     */
    public $InstanceStatus;

    /**
     * @var integer <p>Authentication method. 0: None, 1: SSL.</p>
     */
    public $AuthType;

    /**
     * @var integer <p>Whether to enable the indexer. 0/1</p>
     */
    public $EnableIndexer;

    /**
     * @var string <p>Data source.</p>
     */
    public $Source;

    /**
     * @param integer $NetworkType <p>Network type. Valid values: 1 (private network) and 2 (public network).</p>
     * @param integer $ServiceType <p>Service type. Valid values: 1 (CLB), 2 (CVM), 3 (CCN), and 4 (Direct Connect gateway).</p>
     * @param string $HECIp <p>clbVip of HEC on the destination account side or public HEC IP.</p>
     * @param integer $HECPort <p>HEC port on the destination account side.</p>
     * @param string $HECToken <p>HEC Token</p>
     * @param string $CustomUri <p>Custom URI.</p>
     * @param string $SourceType <p>Source type.</p>
     * @param string $IndexName <p>Index name.</p>
     * @param string $SPLUNKUin <p>Destination account UIN.</p>
     * @param string $Region <p>Region.</p>
     * @param string $Zone <p>Region.</p>
     * @param string $Az <p>AZ.</p>
     * @param string $VpcId <p>VPC.</p>
     * @param integer $InstanceStatus <p>Delivery status. 1: Healthy, 2: Warning, 3: Abnormal.</p>
     * @param integer $AuthType <p>Authentication method. 0: None, 1: SSL.</p>
     * @param integer $EnableIndexer <p>Whether to enable the indexer. 0/1</p>
     * @param string $Source <p>Data source.</p>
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
        if (array_key_exists("NetworkType",$param) and $param["NetworkType"] !== null) {
            $this->NetworkType = $param["NetworkType"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("HECIp",$param) and $param["HECIp"] !== null) {
            $this->HECIp = $param["HECIp"];
        }

        if (array_key_exists("HECPort",$param) and $param["HECPort"] !== null) {
            $this->HECPort = $param["HECPort"];
        }

        if (array_key_exists("HECToken",$param) and $param["HECToken"] !== null) {
            $this->HECToken = $param["HECToken"];
        }

        if (array_key_exists("CustomUri",$param) and $param["CustomUri"] !== null) {
            $this->CustomUri = $param["CustomUri"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("IndexName",$param) and $param["IndexName"] !== null) {
            $this->IndexName = $param["IndexName"];
        }

        if (array_key_exists("SPLUNKUin",$param) and $param["SPLUNKUin"] !== null) {
            $this->SPLUNKUin = $param["SPLUNKUin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Az",$param) and $param["Az"] !== null) {
            $this->Az = $param["Az"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("InstanceStatus",$param) and $param["InstanceStatus"] !== null) {
            $this->InstanceStatus = $param["InstanceStatus"];
        }

        if (array_key_exists("AuthType",$param) and $param["AuthType"] !== null) {
            $this->AuthType = $param["AuthType"];
        }

        if (array_key_exists("EnableIndexer",$param) and $param["EnableIndexer"] !== null) {
            $this->EnableIndexer = $param["EnableIndexer"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
