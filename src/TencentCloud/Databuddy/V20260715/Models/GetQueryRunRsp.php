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
 * Response to the request for obtaining SQL script run records
 *
 * @method string getContent() Obtain <p>Execution content.</p>
 * @method void setContent(string $Content) Set <p>Execution content.</p>
 * @method string getCostTime() Obtain <p>Execution duration (ms).</p>
 * @method void setCostTime(string $CostTime) Set <p>Execution duration (ms).</p>
 * @method string getCreateTime() Obtain <p>Execution start time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Execution start time.</p>
 * @method string getDashBoardConf() Obtain <p>Dashboard configuration.</p>
 * @method void setDashBoardConf(string $DashBoardConf) Set <p>Dashboard configuration.</p>
 * @method string getData() Obtain <p>Result data.</p>
 * @method void setData(string $Data) Set <p>Result data.</p>
 * @method string getResultFilePath() Obtain <p>Result file path.</p>
 * @method void setResultFilePath(string $ResultFilePath) Set <p>Result file path.</p>
 * @method array getResultSchema() Obtain <p>List of result fields.</p>
 * @method void setResultSchema(array $ResultSchema) Set <p>List of result fields.</p>
 * @method string getTotalCount() Obtain <p>Total number of result rows.</p>
 * @method void setTotalCount(string $TotalCount) Set <p>Total number of result rows.</p>
 * @method string getDashboardConf() Obtain <p>Dashboard configuration.</p>
 * @method void setDashboardConf(string $DashboardConf) Set <p>Dashboard configuration.</p>
 */
class GetQueryRunRsp extends AbstractModel
{
    /**
     * @var string <p>Execution content.</p>
     */
    public $Content;

    /**
     * @var string <p>Execution duration (ms).</p>
     */
    public $CostTime;

    /**
     * @var string <p>Execution start time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Dashboard configuration.</p>
     */
    public $DashBoardConf;

    /**
     * @var string <p>Result data.</p>
     */
    public $Data;

    /**
     * @var string <p>Result file path.</p>
     */
    public $ResultFilePath;

    /**
     * @var array <p>List of result fields.</p>
     */
    public $ResultSchema;

    /**
     * @var string <p>Total number of result rows.</p>
     */
    public $TotalCount;

    /**
     * @var string <p>Dashboard configuration.</p>
     */
    public $DashboardConf;

    /**
     * @param string $Content <p>Execution content.</p>
     * @param string $CostTime <p>Execution duration (ms).</p>
     * @param string $CreateTime <p>Execution start time.</p>
     * @param string $DashBoardConf <p>Dashboard configuration.</p>
     * @param string $Data <p>Result data.</p>
     * @param string $ResultFilePath <p>Result file path.</p>
     * @param array $ResultSchema <p>List of result fields.</p>
     * @param string $TotalCount <p>Total number of result rows.</p>
     * @param string $DashboardConf <p>Dashboard configuration.</p>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("CostTime",$param) and $param["CostTime"] !== null) {
            $this->CostTime = $param["CostTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("DashBoardConf",$param) and $param["DashBoardConf"] !== null) {
            $this->DashBoardConf = $param["DashBoardConf"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("ResultFilePath",$param) and $param["ResultFilePath"] !== null) {
            $this->ResultFilePath = $param["ResultFilePath"];
        }

        if (array_key_exists("ResultSchema",$param) and $param["ResultSchema"] !== null) {
            $this->ResultSchema = [];
            foreach ($param["ResultSchema"] as $key => $value){
                $obj = new QueryResultColumn();
                $obj->deserialize($value);
                array_push($this->ResultSchema, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("DashboardConf",$param) and $param["DashboardConf"] !== null) {
            $this->DashboardConf = $param["DashboardConf"];
        }
    }
}
