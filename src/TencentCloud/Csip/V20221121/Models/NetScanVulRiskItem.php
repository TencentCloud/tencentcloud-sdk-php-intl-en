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
 * Vulnerability risk information
 *
 * @method string getInstanceType() Obtain <p>Asset type</p>
 * @method void setInstanceType(string $InstanceType) Set <p>Asset type</p>
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getInstanceName() Obtain <p>Instance name.</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name.</p>
 * @method string getFirstFindTime() Obtain <p>First discovery time</p>
 * @method void setFirstFindTime(string $FirstFindTime) Set <p>First discovery time</p>
 * @method string getLastFindTime() Obtain <p>Last discovery time</p>
 * @method void setLastFindTime(string $LastFindTime) Set <p>Last discovery time</p>
 * @method string getUin() Obtain <p>Cloud account</p>
 * @method void setUin(string $Uin) Set <p>Cloud account</p>
 * @method integer getAppid() Obtain <p>appid</p>
 * @method void setAppid(integer $Appid) Set <p>appid</p>
 * @method integer getStatus() Obtain <p>Processing status</p>
 * @method void setStatus(integer $Status) Set <p>Processing status</p>
 * @method string getVulName() Obtain <p>Vulnerability name</p>
 * @method void setVulName(string $VulName) Set <p>Vulnerability name</p>
 * @method string getVulUrl() Obtain <p>Vulnerability URL</p>
 * @method void setVulUrl(string $VulUrl) Set <p>Vulnerability URL</p>
 * @method string getAIJudge() Obtain <p>AI analysis</p>
 * @method void setAIJudge(string $AIJudge) Set <p>AI analysis</p>
 * @method string getVulDetail() Obtain <p>Vulnerability details</p>
 * @method void setVulDetail(string $VulDetail) Set <p>Vulnerability details</p>
 * @method string getRiskLevel() Obtain <p>Risk level.</p>
 * @method void setRiskLevel(string $RiskLevel) Set <p>Risk level.</p>
 * @method string getRiskId() Obtain <p>Risk ID</p>
 * @method void setRiskId(string $RiskId) Set <p>Risk ID</p>
 * @method integer getEmRiskId() Obtain <p>EM risk ID</p>
 * @method void setEmRiskId(integer $EmRiskId) Set <p>EM risk ID</p>
 * @method string getHost() Obtain <p>Host information, IP or domain name</p>
 * @method void setHost(string $Host) Set <p>Host information, IP or domain name</p>
 * @method integer getPort() Obtain <p>Port</p>
 * @method void setPort(integer $Port) Set <p>Port</p>
 * @method string getProvider() Obtain <p>Cloud vendor</p>
 * @method void setProvider(string $Provider) Set <p>Cloud vendor</p>
 * @method string getAssetTypeIconURL() Obtain <p>Asset type icon</p>
 * @method void setAssetTypeIconURL(string $AssetTypeIconURL) Set <p>Asset type icon</p>
 */
class NetScanVulRiskItem extends AbstractModel
{
    /**
     * @var string <p>Asset type</p>
     */
    public $InstanceType;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceName;

    /**
     * @var string <p>First discovery time</p>
     */
    public $FirstFindTime;

    /**
     * @var string <p>Last discovery time</p>
     */
    public $LastFindTime;

    /**
     * @var string <p>Cloud account</p>
     */
    public $Uin;

    /**
     * @var integer <p>appid</p>
     */
    public $Appid;

    /**
     * @var integer <p>Processing status</p>
     */
    public $Status;

    /**
     * @var string <p>Vulnerability name</p>
     */
    public $VulName;

    /**
     * @var string <p>Vulnerability URL</p>
     */
    public $VulUrl;

    /**
     * @var string <p>AI analysis</p>
     */
    public $AIJudge;

    /**
     * @var string <p>Vulnerability details</p>
     */
    public $VulDetail;

    /**
     * @var string <p>Risk level.</p>
     */
    public $RiskLevel;

    /**
     * @var string <p>Risk ID</p>
     */
    public $RiskId;

    /**
     * @var integer <p>EM risk ID</p>
     */
    public $EmRiskId;

    /**
     * @var string <p>Host information, IP or domain name</p>
     */
    public $Host;

    /**
     * @var integer <p>Port</p>
     */
    public $Port;

    /**
     * @var string <p>Cloud vendor</p>
     */
    public $Provider;

    /**
     * @var string <p>Asset type icon</p>
     */
    public $AssetTypeIconURL;

    /**
     * @param string $InstanceType <p>Asset type</p>
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $InstanceName <p>Instance name.</p>
     * @param string $FirstFindTime <p>First discovery time</p>
     * @param string $LastFindTime <p>Last discovery time</p>
     * @param string $Uin <p>Cloud account</p>
     * @param integer $Appid <p>appid</p>
     * @param integer $Status <p>Processing status</p>
     * @param string $VulName <p>Vulnerability name</p>
     * @param string $VulUrl <p>Vulnerability URL</p>
     * @param string $AIJudge <p>AI analysis</p>
     * @param string $VulDetail <p>Vulnerability details</p>
     * @param string $RiskLevel <p>Risk level.</p>
     * @param string $RiskId <p>Risk ID</p>
     * @param integer $EmRiskId <p>EM risk ID</p>
     * @param string $Host <p>Host information, IP or domain name</p>
     * @param integer $Port <p>Port</p>
     * @param string $Provider <p>Cloud vendor</p>
     * @param string $AssetTypeIconURL <p>Asset type icon</p>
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
        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("FirstFindTime",$param) and $param["FirstFindTime"] !== null) {
            $this->FirstFindTime = $param["FirstFindTime"];
        }

        if (array_key_exists("LastFindTime",$param) and $param["LastFindTime"] !== null) {
            $this->LastFindTime = $param["LastFindTime"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Appid",$param) and $param["Appid"] !== null) {
            $this->Appid = $param["Appid"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("VulName",$param) and $param["VulName"] !== null) {
            $this->VulName = $param["VulName"];
        }

        if (array_key_exists("VulUrl",$param) and $param["VulUrl"] !== null) {
            $this->VulUrl = $param["VulUrl"];
        }

        if (array_key_exists("AIJudge",$param) and $param["AIJudge"] !== null) {
            $this->AIJudge = $param["AIJudge"];
        }

        if (array_key_exists("VulDetail",$param) and $param["VulDetail"] !== null) {
            $this->VulDetail = $param["VulDetail"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskId",$param) and $param["RiskId"] !== null) {
            $this->RiskId = $param["RiskId"];
        }

        if (array_key_exists("EmRiskId",$param) and $param["EmRiskId"] !== null) {
            $this->EmRiskId = $param["EmRiskId"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("AssetTypeIconURL",$param) and $param["AssetTypeIconURL"] !== null) {
            $this->AssetTypeIconURL = $param["AssetTypeIconURL"];
        }
    }
}
