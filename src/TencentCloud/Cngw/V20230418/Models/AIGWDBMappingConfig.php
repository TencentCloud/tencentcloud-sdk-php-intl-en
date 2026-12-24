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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Database mapping configuration
 *
 * @method string getMode() Obtain <p>Mapping mode.</p><p>Enumeration values:</p><ul><li>table: table-level</li><li>database: database-level</li></ul>
 * @method void setMode(string $Mode) Set <p>Mapping mode.</p><p>Enumeration values:</p><ul><li>table: table-level</li><li>database: database-level</li></ul>
 * @method string getSourceId() Obtain <p>Database service source ID.</p>
 * @method void setSourceId(string $SourceId) Set <p>Database service source ID.</p>
 * @method string getDatabase() Obtain <p>Bound database name.</p>
 * @method void setDatabase(string $Database) Set <p>Bound database name.</p>
 * @method string getSourceName() Obtain <p>Source display name.</p>
 * @method void setSourceName(string $SourceName) Set <p>Source display name.</p>
 */
class AIGWDBMappingConfig extends AbstractModel
{
    /**
     * @var string <p>Mapping mode.</p><p>Enumeration values:</p><ul><li>table: table-level</li><li>database: database-level</li></ul>
     */
    public $Mode;

    /**
     * @var string <p>Database service source ID.</p>
     */
    public $SourceId;

    /**
     * @var string <p>Bound database name.</p>
     */
    public $Database;

    /**
     * @var string <p>Source display name.</p>
     */
    public $SourceName;

    /**
     * @param string $Mode <p>Mapping mode.</p><p>Enumeration values:</p><ul><li>table: table-level</li><li>database: database-level</li></ul>
     * @param string $SourceId <p>Database service source ID.</p>
     * @param string $Database <p>Bound database name.</p>
     * @param string $SourceName <p>Source display name.</p>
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }
    }
}
