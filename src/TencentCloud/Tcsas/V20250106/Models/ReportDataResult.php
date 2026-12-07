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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Common response of data report queries.
 *
 * @method string getDataResult() Obtain <p>Base64-encoded result data.</p>
 * @method void setDataResult(string $DataResult) Set <p>Base64-encoded result data.</p>
 * @method string getExecSql() Obtain <p>Executed SQL statement.</p>
 * @method void setExecSql(string $ExecSql) Set <p>Executed SQL statement.</p>
 * @method integer getExecTime() Obtain <p>Execution duration, in milliseconds.</p>
 * @method void setExecTime(integer $ExecTime) Set <p>Execution duration, in milliseconds.</p>
 * @method string getIndexId() Obtain <p>Metric ID.</p>
 * @method void setIndexId(string $IndexId) Set <p>Metric ID.</p>
 */
class ReportDataResult extends AbstractModel
{
    /**
     * @var string <p>Base64-encoded result data.</p>
     */
    public $DataResult;

    /**
     * @var string <p>Executed SQL statement.</p>
     */
    public $ExecSql;

    /**
     * @var integer <p>Execution duration, in milliseconds.</p>
     */
    public $ExecTime;

    /**
     * @var string <p>Metric ID.</p>
     */
    public $IndexId;

    /**
     * @param string $DataResult <p>Base64-encoded result data.</p>
     * @param string $ExecSql <p>Executed SQL statement.</p>
     * @param integer $ExecTime <p>Execution duration, in milliseconds.</p>
     * @param string $IndexId <p>Metric ID.</p>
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
        if (array_key_exists("DataResult",$param) and $param["DataResult"] !== null) {
            $this->DataResult = $param["DataResult"];
        }

        if (array_key_exists("ExecSql",$param) and $param["ExecSql"] !== null) {
            $this->ExecSql = $param["ExecSql"];
        }

        if (array_key_exists("ExecTime",$param) and $param["ExecTime"] !== null) {
            $this->ExecTime = $param["ExecTime"];
        }

        if (array_key_exists("IndexId",$param) and $param["IndexId"] !== null) {
            $this->IndexId = $param["IndexId"];
        }
    }
}
