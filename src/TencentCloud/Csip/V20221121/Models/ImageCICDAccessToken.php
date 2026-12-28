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
 * token for accessing the container image CI/CD.
 *
 * @method integer getId() Obtain <p>CI/CD Token Id</p>
 * @method void setId(integer $Id) Set <p>CI/CD Token Id</p>
 * @method string getName() Obtain <p>CI/CD name.</p>
 * @method void setName(string $Name) Set <p>CI/CD name.</p>
 * @method string getToken() Obtain <p>Desensitized CI/CD Token.</p>
 * @method void setToken(string $Token) Set <p>Desensitized CI/CD Token.</p>
 * @method integer getPeriod() Obtain <p>Retention period of scan results.</p><p>Unit: day.</p>
 * @method void setPeriod(integer $Period) Set <p>Retention period of scan results.</p><p>Unit: day.</p>
 * @method integer getImageCnt() Obtain <p>Number of scanned images.</p>
 * @method void setImageCnt(integer $ImageCnt) Set <p>Number of scanned images.</p>
 * @method integer getIaCFileCnt() Obtain <p>Number of scanned files.</p>
 * @method void setIaCFileCnt(integer $IaCFileCnt) Set <p>Number of scanned files.</p>
 * @method string getOwnerAccountName() Obtain <p>Account name.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name.</p>
 * @method string getOwnerUin() Obtain <p>Account uin.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>Account uin.</p>
 * @method integer getOwnerAppId() Obtain <p>Account appid.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>Account appid.</p>
 * @method string getLastScanStatus() Obtain <p>Latest scan status.</p><p>Valid values:</p><ul><li>NOT_SCANNED: Not scanned</li><li>SCANNING: Scanning</li><li>SCAN_EXCEPTION: Scan exception</li><li>FINISHED: Scanned</li></ul>
 * @method void setLastScanStatus(string $LastScanStatus) Set <p>Latest scan status.</p><p>Valid values:</p><ul><li>NOT_SCANNED: Not scanned</li><li>SCANNING: Scanning</li><li>SCAN_EXCEPTION: Scan exception</li><li>FINISHED: Scanned</li></ul>
 * @method string getLastCICDScanStatus() Obtain <p>Latest CI/CD scan status.</p>
 * @method void setLastCICDScanStatus(string $LastCICDScanStatus) Set <p>Latest CI/CD scan status.</p>
 * @method string getLastCICDScanTime() Obtain <p>Latest CI/CD scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLastCICDScanTime(string $LastCICDScanTime) Set <p>Latest CI/CD scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getCICDScanFailReason() Obtain <p>Reason for the last CI/CD scan failure.</p>
 * @method void setCICDScanFailReason(string $CICDScanFailReason) Set <p>Reason for the last CI/CD scan failure.</p>
 * @method string getCICDScanSolution() Obtain <p>Solution to the last CI/CD scan failure.</p>
 * @method void setCICDScanSolution(string $CICDScanSolution) Set <p>Solution to the last CI/CD scan failure.</p>
 * @method string getLastIaCScanStatus() Obtain <p>Latest IaC scan status.</p>
 * @method void setLastIaCScanStatus(string $LastIaCScanStatus) Set <p>Latest IaC scan status.</p>
 * @method string getLastIaCScanTime() Obtain <p>Latest IaC scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLastIaCScanTime(string $LastIaCScanTime) Set <p>Latest IaC scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getIaCScanFailReason() Obtain <p>Reason for the last IaC scan failure.</p>
 * @method void setIaCScanFailReason(string $IaCScanFailReason) Set <p>Reason for the last IaC scan failure.</p>
 * @method string getIaCScanSolution() Obtain <p>Solution to the last IaC scan failure.</p>
 * @method void setIaCScanSolution(string $IaCScanSolution) Set <p>Solution to the last IaC scan failure.</p>
 */
class ImageCICDAccessToken extends AbstractModel
{
    /**
     * @var integer <p>CI/CD Token Id</p>
     */
    public $Id;

    /**
     * @var string <p>CI/CD name.</p>
     */
    public $Name;

    /**
     * @var string <p>Desensitized CI/CD Token.</p>
     */
    public $Token;

    /**
     * @var integer <p>Retention period of scan results.</p><p>Unit: day.</p>
     */
    public $Period;

    /**
     * @var integer <p>Number of scanned images.</p>
     */
    public $ImageCnt;

    /**
     * @var integer <p>Number of scanned files.</p>
     */
    public $IaCFileCnt;

    /**
     * @var string <p>Account name.</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>Account uin.</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>Account appid.</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>Latest scan status.</p><p>Valid values:</p><ul><li>NOT_SCANNED: Not scanned</li><li>SCANNING: Scanning</li><li>SCAN_EXCEPTION: Scan exception</li><li>FINISHED: Scanned</li></ul>
     */
    public $LastScanStatus;

    /**
     * @var string <p>Latest CI/CD scan status.</p>
     */
    public $LastCICDScanStatus;

    /**
     * @var string <p>Latest CI/CD scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LastCICDScanTime;

    /**
     * @var string <p>Reason for the last CI/CD scan failure.</p>
     */
    public $CICDScanFailReason;

    /**
     * @var string <p>Solution to the last CI/CD scan failure.</p>
     */
    public $CICDScanSolution;

    /**
     * @var string <p>Latest IaC scan status.</p>
     */
    public $LastIaCScanStatus;

    /**
     * @var string <p>Latest IaC scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LastIaCScanTime;

    /**
     * @var string <p>Reason for the last IaC scan failure.</p>
     */
    public $IaCScanFailReason;

    /**
     * @var string <p>Solution to the last IaC scan failure.</p>
     */
    public $IaCScanSolution;

    /**
     * @param integer $Id <p>CI/CD Token Id</p>
     * @param string $Name <p>CI/CD name.</p>
     * @param string $Token <p>Desensitized CI/CD Token.</p>
     * @param integer $Period <p>Retention period of scan results.</p><p>Unit: day.</p>
     * @param integer $ImageCnt <p>Number of scanned images.</p>
     * @param integer $IaCFileCnt <p>Number of scanned files.</p>
     * @param string $OwnerAccountName <p>Account name.</p>
     * @param string $OwnerUin <p>Account uin.</p>
     * @param integer $OwnerAppId <p>Account appid.</p>
     * @param string $LastScanStatus <p>Latest scan status.</p><p>Valid values:</p><ul><li>NOT_SCANNED: Not scanned</li><li>SCANNING: Scanning</li><li>SCAN_EXCEPTION: Scan exception</li><li>FINISHED: Scanned</li></ul>
     * @param string $LastCICDScanStatus <p>Latest CI/CD scan status.</p>
     * @param string $LastCICDScanTime <p>Latest CI/CD scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $CICDScanFailReason <p>Reason for the last CI/CD scan failure.</p>
     * @param string $CICDScanSolution <p>Solution to the last CI/CD scan failure.</p>
     * @param string $LastIaCScanStatus <p>Latest IaC scan status.</p>
     * @param string $LastIaCScanTime <p>Latest IaC scan time.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $IaCScanFailReason <p>Reason for the last IaC scan failure.</p>
     * @param string $IaCScanSolution <p>Solution to the last IaC scan failure.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }

        if (array_key_exists("ImageCnt",$param) and $param["ImageCnt"] !== null) {
            $this->ImageCnt = $param["ImageCnt"];
        }

        if (array_key_exists("IaCFileCnt",$param) and $param["IaCFileCnt"] !== null) {
            $this->IaCFileCnt = $param["IaCFileCnt"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("LastScanStatus",$param) and $param["LastScanStatus"] !== null) {
            $this->LastScanStatus = $param["LastScanStatus"];
        }

        if (array_key_exists("LastCICDScanStatus",$param) and $param["LastCICDScanStatus"] !== null) {
            $this->LastCICDScanStatus = $param["LastCICDScanStatus"];
        }

        if (array_key_exists("LastCICDScanTime",$param) and $param["LastCICDScanTime"] !== null) {
            $this->LastCICDScanTime = $param["LastCICDScanTime"];
        }

        if (array_key_exists("CICDScanFailReason",$param) and $param["CICDScanFailReason"] !== null) {
            $this->CICDScanFailReason = $param["CICDScanFailReason"];
        }

        if (array_key_exists("CICDScanSolution",$param) and $param["CICDScanSolution"] !== null) {
            $this->CICDScanSolution = $param["CICDScanSolution"];
        }

        if (array_key_exists("LastIaCScanStatus",$param) and $param["LastIaCScanStatus"] !== null) {
            $this->LastIaCScanStatus = $param["LastIaCScanStatus"];
        }

        if (array_key_exists("LastIaCScanTime",$param) and $param["LastIaCScanTime"] !== null) {
            $this->LastIaCScanTime = $param["LastIaCScanTime"];
        }

        if (array_key_exists("IaCScanFailReason",$param) and $param["IaCScanFailReason"] !== null) {
            $this->IaCScanFailReason = $param["IaCScanFailReason"];
        }

        if (array_key_exists("IaCScanSolution",$param) and $param["IaCScanSolution"] !== null) {
            $this->IaCScanSolution = $param["IaCScanSolution"];
        }
    }
}
