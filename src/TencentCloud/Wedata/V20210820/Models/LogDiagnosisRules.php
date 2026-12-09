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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * LogDiagnosisRules
 *
 * @method integer getId() Obtain <p>id</p>
 * @method void setId(integer $Id) Set <p>id</p>
 * @method integer getErrorCode() Obtain <p>errorCode</p>
 * @method void setErrorCode(integer $ErrorCode) Set <p>errorCode</p>
 * @method string getCreateTime() Obtain <p>createTime</p>
 * @method void setCreateTime(string $CreateTime) Set <p>createTime</p>
 * @method string getLastUpdate() Obtain <p>lastUpdate</p>
 * @method void setLastUpdate(string $LastUpdate) Set <p>lastUpdate</p>
 * @method string getOwner() Obtain <p>owner</p>
 * @method void setOwner(string $Owner) Set <p>owner</p>
 * @method string getErrorTitle() Obtain <p>Exception summary</p>
 * @method void setErrorTitle(string $ErrorTitle) Set <p>Exception summary</p>
 * @method string getErrorMessage() Obtain <p>Exception keyword</p>
 * @method void setErrorMessage(string $ErrorMessage) Set <p>Exception keyword</p>
 * @method string getErrorReason() Obtain <p>Exception cause</p>
 * @method void setErrorReason(string $ErrorReason) Set <p>Exception cause</p>
 * @method string getErrorSolution() Obtain <p>Solution</p>
 * @method void setErrorSolution(string $ErrorSolution) Set <p>Solution</p>
 * @method string getErrorOrder() Obtain <p>Display order</p>
 * @method void setErrorOrder(string $ErrorOrder) Set <p>Display order</p>
 * @method string getErrorExample() Obtain <p>Example</p>
 * @method void setErrorExample(string $ErrorExample) Set <p>Example</p>
 * @method string getExtToolsUrl() Obtain <p>Extended description</p>
 * @method void setExtToolsUrl(string $ExtToolsUrl) Set <p>Extended description</p>
 * @method string getErrorLevel() Obtain <p>Exception level</p>
 * @method void setErrorLevel(string $ErrorLevel) Set <p>Exception level</p>
 * @method string getErrorTypeAggregation() Obtain <p>Exception type: user/system</p>
 * @method void setErrorTypeAggregation(string $ErrorTypeAggregation) Set <p>Exception type: user/system</p>
 * @method string getErrorSystem() Obtain <p>Exception system type</p>
 * @method void setErrorSystem(string $ErrorSystem) Set <p>Exception system type</p>
 * @method string getErrorLogSystem() Obtain <p>Exception log source</p>
 * @method void setErrorLogSystem(string $ErrorLogSystem) Set <p>Exception log source</p>
 */
class LogDiagnosisRules extends AbstractModel
{
    /**
     * @var integer <p>id</p>
     */
    public $Id;

    /**
     * @var integer <p>errorCode</p>
     */
    public $ErrorCode;

    /**
     * @var string <p>createTime</p>
     */
    public $CreateTime;

    /**
     * @var string <p>lastUpdate</p>
     */
    public $LastUpdate;

    /**
     * @var string <p>owner</p>
     */
    public $Owner;

    /**
     * @var string <p>Exception summary</p>
     */
    public $ErrorTitle;

    /**
     * @var string <p>Exception keyword</p>
     */
    public $ErrorMessage;

    /**
     * @var string <p>Exception cause</p>
     */
    public $ErrorReason;

    /**
     * @var string <p>Solution</p>
     */
    public $ErrorSolution;

    /**
     * @var string <p>Display order</p>
     */
    public $ErrorOrder;

    /**
     * @var string <p>Example</p>
     */
    public $ErrorExample;

    /**
     * @var string <p>Extended description</p>
     */
    public $ExtToolsUrl;

    /**
     * @var string <p>Exception level</p>
     */
    public $ErrorLevel;

    /**
     * @var string <p>Exception type: user/system</p>
     */
    public $ErrorTypeAggregation;

    /**
     * @var string <p>Exception system type</p>
     */
    public $ErrorSystem;

    /**
     * @var string <p>Exception log source</p>
     */
    public $ErrorLogSystem;

    /**
     * @param integer $Id <p>id</p>
     * @param integer $ErrorCode <p>errorCode</p>
     * @param string $CreateTime <p>createTime</p>
     * @param string $LastUpdate <p>lastUpdate</p>
     * @param string $Owner <p>owner</p>
     * @param string $ErrorTitle <p>Exception summary</p>
     * @param string $ErrorMessage <p>Exception keyword</p>
     * @param string $ErrorReason <p>Exception cause</p>
     * @param string $ErrorSolution <p>Solution</p>
     * @param string $ErrorOrder <p>Display order</p>
     * @param string $ErrorExample <p>Example</p>
     * @param string $ExtToolsUrl <p>Extended description</p>
     * @param string $ErrorLevel <p>Exception level</p>
     * @param string $ErrorTypeAggregation <p>Exception type: user/system</p>
     * @param string $ErrorSystem <p>Exception system type</p>
     * @param string $ErrorLogSystem <p>Exception log source</p>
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

        if (array_key_exists("ErrorCode",$param) and $param["ErrorCode"] !== null) {
            $this->ErrorCode = $param["ErrorCode"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("LastUpdate",$param) and $param["LastUpdate"] !== null) {
            $this->LastUpdate = $param["LastUpdate"];
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = $param["Owner"];
        }

        if (array_key_exists("ErrorTitle",$param) and $param["ErrorTitle"] !== null) {
            $this->ErrorTitle = $param["ErrorTitle"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("ErrorReason",$param) and $param["ErrorReason"] !== null) {
            $this->ErrorReason = $param["ErrorReason"];
        }

        if (array_key_exists("ErrorSolution",$param) and $param["ErrorSolution"] !== null) {
            $this->ErrorSolution = $param["ErrorSolution"];
        }

        if (array_key_exists("ErrorOrder",$param) and $param["ErrorOrder"] !== null) {
            $this->ErrorOrder = $param["ErrorOrder"];
        }

        if (array_key_exists("ErrorExample",$param) and $param["ErrorExample"] !== null) {
            $this->ErrorExample = $param["ErrorExample"];
        }

        if (array_key_exists("ExtToolsUrl",$param) and $param["ExtToolsUrl"] !== null) {
            $this->ExtToolsUrl = $param["ExtToolsUrl"];
        }

        if (array_key_exists("ErrorLevel",$param) and $param["ErrorLevel"] !== null) {
            $this->ErrorLevel = $param["ErrorLevel"];
        }

        if (array_key_exists("ErrorTypeAggregation",$param) and $param["ErrorTypeAggregation"] !== null) {
            $this->ErrorTypeAggregation = $param["ErrorTypeAggregation"];
        }

        if (array_key_exists("ErrorSystem",$param) and $param["ErrorSystem"] !== null) {
            $this->ErrorSystem = $param["ErrorSystem"];
        }

        if (array_key_exists("ErrorLogSystem",$param) and $param["ErrorLogSystem"] !== null) {
            $this->ErrorLogSystem = $param["ErrorLogSystem"];
        }
    }
}
