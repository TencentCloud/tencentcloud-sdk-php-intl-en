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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL script execution records
 *
 * @method string getEndTime() Obtain <p>End timestamp (in milliseconds)</p>
 * @method void setEndTime(string $EndTime) Set <p>End timestamp (in milliseconds)</p>
 * @method string getErrorMessage() Obtain <p>Error message of the execution failure</p>
 * @method void setErrorMessage(string $ErrorMessage) Set <p>Error message of the execution failure</p>
 * @method array getExecutions() Obtain <p>Subquery execution records</p>
 * @method void setExecutions(array $Executions) Set <p>Subquery execution records</p>
 * @method string getQueryId() Obtain <p>SQL script ID</p>
 * @method void setQueryId(string $QueryId) Set <p>SQL script ID</p>
 * @method string getRunId() Obtain <p>Execution record ID</p>
 * @method void setRunId(string $RunId) Set <p>Execution record ID</p>
 * @method string getRunName() Obtain <p>Execution record name</p>
 * @method void setRunName(string $RunName) Set <p>Execution record name</p>
 * @method string getStartTime() Obtain <p>Start timestamp (in milliseconds)</p>
 * @method void setStartTime(string $StartTime) Set <p>Start timestamp (in milliseconds)</p>
 * @method string getStatus() Obtain <p>Execution status</p>
 * @method void setStatus(string $Status) Set <p>Execution status</p>
 * @method string getTimeCost() Obtain <p>Execution duration (in milliseconds)</p>
 * @method void setTimeCost(string $TimeCost) Set <p>Execution duration (in milliseconds)</p>
 * @method string getSqlSyntax() Obtain <p>SQL syntax tag snapshot: SPARK_SQL-Spark SQL syntax (default), DORIS_SQL-Doris SQL syntax</p><p>Valid values:</p><ul><li>SPARK_SQL: Spark SQL syntax</li><li>DORIS_SQL: Doris SQL syntax</li></ul>
 * @method void setSqlSyntax(string $SqlSyntax) Set <p>SQL syntax tag snapshot: SPARK_SQL-Spark SQL syntax (default), DORIS_SQL-Doris SQL syntax</p><p>Valid values:</p><ul><li>SPARK_SQL: Spark SQL syntax</li><li>DORIS_SQL: Doris SQL syntax</li></ul>
 */
class QueryRun extends AbstractModel
{
    /**
     * @var string <p>End timestamp (in milliseconds)</p>
     */
    public $EndTime;

    /**
     * @var string <p>Error message of the execution failure</p>
     */
    public $ErrorMessage;

    /**
     * @var array <p>Subquery execution records</p>
     */
    public $Executions;

    /**
     * @var string <p>SQL script ID</p>
     */
    public $QueryId;

    /**
     * @var string <p>Execution record ID</p>
     */
    public $RunId;

    /**
     * @var string <p>Execution record name</p>
     */
    public $RunName;

    /**
     * @var string <p>Start timestamp (in milliseconds)</p>
     */
    public $StartTime;

    /**
     * @var string <p>Execution status</p>
     */
    public $Status;

    /**
     * @var string <p>Execution duration (in milliseconds)</p>
     */
    public $TimeCost;

    /**
     * @var string <p>SQL syntax tag snapshot: SPARK_SQL-Spark SQL syntax (default), DORIS_SQL-Doris SQL syntax</p><p>Valid values:</p><ul><li>SPARK_SQL: Spark SQL syntax</li><li>DORIS_SQL: Doris SQL syntax</li></ul>
     */
    public $SqlSyntax;

    /**
     * @param string $EndTime <p>End timestamp (in milliseconds)</p>
     * @param string $ErrorMessage <p>Error message of the execution failure</p>
     * @param array $Executions <p>Subquery execution records</p>
     * @param string $QueryId <p>SQL script ID</p>
     * @param string $RunId <p>Execution record ID</p>
     * @param string $RunName <p>Execution record name</p>
     * @param string $StartTime <p>Start timestamp (in milliseconds)</p>
     * @param string $Status <p>Execution status</p>
     * @param string $TimeCost <p>Execution duration (in milliseconds)</p>
     * @param string $SqlSyntax <p>SQL syntax tag snapshot: SPARK_SQL-Spark SQL syntax (default), DORIS_SQL-Doris SQL syntax</p><p>Valid values:</p><ul><li>SPARK_SQL: Spark SQL syntax</li><li>DORIS_SQL: Doris SQL syntax</li></ul>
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
        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("Executions",$param) and $param["Executions"] !== null) {
            $this->Executions = [];
            foreach ($param["Executions"] as $key => $value){
                $obj = new QueryRunExecution();
                $obj->deserialize($value);
                array_push($this->Executions, $obj);
            }
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("RunId",$param) and $param["RunId"] !== null) {
            $this->RunId = $param["RunId"];
        }

        if (array_key_exists("RunName",$param) and $param["RunName"] !== null) {
            $this->RunName = $param["RunName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("TimeCost",$param) and $param["TimeCost"] !== null) {
            $this->TimeCost = $param["TimeCost"];
        }

        if (array_key_exists("SqlSyntax",$param) and $param["SqlSyntax"] !== null) {
            $this->SqlSyntax = $param["SqlSyntax"];
        }
    }
}
