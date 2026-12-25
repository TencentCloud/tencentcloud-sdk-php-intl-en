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
 * Content of the EDR K8s API exception request rule.
 *
 * @method string getRequestURI() Obtain <p>Requested resource.</p>
 * @method void setRequestURI(string $RequestURI) Set <p>Requested resource.</p>
 * @method string getVerb() Obtain <p>Operation type.</p>
 * @method void setVerb(string $Verb) Set <p>Operation type.</p>
 * @method string getRequestUser() Obtain <p>User who initiated the request.</p>
 * @method void setRequestUser(string $RequestUser) Set <p>User who initiated the request.</p>
 * @method string getUserAgent() Obtain <p>User agent.</p>
 * @method void setUserAgent(string $UserAgent) Set <p>User agent.</p>
 * @method string getSourceIPS() Obtain <p>Source IP.</p>
 * @method void setSourceIPS(string $SourceIPS) Set <p>Source IP.</p>
 * @method string getResponseStatusCode() Obtain <p>Response status code.</p>
 * @method void setResponseStatusCode(string $ResponseStatusCode) Set <p>Response status code.</p>
 * @method string getRequestObject() Obtain <p>Request data.</p>
 * @method void setRequestObject(string $RequestObject) Set <p>Request data.</p>
 * @method string getResponseObject() Obtain <p>Response data.</p>
 * @method void setResponseObject(string $ResponseObject) Set <p>Response data.</p>
 * @method string getMountHostDir() Obtain <p>Mount a host directory.</p>
 * @method void setMountHostDir(string $MountHostDir) Set <p>Mount a host directory.</p>
 * @method string getPodNameIP() Obtain <p>Pod name or IP.</p>
 * @method void setPodNameIP(string $PodNameIP) Set <p>Pod name or IP.</p>
 * @method string getAuditID() Obtain <p>Audit log ID.</p>
 * @method void setAuditID(string $AuditID) Set <p>Audit log ID.</p>
 */
class RuleContentK8sAPI extends AbstractModel
{
    /**
     * @var string <p>Requested resource.</p>
     */
    public $RequestURI;

    /**
     * @var string <p>Operation type.</p>
     */
    public $Verb;

    /**
     * @var string <p>User who initiated the request.</p>
     */
    public $RequestUser;

    /**
     * @var string <p>User agent.</p>
     */
    public $UserAgent;

    /**
     * @var string <p>Source IP.</p>
     */
    public $SourceIPS;

    /**
     * @var string <p>Response status code.</p>
     */
    public $ResponseStatusCode;

    /**
     * @var string <p>Request data.</p>
     */
    public $RequestObject;

    /**
     * @var string <p>Response data.</p>
     */
    public $ResponseObject;

    /**
     * @var string <p>Mount a host directory.</p>
     */
    public $MountHostDir;

    /**
     * @var string <p>Pod name or IP.</p>
     */
    public $PodNameIP;

    /**
     * @var string <p>Audit log ID.</p>
     */
    public $AuditID;

    /**
     * @param string $RequestURI <p>Requested resource.</p>
     * @param string $Verb <p>Operation type.</p>
     * @param string $RequestUser <p>User who initiated the request.</p>
     * @param string $UserAgent <p>User agent.</p>
     * @param string $SourceIPS <p>Source IP.</p>
     * @param string $ResponseStatusCode <p>Response status code.</p>
     * @param string $RequestObject <p>Request data.</p>
     * @param string $ResponseObject <p>Response data.</p>
     * @param string $MountHostDir <p>Mount a host directory.</p>
     * @param string $PodNameIP <p>Pod name or IP.</p>
     * @param string $AuditID <p>Audit log ID.</p>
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
        if (array_key_exists("RequestURI",$param) and $param["RequestURI"] !== null) {
            $this->RequestURI = $param["RequestURI"];
        }

        if (array_key_exists("Verb",$param) and $param["Verb"] !== null) {
            $this->Verb = $param["Verb"];
        }

        if (array_key_exists("RequestUser",$param) and $param["RequestUser"] !== null) {
            $this->RequestUser = $param["RequestUser"];
        }

        if (array_key_exists("UserAgent",$param) and $param["UserAgent"] !== null) {
            $this->UserAgent = $param["UserAgent"];
        }

        if (array_key_exists("SourceIPS",$param) and $param["SourceIPS"] !== null) {
            $this->SourceIPS = $param["SourceIPS"];
        }

        if (array_key_exists("ResponseStatusCode",$param) and $param["ResponseStatusCode"] !== null) {
            $this->ResponseStatusCode = $param["ResponseStatusCode"];
        }

        if (array_key_exists("RequestObject",$param) and $param["RequestObject"] !== null) {
            $this->RequestObject = $param["RequestObject"];
        }

        if (array_key_exists("ResponseObject",$param) and $param["ResponseObject"] !== null) {
            $this->ResponseObject = $param["ResponseObject"];
        }

        if (array_key_exists("MountHostDir",$param) and $param["MountHostDir"] !== null) {
            $this->MountHostDir = $param["MountHostDir"];
        }

        if (array_key_exists("PodNameIP",$param) and $param["PodNameIP"] !== null) {
            $this->PodNameIP = $param["PodNameIP"];
        }

        if (array_key_exists("AuditID",$param) and $param["AuditID"] !== null) {
            $this->AuditID = $param["AuditID"];
        }
    }
}
