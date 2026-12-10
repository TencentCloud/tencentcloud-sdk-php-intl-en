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
 * GetAnalysisSpace request structure.
 *
 * @method string getAnalysisSpaceId() Obtain <p>Unique identifier of the analysis space. It can be obtained from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Unique identifier of the analysis space. It can be obtained from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID. It can be obtained from the current DataBuddy workspace context.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. It can be obtained from the current DataBuddy workspace context.</p>
 */
class GetAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the analysis space. It can be obtained from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Workspace ID. It can be obtained from the current DataBuddy workspace context.</p>
     */
    public $WorkspaceId;

    /**
     * @param string $AnalysisSpaceId <p>Unique identifier of the analysis space. It can be obtained from the return value of CreateAnalysisSpace, the list items of ListAnalysisSpaces, or the return value of GetAnalysisSpace.</p>
     * @param string $WorkspaceId <p>Workspace ID. It can be obtained from the current DataBuddy workspace context.</p>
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
        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
