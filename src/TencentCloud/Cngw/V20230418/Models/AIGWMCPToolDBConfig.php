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
 * Database tool configuration
 *
 * @method string getSqlTemplate() Obtain <p>Parameterized SQL template.</p>
 * @method void setSqlTemplate(string $SqlTemplate) Set <p>Parameterized SQL template.</p>
 * @method array getParams() Obtain <p>Executor parameter definition.</p>
 * @method void setParams(array $Params) Set <p>Executor parameter definition.</p>
 * @method string getDatabase() Obtain <p>Database name parsed from the template.</p>
 * @method void setDatabase(string $Database) Set <p>Database name parsed from the template.</p>
 * @method string getTable() Obtain <p>Table name parsed from the template.</p>
 * @method void setTable(string $Table) Set <p>Table name parsed from the template.</p>
 */
class AIGWMCPToolDBConfig extends AbstractModel
{
    /**
     * @var string <p>Parameterized SQL template.</p>
     */
    public $SqlTemplate;

    /**
     * @var array <p>Executor parameter definition.</p>
     */
    public $Params;

    /**
     * @var string <p>Database name parsed from the template.</p>
     */
    public $Database;

    /**
     * @var string <p>Table name parsed from the template.</p>
     */
    public $Table;

    /**
     * @param string $SqlTemplate <p>Parameterized SQL template.</p>
     * @param array $Params <p>Executor parameter definition.</p>
     * @param string $Database <p>Database name parsed from the template.</p>
     * @param string $Table <p>Table name parsed from the template.</p>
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
        if (array_key_exists("SqlTemplate",$param) and $param["SqlTemplate"] !== null) {
            $this->SqlTemplate = $param["SqlTemplate"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = [];
            foreach ($param["Params"] as $key => $value){
                $obj = new AIGWMCPToolDBParam();
                $obj->deserialize($value);
                array_push($this->Params, $obj);
            }
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("Table",$param) and $param["Table"] !== null) {
            $this->Table = $param["Table"];
        }
    }
}
