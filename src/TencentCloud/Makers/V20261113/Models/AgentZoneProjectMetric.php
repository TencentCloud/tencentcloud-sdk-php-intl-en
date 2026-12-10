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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Call details of a single Agent project under the site
 *
 * @method string getProjectId() Obtain <p>Project ID.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID.</p>
 * @method string getProjectName() Obtain <p>Project name.</p>
 * @method void setProjectName(string $ProjectName) Set <p>Project name.</p>
 * @method integer getAgentCall() Obtain <p>Number of Agent invocations</p>
 * @method void setAgentCall(integer $AgentCall) Set <p>Number of Agent invocations</p>
 * @method integer getModelCall() Obtain <p>Number of model invocations</p>
 * @method void setModelCall(integer $ModelCall) Set <p>Number of model invocations</p>
 */
class AgentZoneProjectMetric extends AbstractModel
{
    /**
     * @var string <p>Project ID.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Project name.</p>
     */
    public $ProjectName;

    /**
     * @var integer <p>Number of Agent invocations</p>
     */
    public $AgentCall;

    /**
     * @var integer <p>Number of model invocations</p>
     */
    public $ModelCall;

    /**
     * @param string $ProjectId <p>Project ID.</p>
     * @param string $ProjectName <p>Project name.</p>
     * @param integer $AgentCall <p>Number of Agent invocations</p>
     * @param integer $ModelCall <p>Number of model invocations</p>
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

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }

        if (array_key_exists("AgentCall",$param) and $param["AgentCall"] !== null) {
            $this->AgentCall = $param["AgentCall"];
        }

        if (array_key_exists("ModelCall",$param) and $param["ModelCall"] !== null) {
            $this->ModelCall = $param["ModelCall"];
        }
    }
}
