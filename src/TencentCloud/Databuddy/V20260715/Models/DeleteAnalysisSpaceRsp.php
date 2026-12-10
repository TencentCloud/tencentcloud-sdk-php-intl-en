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
 * Delete analysis space response.
 *
 * @method string getAnalysisSpaceId() Obtain Unique ID of the deleted analysis space, consistent with the AnalysisSpaceId in the request.
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set Unique ID of the deleted analysis space, consistent with the AnalysisSpaceId in the request.
 * @method boolean getStatus() Obtain Whether deletion was successful
 * @method void setStatus(boolean $Status) Set Whether deletion was successful
 */
class DeleteAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string Unique ID of the deleted analysis space, consistent with the AnalysisSpaceId in the request.
     */
    public $AnalysisSpaceId;

    /**
     * @var boolean Whether deletion was successful
     */
    public $Status;

    /**
     * @param string $AnalysisSpaceId Unique ID of the deleted analysis space, consistent with the AnalysisSpaceId in the request.
     * @param boolean $Status Whether deletion was successful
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
