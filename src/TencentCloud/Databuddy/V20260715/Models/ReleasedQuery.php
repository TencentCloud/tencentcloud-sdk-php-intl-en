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
 * Published SQL script information
 *
 * @method string getNodePath() Obtain Node path, separated by /
 * @method void setNodePath(string $NodePath) Set Node path, separated by /
 * @method QueryConfig getQueryConfig() Obtain SQL script configuration
 * @method void setQueryConfig(QueryConfig $QueryConfig) Set SQL script configuration
 * @method string getQueryId() Obtain SQL script ID
 * @method void setQueryId(string $QueryId) Set SQL script ID
 * @method string getQueryName() Obtain SQL script name
 * @method void setQueryName(string $QueryName) Set SQL script name
 * @method string getVersionId() Obtain Published version ID
 * @method void setVersionId(string $VersionId) Set Published version ID
 */
class ReleasedQuery extends AbstractModel
{
    /**
     * @var string Node path, separated by /
     */
    public $NodePath;

    /**
     * @var QueryConfig SQL script configuration
     */
    public $QueryConfig;

    /**
     * @var string SQL script ID
     */
    public $QueryId;

    /**
     * @var string SQL script name
     */
    public $QueryName;

    /**
     * @var string Published version ID
     */
    public $VersionId;

    /**
     * @param string $NodePath Node path, separated by /
     * @param QueryConfig $QueryConfig SQL script configuration
     * @param string $QueryId SQL script ID
     * @param string $QueryName SQL script name
     * @param string $VersionId Published version ID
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
        if (array_key_exists("NodePath",$param) and $param["NodePath"] !== null) {
            $this->NodePath = $param["NodePath"];
        }

        if (array_key_exists("QueryConfig",$param) and $param["QueryConfig"] !== null) {
            $this->QueryConfig = new QueryConfig();
            $this->QueryConfig->deserialize($param["QueryConfig"]);
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
