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
 * Local image asset information
 *
 * @method string getId() Obtain <p>id</p>
 * @method void setId(string $Id) Set <p>id</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account to which the image belongs.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account to which the image belongs.</p>
 * @method string getOwnerAccountName() Obtain <p>Name of the account to which the image belongs.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Name of the account to which the image belongs.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account to which the image belongs.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account to which the image belongs.</p>
 * @method string getImageId() Obtain <p>Image ID.</p>
 * @method void setImageId(string $ImageId) Set <p>Image ID.</p>
 * @method string getImageName() Obtain <p>Image name.</p>
 * @method void setImageName(string $ImageName) Set <p>Image name.</p>
 * @method integer getImageSize() Obtain <p>Image size.</p>
 * @method void setImageSize(integer $ImageSize) Set <p>Image size.</p>
 * @method boolean getIsLatestImage() Obtain <p>Indicates whether it is the latest image.</p>
 * @method void setIsLatestImage(boolean $IsLatestImage) Set <p>Indicates whether it is the latest image.</p>
 * @method integer getVulCnt() Obtain <p>Number of vulnerabilities.</p>
 * @method void setVulCnt(integer $VulCnt) Set <p>Number of vulnerabilities.</p>
 * @method integer getVirusCnt() Obtain <p>Number of trojans.</p>
 * @method void setVirusCnt(integer $VirusCnt) Set <p>Number of trojans.</p>
 * @method string getImageRepoAddress() Obtain <p>Image repository address.</p>
 * @method void setImageRepoAddress(string $ImageRepoAddress) Set <p>Image repository address.</p>
 * @method string getImageDigest() Obtain <p>Image digests.</p>
 * @method void setImageDigest(string $ImageDigest) Set <p>Image digests.</p>
 * @method string getImageTag() Obtain <p>Image tag.</p>
 * @method void setImageTag(string $ImageTag) Set <p>Image tag.</p>
 * @method string getLatestScanTime() Obtain <p>Last scan time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestScanTime(string $LatestScanTime) Set <p>Last scan time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getScanStatus() Obtain <p>Scan status.</p><p>Valid values:</p><ul><li>INIT: Unscanned</li><li>SCANNING: Scanning</li><li>FINISH: Scan succeeded</li><li>TIMEOUT: Scan timed out</li><li>FAILED: Scan failed</li><li>STOPPING: Stopping</li><li>CANCELLED: Scan canceled</li><li>CREATING: Creating scan task</li><li>LICENSE_NOT_ENOUGH: Insufficient license</li></ul>
 * @method void setScanStatus(string $ScanStatus) Set <p>Scan status.</p><p>Valid values:</p><ul><li>INIT: Unscanned</li><li>SCANNING: Scanning</li><li>FINISH: Scan succeeded</li><li>TIMEOUT: Scan timed out</li><li>FAILED: Scan failed</li><li>STOPPING: Stopping</li><li>CANCELLED: Scan canceled</li><li>CREATING: Creating scan task</li><li>LICENSE_NOT_ENOUGH: Insufficient license</li></ul>
 * @method string getImageCreateTime() Obtain <p>Image creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setImageCreateTime(string $ImageCreateTime) Set <p>Image creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method integer getLowLevelVulCnt() Obtain <p>Number of low-risk vulnerabilities.</p>
 * @method void setLowLevelVulCnt(integer $LowLevelVulCnt) Set <p>Number of low-risk vulnerabilities.</p>
 * @method integer getMediumLevelVulCnt() Obtain <p>Number of medium-risk vulnerabilities.</p>
 * @method void setMediumLevelVulCnt(integer $MediumLevelVulCnt) Set <p>Number of medium-risk vulnerabilities.</p>
 * @method integer getHighLevelVulCnt() Obtain <p>Number of high-risk vulnerabilities.</p>
 * @method void setHighLevelVulCnt(integer $HighLevelVulCnt) Set <p>Number of high-risk vulnerabilities.</p>
 * @method integer getCriticalLevelVulCnt() Obtain <p>Number of critical-risk vulnerabilities.</p>
 * @method void setCriticalLevelVulCnt(integer $CriticalLevelVulCnt) Set <p>Number of critical-risk vulnerabilities.</p>
 * @method integer getLowLevelVirusCnt() Obtain <p>Number of low-risk trojans.</p>
 * @method void setLowLevelVirusCnt(integer $LowLevelVirusCnt) Set <p>Number of low-risk trojans.</p>
 * @method integer getMediumLevelVirusCnt() Obtain <p>Number of medium-risk trojans.</p>
 * @method void setMediumLevelVirusCnt(integer $MediumLevelVirusCnt) Set <p>Number of medium-risk trojans.</p>
 * @method integer getHighLevelVirusCnt() Obtain <p>Number of high-risk trojans.</p>
 * @method void setHighLevelVirusCnt(integer $HighLevelVirusCnt) Set <p>Number of high-risk trojans.</p>
 * @method integer getCriticalLevelVirusCnt() Obtain <p>Number of critical trojans.</p>
 * @method void setCriticalLevelVirusCnt(integer $CriticalLevelVirusCnt) Set <p>Number of critical trojans.</p>
 * @method integer getEmergencyVulCnt() Obtain <p>Number of emergency vulnerabilities.</p>
 * @method void setEmergencyVulCnt(integer $EmergencyVulCnt) Set <p>Number of emergency vulnerabilities.</p>
 * @method integer getRiskCnt() Obtain <p>Number of risks.</p>
 * @method void setRiskCnt(integer $RiskCnt) Set <p>Number of risks.</p>
 * @method string getScanFailReason() Obtain <p>Reason for scan failure.</p>
 * @method void setScanFailReason(string $ScanFailReason) Set <p>Reason for scan failure.</p>
 * @method string getScanSolution() Obtain <p>Solution to scan failure.</p>
 * @method void setScanSolution(string $ScanSolution) Set <p>Solution to scan failure.</p>
 * @method integer getScanTaskId() Obtain <p>Latest scan task Id.</p>
 * @method void setScanTaskId(integer $ScanTaskId) Set <p>Latest scan task Id.</p>
 * @method integer getSecretFileCnt() Obtain <p>Number of sensitive files.</p>
 * @method void setSecretFileCnt(integer $SecretFileCnt) Set <p>Number of sensitive files.</p>
 * @method integer getBuildRiskCnt() Obtain <p>Number of build risks.</p>
 * @method void setBuildRiskCnt(integer $BuildRiskCnt) Set <p>Number of build risks.</p>
 * @method integer getHighLevelSecretFileCnt() Obtain <p>Number of high-risk sensitive files.</p>
 * @method void setHighLevelSecretFileCnt(integer $HighLevelSecretFileCnt) Set <p>Number of high-risk sensitive files.</p>
 * @method integer getCriticalLevelSecretFileCnt() Obtain <p>Number of critical sensitive files.</p>
 * @method void setCriticalLevelSecretFileCnt(integer $CriticalLevelSecretFileCnt) Set <p>Number of critical sensitive files.</p>
 * @method integer getHighLevelBuildRiskCnt() Obtain <p>Number of high-risk build risks.</p>
 * @method void setHighLevelBuildRiskCnt(integer $HighLevelBuildRiskCnt) Set <p>Number of high-risk build risks.</p>
 * @method integer getCriticalLevelBuildRiskCnt() Obtain <p>Number of critical build risks.</p>
 * @method void setCriticalLevelBuildRiskCnt(integer $CriticalLevelBuildRiskCnt) Set <p>Number of critical build risks.</p>
 */
class LocalImageAssetInfo extends AbstractModel
{
    /**
     * @var string <p>id</p>
     */
    public $Id;

    /**
     * @var integer <p>appid of the account to which the image belongs.</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>Name of the account to which the image belongs.</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>uin of the account to which the image belongs.</p>
     */
    public $OwnerUin;

    /**
     * @var string <p>Image ID.</p>
     */
    public $ImageId;

    /**
     * @var string <p>Image name.</p>
     */
    public $ImageName;

    /**
     * @var integer <p>Image size.</p>
     */
    public $ImageSize;

    /**
     * @var boolean <p>Indicates whether it is the latest image.</p>
     */
    public $IsLatestImage;

    /**
     * @var integer <p>Number of vulnerabilities.</p>
     */
    public $VulCnt;

    /**
     * @var integer <p>Number of trojans.</p>
     */
    public $VirusCnt;

    /**
     * @var string <p>Image repository address.</p>
     */
    public $ImageRepoAddress;

    /**
     * @var string <p>Image digests.</p>
     */
    public $ImageDigest;

    /**
     * @var string <p>Image tag.</p>
     */
    public $ImageTag;

    /**
     * @var string <p>Last scan time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestScanTime;

    /**
     * @var string <p>Scan status.</p><p>Valid values:</p><ul><li>INIT: Unscanned</li><li>SCANNING: Scanning</li><li>FINISH: Scan succeeded</li><li>TIMEOUT: Scan timed out</li><li>FAILED: Scan failed</li><li>STOPPING: Stopping</li><li>CANCELLED: Scan canceled</li><li>CREATING: Creating scan task</li><li>LICENSE_NOT_ENOUGH: Insufficient license</li></ul>
     */
    public $ScanStatus;

    /**
     * @var string <p>Image creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $ImageCreateTime;

    /**
     * @var integer <p>Number of low-risk vulnerabilities.</p>
     */
    public $LowLevelVulCnt;

    /**
     * @var integer <p>Number of medium-risk vulnerabilities.</p>
     */
    public $MediumLevelVulCnt;

    /**
     * @var integer <p>Number of high-risk vulnerabilities.</p>
     */
    public $HighLevelVulCnt;

    /**
     * @var integer <p>Number of critical-risk vulnerabilities.</p>
     */
    public $CriticalLevelVulCnt;

    /**
     * @var integer <p>Number of low-risk trojans.</p>
     */
    public $LowLevelVirusCnt;

    /**
     * @var integer <p>Number of medium-risk trojans.</p>
     */
    public $MediumLevelVirusCnt;

    /**
     * @var integer <p>Number of high-risk trojans.</p>
     */
    public $HighLevelVirusCnt;

    /**
     * @var integer <p>Number of critical trojans.</p>
     */
    public $CriticalLevelVirusCnt;

    /**
     * @var integer <p>Number of emergency vulnerabilities.</p>
     */
    public $EmergencyVulCnt;

    /**
     * @var integer <p>Number of risks.</p>
     */
    public $RiskCnt;

    /**
     * @var string <p>Reason for scan failure.</p>
     */
    public $ScanFailReason;

    /**
     * @var string <p>Solution to scan failure.</p>
     */
    public $ScanSolution;

    /**
     * @var integer <p>Latest scan task Id.</p>
     */
    public $ScanTaskId;

    /**
     * @var integer <p>Number of sensitive files.</p>
     */
    public $SecretFileCnt;

    /**
     * @var integer <p>Number of build risks.</p>
     */
    public $BuildRiskCnt;

    /**
     * @var integer <p>Number of high-risk sensitive files.</p>
     */
    public $HighLevelSecretFileCnt;

    /**
     * @var integer <p>Number of critical sensitive files.</p>
     */
    public $CriticalLevelSecretFileCnt;

    /**
     * @var integer <p>Number of high-risk build risks.</p>
     */
    public $HighLevelBuildRiskCnt;

    /**
     * @var integer <p>Number of critical build risks.</p>
     */
    public $CriticalLevelBuildRiskCnt;

    /**
     * @param string $Id <p>id</p>
     * @param integer $OwnerAppId <p>appid of the account to which the image belongs.</p>
     * @param string $OwnerAccountName <p>Name of the account to which the image belongs.</p>
     * @param string $OwnerUin <p>uin of the account to which the image belongs.</p>
     * @param string $ImageId <p>Image ID.</p>
     * @param string $ImageName <p>Image name.</p>
     * @param integer $ImageSize <p>Image size.</p>
     * @param boolean $IsLatestImage <p>Indicates whether it is the latest image.</p>
     * @param integer $VulCnt <p>Number of vulnerabilities.</p>
     * @param integer $VirusCnt <p>Number of trojans.</p>
     * @param string $ImageRepoAddress <p>Image repository address.</p>
     * @param string $ImageDigest <p>Image digests.</p>
     * @param string $ImageTag <p>Image tag.</p>
     * @param string $LatestScanTime <p>Last scan time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $ScanStatus <p>Scan status.</p><p>Valid values:</p><ul><li>INIT: Unscanned</li><li>SCANNING: Scanning</li><li>FINISH: Scan succeeded</li><li>TIMEOUT: Scan timed out</li><li>FAILED: Scan failed</li><li>STOPPING: Stopping</li><li>CANCELLED: Scan canceled</li><li>CREATING: Creating scan task</li><li>LICENSE_NOT_ENOUGH: Insufficient license</li></ul>
     * @param string $ImageCreateTime <p>Image creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param integer $LowLevelVulCnt <p>Number of low-risk vulnerabilities.</p>
     * @param integer $MediumLevelVulCnt <p>Number of medium-risk vulnerabilities.</p>
     * @param integer $HighLevelVulCnt <p>Number of high-risk vulnerabilities.</p>
     * @param integer $CriticalLevelVulCnt <p>Number of critical-risk vulnerabilities.</p>
     * @param integer $LowLevelVirusCnt <p>Number of low-risk trojans.</p>
     * @param integer $MediumLevelVirusCnt <p>Number of medium-risk trojans.</p>
     * @param integer $HighLevelVirusCnt <p>Number of high-risk trojans.</p>
     * @param integer $CriticalLevelVirusCnt <p>Number of critical trojans.</p>
     * @param integer $EmergencyVulCnt <p>Number of emergency vulnerabilities.</p>
     * @param integer $RiskCnt <p>Number of risks.</p>
     * @param string $ScanFailReason <p>Reason for scan failure.</p>
     * @param string $ScanSolution <p>Solution to scan failure.</p>
     * @param integer $ScanTaskId <p>Latest scan task Id.</p>
     * @param integer $SecretFileCnt <p>Number of sensitive files.</p>
     * @param integer $BuildRiskCnt <p>Number of build risks.</p>
     * @param integer $HighLevelSecretFileCnt <p>Number of high-risk sensitive files.</p>
     * @param integer $CriticalLevelSecretFileCnt <p>Number of critical sensitive files.</p>
     * @param integer $HighLevelBuildRiskCnt <p>Number of high-risk build risks.</p>
     * @param integer $CriticalLevelBuildRiskCnt <p>Number of critical build risks.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("ImageSize",$param) and $param["ImageSize"] !== null) {
            $this->ImageSize = $param["ImageSize"];
        }

        if (array_key_exists("IsLatestImage",$param) and $param["IsLatestImage"] !== null) {
            $this->IsLatestImage = $param["IsLatestImage"];
        }

        if (array_key_exists("VulCnt",$param) and $param["VulCnt"] !== null) {
            $this->VulCnt = $param["VulCnt"];
        }

        if (array_key_exists("VirusCnt",$param) and $param["VirusCnt"] !== null) {
            $this->VirusCnt = $param["VirusCnt"];
        }

        if (array_key_exists("ImageRepoAddress",$param) and $param["ImageRepoAddress"] !== null) {
            $this->ImageRepoAddress = $param["ImageRepoAddress"];
        }

        if (array_key_exists("ImageDigest",$param) and $param["ImageDigest"] !== null) {
            $this->ImageDigest = $param["ImageDigest"];
        }

        if (array_key_exists("ImageTag",$param) and $param["ImageTag"] !== null) {
            $this->ImageTag = $param["ImageTag"];
        }

        if (array_key_exists("LatestScanTime",$param) and $param["LatestScanTime"] !== null) {
            $this->LatestScanTime = $param["LatestScanTime"];
        }

        if (array_key_exists("ScanStatus",$param) and $param["ScanStatus"] !== null) {
            $this->ScanStatus = $param["ScanStatus"];
        }

        if (array_key_exists("ImageCreateTime",$param) and $param["ImageCreateTime"] !== null) {
            $this->ImageCreateTime = $param["ImageCreateTime"];
        }

        if (array_key_exists("LowLevelVulCnt",$param) and $param["LowLevelVulCnt"] !== null) {
            $this->LowLevelVulCnt = $param["LowLevelVulCnt"];
        }

        if (array_key_exists("MediumLevelVulCnt",$param) and $param["MediumLevelVulCnt"] !== null) {
            $this->MediumLevelVulCnt = $param["MediumLevelVulCnt"];
        }

        if (array_key_exists("HighLevelVulCnt",$param) and $param["HighLevelVulCnt"] !== null) {
            $this->HighLevelVulCnt = $param["HighLevelVulCnt"];
        }

        if (array_key_exists("CriticalLevelVulCnt",$param) and $param["CriticalLevelVulCnt"] !== null) {
            $this->CriticalLevelVulCnt = $param["CriticalLevelVulCnt"];
        }

        if (array_key_exists("LowLevelVirusCnt",$param) and $param["LowLevelVirusCnt"] !== null) {
            $this->LowLevelVirusCnt = $param["LowLevelVirusCnt"];
        }

        if (array_key_exists("MediumLevelVirusCnt",$param) and $param["MediumLevelVirusCnt"] !== null) {
            $this->MediumLevelVirusCnt = $param["MediumLevelVirusCnt"];
        }

        if (array_key_exists("HighLevelVirusCnt",$param) and $param["HighLevelVirusCnt"] !== null) {
            $this->HighLevelVirusCnt = $param["HighLevelVirusCnt"];
        }

        if (array_key_exists("CriticalLevelVirusCnt",$param) and $param["CriticalLevelVirusCnt"] !== null) {
            $this->CriticalLevelVirusCnt = $param["CriticalLevelVirusCnt"];
        }

        if (array_key_exists("EmergencyVulCnt",$param) and $param["EmergencyVulCnt"] !== null) {
            $this->EmergencyVulCnt = $param["EmergencyVulCnt"];
        }

        if (array_key_exists("RiskCnt",$param) and $param["RiskCnt"] !== null) {
            $this->RiskCnt = $param["RiskCnt"];
        }

        if (array_key_exists("ScanFailReason",$param) and $param["ScanFailReason"] !== null) {
            $this->ScanFailReason = $param["ScanFailReason"];
        }

        if (array_key_exists("ScanSolution",$param) and $param["ScanSolution"] !== null) {
            $this->ScanSolution = $param["ScanSolution"];
        }

        if (array_key_exists("ScanTaskId",$param) and $param["ScanTaskId"] !== null) {
            $this->ScanTaskId = $param["ScanTaskId"];
        }

        if (array_key_exists("SecretFileCnt",$param) and $param["SecretFileCnt"] !== null) {
            $this->SecretFileCnt = $param["SecretFileCnt"];
        }

        if (array_key_exists("BuildRiskCnt",$param) and $param["BuildRiskCnt"] !== null) {
            $this->BuildRiskCnt = $param["BuildRiskCnt"];
        }

        if (array_key_exists("HighLevelSecretFileCnt",$param) and $param["HighLevelSecretFileCnt"] !== null) {
            $this->HighLevelSecretFileCnt = $param["HighLevelSecretFileCnt"];
        }

        if (array_key_exists("CriticalLevelSecretFileCnt",$param) and $param["CriticalLevelSecretFileCnt"] !== null) {
            $this->CriticalLevelSecretFileCnt = $param["CriticalLevelSecretFileCnt"];
        }

        if (array_key_exists("HighLevelBuildRiskCnt",$param) and $param["HighLevelBuildRiskCnt"] !== null) {
            $this->HighLevelBuildRiskCnt = $param["HighLevelBuildRiskCnt"];
        }

        if (array_key_exists("CriticalLevelBuildRiskCnt",$param) and $param["CriticalLevelBuildRiskCnt"] !== null) {
            $this->CriticalLevelBuildRiskCnt = $param["CriticalLevelBuildRiskCnt"];
        }
    }
}
