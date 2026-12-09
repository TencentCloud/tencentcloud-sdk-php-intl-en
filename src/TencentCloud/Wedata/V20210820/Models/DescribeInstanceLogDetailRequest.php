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
 * DescribeInstanceLogDetail request structure.
 *
 * @method string getProjectId() Obtain <p>Project ID</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID</p>
 * @method string getTaskId() Obtain <p>Task ID.</p>
 * @method void setTaskId(string $TaskId) Set <p>Task ID.</p>
 * @method string getCurRunDate() Obtain <p>Data time</p>
 * @method void setCurRunDate(string $CurRunDate) Set <p>Data time</p>
 * @method string getLogLevelType() Obtain <p>Log level. Valid values: Info/Debug/Warn/Error/All</p>
 * @method void setLogLevelType(string $LogLevelType) Set <p>Log level. Valid values: Info/Debug/Warn/Error/All</p>
 * @method string getExecutionFileType() Obtain <p>File type. Valid values: Log/Code</p>
 * @method void setExecutionFileType(string $ExecutionFileType) Set <p>File type. Valid values: Log/Code</p>
 * @method string getExecutionJobId() Obtain <p>Execution id of the unified execution platform. Note: Either ExecutionJobId or "BrokerIp+OriginFileName" must be non-empty.</p>
 * @method void setExecutionJobId(string $ExecutionJobId) Set <p>Execution id of the unified execution platform. Note: Either ExecutionJobId or "BrokerIp+OriginFileName" must be non-empty.</p>
 * @method string getBrokerIp() Obtain <p>Server Ip. Note: Either "BrokerIp+OriginFileName" or ExecutionJobId must be non-empty.</p>
 * @method void setBrokerIp(string $BrokerIp) Set <p>Server Ip. Note: Either "BrokerIp+OriginFileName" or ExecutionJobId must be non-empty.</p>
 * @method string getOriginFileName() Obtain <p>File Name. Note: Either &quot;BrokerIp+OriginFileName&quot; or ExecutionJobId must be non-empty.</p>
 * @method void setOriginFileName(string $OriginFileName) Set <p>File Name. Note: Either &quot;BrokerIp+OriginFileName&quot; or ExecutionJobId must be non-empty.</p>
 * @method integer getStartCount() Obtain <p>Start line</p>
 * @method void setStartCount(integer $StartCount) Set <p>Start line</p>
 * @method integer getLineCount() Obtain <p>Number of lines per query</p>
 * @method void setLineCount(integer $LineCount) Set <p>Number of lines per query</p>
 * @method string getExtInfo() Obtain <p>Extended log query information. It is required when querying logs by page through the unified execution platform API, and is null for the first page.</p>
 * @method void setExtInfo(string $ExtInfo) Set <p>Extended log query information. It is required when querying logs by page through the unified execution platform API, and is null for the first page.</p>
 * @method string getRequestFromSource() Obtain Request source. Valid values: WEB (frontend) and CLIENT (client).
 * @method void setRequestFromSource(string $RequestFromSource) Set Request source. Valid values: WEB (frontend) and CLIENT (client).
 * @method array getInstanceLifeDetailDtoList() Obtain <p>Matches logs based on lifecycle basic data.Note: Required when Dynamic is true.</p>
 * @method void setInstanceLifeDetailDtoList(array $InstanceLifeDetailDtoList) Set <p>Matches logs based on lifecycle basic data.Note: Required when Dynamic is true.</p>
 * @method integer getCurrentLifeRound() Obtain <p>Current lifecycle</p>
 * @method void setCurrentLifeRound(integer $CurrentLifeRound) Set <p>Current lifecycle</p>
 * @method integer getMaxLifeRound() Obtain <p>Total number of lifecycles</p>
 * @method void setMaxLifeRound(integer $MaxLifeRound) Set <p>Total number of lifecycles</p>
 * @method integer getTries() Obtain <p>Number of retries for the current lifecycle</p>
 * @method void setTries(integer $Tries) Set <p>Number of retries for the current lifecycle</p>
 * @method boolean getDynamic() Obtain <p>Dynamically load logs; When Dynamic is true, InstanceLifeDetailDtoList must be passed and cannot be empty.</p>
 * @method void setDynamic(boolean $Dynamic) Set <p>Dynamically load logs; When Dynamic is true, InstanceLifeDetailDtoList must be passed and cannot be empty.</p>
 */
class DescribeInstanceLogDetailRequest extends AbstractModel
{
    /**
     * @var string <p>Project ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Task ID.</p>
     */
    public $TaskId;

    /**
     * @var string <p>Data time</p>
     */
    public $CurRunDate;

    /**
     * @var string <p>Log level. Valid values: Info/Debug/Warn/Error/All</p>
     */
    public $LogLevelType;

    /**
     * @var string <p>File type. Valid values: Log/Code</p>
     */
    public $ExecutionFileType;

    /**
     * @var string <p>Execution id of the unified execution platform. Note: Either ExecutionJobId or "BrokerIp+OriginFileName" must be non-empty.</p>
     */
    public $ExecutionJobId;

    /**
     * @var string <p>Server Ip. Note: Either "BrokerIp+OriginFileName" or ExecutionJobId must be non-empty.</p>
     */
    public $BrokerIp;

    /**
     * @var string <p>File Name. Note: Either &quot;BrokerIp+OriginFileName&quot; or ExecutionJobId must be non-empty.</p>
     */
    public $OriginFileName;

    /**
     * @var integer <p>Start line</p>
     */
    public $StartCount;

    /**
     * @var integer <p>Number of lines per query</p>
     */
    public $LineCount;

    /**
     * @var string <p>Extended log query information. It is required when querying logs by page through the unified execution platform API, and is null for the first page.</p>
     */
    public $ExtInfo;

    /**
     * @var string Request source. Valid values: WEB (frontend) and CLIENT (client).
     */
    public $RequestFromSource;

    /**
     * @var array <p>Matches logs based on lifecycle basic data.Note: Required when Dynamic is true.</p>
     */
    public $InstanceLifeDetailDtoList;

    /**
     * @var integer <p>Current lifecycle</p>
     */
    public $CurrentLifeRound;

    /**
     * @var integer <p>Total number of lifecycles</p>
     */
    public $MaxLifeRound;

    /**
     * @var integer <p>Number of retries for the current lifecycle</p>
     */
    public $Tries;

    /**
     * @var boolean <p>Dynamically load logs; When Dynamic is true, InstanceLifeDetailDtoList must be passed and cannot be empty.</p>
     */
    public $Dynamic;

    /**
     * @param string $ProjectId <p>Project ID</p>
     * @param string $TaskId <p>Task ID.</p>
     * @param string $CurRunDate <p>Data time</p>
     * @param string $LogLevelType <p>Log level. Valid values: Info/Debug/Warn/Error/All</p>
     * @param string $ExecutionFileType <p>File type. Valid values: Log/Code</p>
     * @param string $ExecutionJobId <p>Execution id of the unified execution platform. Note: Either ExecutionJobId or "BrokerIp+OriginFileName" must be non-empty.</p>
     * @param string $BrokerIp <p>Server Ip. Note: Either "BrokerIp+OriginFileName" or ExecutionJobId must be non-empty.</p>
     * @param string $OriginFileName <p>File Name. Note: Either &quot;BrokerIp+OriginFileName&quot; or ExecutionJobId must be non-empty.</p>
     * @param integer $StartCount <p>Start line</p>
     * @param integer $LineCount <p>Number of lines per query</p>
     * @param string $ExtInfo <p>Extended log query information. It is required when querying logs by page through the unified execution platform API, and is null for the first page.</p>
     * @param string $RequestFromSource Request source. Valid values: WEB (frontend) and CLIENT (client).
     * @param array $InstanceLifeDetailDtoList <p>Matches logs based on lifecycle basic data.Note: Required when Dynamic is true.</p>
     * @param integer $CurrentLifeRound <p>Current lifecycle</p>
     * @param integer $MaxLifeRound <p>Total number of lifecycles</p>
     * @param integer $Tries <p>Number of retries for the current lifecycle</p>
     * @param boolean $Dynamic <p>Dynamically load logs; When Dynamic is true, InstanceLifeDetailDtoList must be passed and cannot be empty.</p>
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
        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("CurRunDate",$param) and $param["CurRunDate"] !== null) {
            $this->CurRunDate = $param["CurRunDate"];
        }

        if (array_key_exists("LogLevelType",$param) and $param["LogLevelType"] !== null) {
            $this->LogLevelType = $param["LogLevelType"];
        }

        if (array_key_exists("ExecutionFileType",$param) and $param["ExecutionFileType"] !== null) {
            $this->ExecutionFileType = $param["ExecutionFileType"];
        }

        if (array_key_exists("ExecutionJobId",$param) and $param["ExecutionJobId"] !== null) {
            $this->ExecutionJobId = $param["ExecutionJobId"];
        }

        if (array_key_exists("BrokerIp",$param) and $param["BrokerIp"] !== null) {
            $this->BrokerIp = $param["BrokerIp"];
        }

        if (array_key_exists("OriginFileName",$param) and $param["OriginFileName"] !== null) {
            $this->OriginFileName = $param["OriginFileName"];
        }

        if (array_key_exists("StartCount",$param) and $param["StartCount"] !== null) {
            $this->StartCount = $param["StartCount"];
        }

        if (array_key_exists("LineCount",$param) and $param["LineCount"] !== null) {
            $this->LineCount = $param["LineCount"];
        }

        if (array_key_exists("ExtInfo",$param) and $param["ExtInfo"] !== null) {
            $this->ExtInfo = $param["ExtInfo"];
        }

        if (array_key_exists("RequestFromSource",$param) and $param["RequestFromSource"] !== null) {
            $this->RequestFromSource = $param["RequestFromSource"];
        }

        if (array_key_exists("InstanceLifeDetailDtoList",$param) and $param["InstanceLifeDetailDtoList"] !== null) {
            $this->InstanceLifeDetailDtoList = [];
            foreach ($param["InstanceLifeDetailDtoList"] as $key => $value){
                $obj = new InstanceLifeDetailDto();
                $obj->deserialize($value);
                array_push($this->InstanceLifeDetailDtoList, $obj);
            }
        }

        if (array_key_exists("CurrentLifeRound",$param) and $param["CurrentLifeRound"] !== null) {
            $this->CurrentLifeRound = $param["CurrentLifeRound"];
        }

        if (array_key_exists("MaxLifeRound",$param) and $param["MaxLifeRound"] !== null) {
            $this->MaxLifeRound = $param["MaxLifeRound"];
        }

        if (array_key_exists("Tries",$param) and $param["Tries"] !== null) {
            $this->Tries = $param["Tries"];
        }

        if (array_key_exists("Dynamic",$param) and $param["Dynamic"] !== null) {
            $this->Dynamic = $param["Dynamic"];
        }
    }
}
