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
 * Brief information of the SQL script
 *
 * @method string getQueryId() Obtain SQL script ID
 * @method void setQueryId(string $QueryId) Set SQL script ID
 * @method string getUpdateTime() Obtain Update timestamp (ms)
 * @method void setUpdateTime(string $UpdateTime) Set Update timestamp (ms)
 */
class QueryBrief extends AbstractModel
{
    /**
     * @var string SQL script ID
     */
    public $QueryId;

    /**
     * @var string Update timestamp (ms)
     */
    public $UpdateTime;

    /**
     * @param string $QueryId SQL script ID
     * @param string $UpdateTime Update timestamp (ms)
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
        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
