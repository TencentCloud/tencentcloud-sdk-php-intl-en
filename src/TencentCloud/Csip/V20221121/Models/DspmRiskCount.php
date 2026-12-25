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
 * Dspm risk statistics count
 *
 * @method integer getUnprocessedRisk() Obtain <p>Number of pending risks</p>
 * @method void setUnprocessedRisk(integer $UnprocessedRisk) Set <p>Number of pending risks</p>
 * @method integer getConfigurationRisk() Obtain <p>Number of configuration risks</p>
 * @method void setConfigurationRisk(integer $ConfigurationRisk) Set <p>Number of configuration risks</p>
 * @method integer getBaselineDeviation() Obtain <p>Baseline risk count</p>
 * @method void setBaselineDeviation(integer $BaselineDeviation) Set <p>Baseline risk count</p>
 * @method integer getLeakDetection() Obtain <p>Number of leakage risks</p>
 * @method void setLeakDetection(integer $LeakDetection) Set <p>Number of leakage risks</p>
 * @method integer getSQLBehaviorAnomaly() Obtain <p>Number of SQL abnormal behavior risks</p>
 * @method void setSQLBehaviorAnomaly(integer $SQLBehaviorAnomaly) Set <p>Number of SQL abnormal behavior risks</p>
 * @method integer getPermissionAnomaly() Obtain <p>Number of permission exception risks</p>
 * @method void setPermissionAnomaly(integer $PermissionAnomaly) Set <p>Number of permission exception risks</p>
 * @method integer getLoginBehaviorAnomaly() Obtain <p>Number of login behavior anomaly risks</p>
 * @method void setLoginBehaviorAnomaly(integer $LoginBehaviorAnomaly) Set <p>Number of login behavior anomaly risks</p>
 * @method integer getAttackSurfaceRisk() Obtain <p>Number of attack surface risks</p>
 * @method void setAttackSurfaceRisk(integer $AttackSurfaceRisk) Set <p>Number of attack surface risks</p>
 * @method integer getAccountSensitiveOperation() Obtain <p>Count of sensitive operations on the account</p>
 * @method void setAccountSensitiveOperation(integer $AccountSensitiveOperation) Set <p>Count of sensitive operations on the account</p>
 * @method integer getUnprocessedAlarm() Obtain <p>Number of pending alarms</p>
 * @method void setUnprocessedAlarm(integer $UnprocessedAlarm) Set <p>Number of pending alarms</p>
 * @method integer getNumOfNewAlarmEvent() Obtain <p>Add new event alarm</p>
 * @method void setNumOfNewAlarmEvent(integer $NumOfNewAlarmEvent) Set <p>Add new event alarm</p>
 * @method integer getNumOfNewConfigRisk() Obtain <p>New configuration risk</p>
 * @method void setNumOfNewConfigRisk(integer $NumOfNewConfigRisk) Set <p>New configuration risk</p>
 * @method integer getAccountRisk() Obtain <p>Number of account risk entries</p>
 * @method void setAccountRisk(integer $AccountRisk) Set <p>Number of account risk entries</p>
 * @method integer getConfigRisk() Obtain <p>Number of configuration risk entries</p>
 * @method void setConfigRisk(integer $ConfigRisk) Set <p>Number of configuration risk entries</p>
 */
class DspmRiskCount extends AbstractModel
{
    /**
     * @var integer <p>Number of pending risks</p>
     */
    public $UnprocessedRisk;

    /**
     * @var integer <p>Number of configuration risks</p>
     * @deprecated
     */
    public $ConfigurationRisk;

    /**
     * @var integer <p>Baseline risk count</p>
     * @deprecated
     */
    public $BaselineDeviation;

    /**
     * @var integer <p>Number of leakage risks</p>
     * @deprecated
     */
    public $LeakDetection;

    /**
     * @var integer <p>Number of SQL abnormal behavior risks</p>
     */
    public $SQLBehaviorAnomaly;

    /**
     * @var integer <p>Number of permission exception risks</p>
     */
    public $PermissionAnomaly;

    /**
     * @var integer <p>Number of login behavior anomaly risks</p>
     */
    public $LoginBehaviorAnomaly;

    /**
     * @var integer <p>Number of attack surface risks</p>
     */
    public $AttackSurfaceRisk;

    /**
     * @var integer <p>Count of sensitive operations on the account</p>
     */
    public $AccountSensitiveOperation;

    /**
     * @var integer <p>Number of pending alarms</p>
     */
    public $UnprocessedAlarm;

    /**
     * @var integer <p>Add new event alarm</p>
     */
    public $NumOfNewAlarmEvent;

    /**
     * @var integer <p>New configuration risk</p>
     */
    public $NumOfNewConfigRisk;

    /**
     * @var integer <p>Number of account risk entries</p>
     */
    public $AccountRisk;

    /**
     * @var integer <p>Number of configuration risk entries</p>
     */
    public $ConfigRisk;

    /**
     * @param integer $UnprocessedRisk <p>Number of pending risks</p>
     * @param integer $ConfigurationRisk <p>Number of configuration risks</p>
     * @param integer $BaselineDeviation <p>Baseline risk count</p>
     * @param integer $LeakDetection <p>Number of leakage risks</p>
     * @param integer $SQLBehaviorAnomaly <p>Number of SQL abnormal behavior risks</p>
     * @param integer $PermissionAnomaly <p>Number of permission exception risks</p>
     * @param integer $LoginBehaviorAnomaly <p>Number of login behavior anomaly risks</p>
     * @param integer $AttackSurfaceRisk <p>Number of attack surface risks</p>
     * @param integer $AccountSensitiveOperation <p>Count of sensitive operations on the account</p>
     * @param integer $UnprocessedAlarm <p>Number of pending alarms</p>
     * @param integer $NumOfNewAlarmEvent <p>Add new event alarm</p>
     * @param integer $NumOfNewConfigRisk <p>New configuration risk</p>
     * @param integer $AccountRisk <p>Number of account risk entries</p>
     * @param integer $ConfigRisk <p>Number of configuration risk entries</p>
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
        if (array_key_exists("UnprocessedRisk",$param) and $param["UnprocessedRisk"] !== null) {
            $this->UnprocessedRisk = $param["UnprocessedRisk"];
        }

        if (array_key_exists("ConfigurationRisk",$param) and $param["ConfigurationRisk"] !== null) {
            $this->ConfigurationRisk = $param["ConfigurationRisk"];
        }

        if (array_key_exists("BaselineDeviation",$param) and $param["BaselineDeviation"] !== null) {
            $this->BaselineDeviation = $param["BaselineDeviation"];
        }

        if (array_key_exists("LeakDetection",$param) and $param["LeakDetection"] !== null) {
            $this->LeakDetection = $param["LeakDetection"];
        }

        if (array_key_exists("SQLBehaviorAnomaly",$param) and $param["SQLBehaviorAnomaly"] !== null) {
            $this->SQLBehaviorAnomaly = $param["SQLBehaviorAnomaly"];
        }

        if (array_key_exists("PermissionAnomaly",$param) and $param["PermissionAnomaly"] !== null) {
            $this->PermissionAnomaly = $param["PermissionAnomaly"];
        }

        if (array_key_exists("LoginBehaviorAnomaly",$param) and $param["LoginBehaviorAnomaly"] !== null) {
            $this->LoginBehaviorAnomaly = $param["LoginBehaviorAnomaly"];
        }

        if (array_key_exists("AttackSurfaceRisk",$param) and $param["AttackSurfaceRisk"] !== null) {
            $this->AttackSurfaceRisk = $param["AttackSurfaceRisk"];
        }

        if (array_key_exists("AccountSensitiveOperation",$param) and $param["AccountSensitiveOperation"] !== null) {
            $this->AccountSensitiveOperation = $param["AccountSensitiveOperation"];
        }

        if (array_key_exists("UnprocessedAlarm",$param) and $param["UnprocessedAlarm"] !== null) {
            $this->UnprocessedAlarm = $param["UnprocessedAlarm"];
        }

        if (array_key_exists("NumOfNewAlarmEvent",$param) and $param["NumOfNewAlarmEvent"] !== null) {
            $this->NumOfNewAlarmEvent = $param["NumOfNewAlarmEvent"];
        }

        if (array_key_exists("NumOfNewConfigRisk",$param) and $param["NumOfNewConfigRisk"] !== null) {
            $this->NumOfNewConfigRisk = $param["NumOfNewConfigRisk"];
        }

        if (array_key_exists("AccountRisk",$param) and $param["AccountRisk"] !== null) {
            $this->AccountRisk = $param["AccountRisk"];
        }

        if (array_key_exists("ConfigRisk",$param) and $param["ConfigRisk"] !== null) {
            $this->ConfigRisk = $param["ConfigRisk"];
        }
    }
}
