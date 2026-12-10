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
 * CreateAnalysisSpace response parameters structure (only the Key is returned; for details, call GetAnalysisSpace).
 *
 * @method string getAnalysisSpaceId() Obtain Unique identifier of the created analysis space. Save this value for subsequent calls to GetAnalysisSpace, UpdateAnalysisSpace, DeleteAnalysisSpace, and resource binding APIs.
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set Unique identifier of the created analysis space. Save this value for subsequent calls to GetAnalysisSpace, UpdateAnalysisSpace, DeleteAnalysisSpace, and resource binding APIs.
 * @method string getPrepareStatus() Obtain <p>Data asset preparation status. Valid values: READY (synchronous execution) and PREPARING (background preparation).</p>
 * @method void setPrepareStatus(string $PrepareStatus) Set <p>Data asset preparation status. Valid values: READY (synchronous execution) and PREPARING (background preparation).</p>
 */
class CreateAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string Unique identifier of the created analysis space. Save this value for subsequent calls to GetAnalysisSpace, UpdateAnalysisSpace, DeleteAnalysisSpace, and resource binding APIs.
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Data asset preparation status. Valid values: READY (synchronous execution) and PREPARING (background preparation).</p>
     */
    public $PrepareStatus;

    /**
     * @param string $AnalysisSpaceId Unique identifier of the created analysis space. Save this value for subsequent calls to GetAnalysisSpace, UpdateAnalysisSpace, DeleteAnalysisSpace, and resource binding APIs.
     * @param string $PrepareStatus <p>Data asset preparation status. Valid values: READY (synchronous execution) and PREPARING (background preparation).</p>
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

        if (array_key_exists("PrepareStatus",$param) and $param["PrepareStatus"] !== null) {
            $this->PrepareStatus = $param["PrepareStatus"];
        }
    }
}
