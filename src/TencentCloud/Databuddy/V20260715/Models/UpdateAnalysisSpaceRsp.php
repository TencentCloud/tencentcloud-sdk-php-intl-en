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
 * Response to updating a workspace.
 *
 * @method string getAnalysisSpaceId() Obtain Unique identifier of the updated workspace, which is the same as the AnalysisSpaceId in the request.
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set Unique identifier of the updated workspace, which is the same as the AnalysisSpaceId in the request.
 */
class UpdateAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string Unique identifier of the updated workspace, which is the same as the AnalysisSpaceId in the request.
     */
    public $AnalysisSpaceId;

    /**
     * @param string $AnalysisSpaceId Unique identifier of the updated workspace, which is the same as the AnalysisSpaceId in the request.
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
    }
}
