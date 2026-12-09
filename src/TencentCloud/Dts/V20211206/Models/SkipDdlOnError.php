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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 
 *
 * @method array getTables() Obtain 
 * @method void setTables(array $Tables) Set 
 * @method array getErrorCodes() Obtain 
 * @method void setErrorCodes(array $ErrorCodes) Set 
 */
class SkipDdlOnError extends AbstractModel
{
    /**
     * @var array 
     */
    public $Tables;

    /**
     * @var array 
     */
    public $ErrorCodes;

    /**
     * @param array $Tables 
     * @param array $ErrorCodes 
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
        if (array_key_exists("Tables",$param) and $param["Tables"] !== null) {
            $this->Tables = $param["Tables"];
        }

        if (array_key_exists("ErrorCodes",$param) and $param["ErrorCodes"] !== null) {
            $this->ErrorCodes = $param["ErrorCodes"];
        }
    }
}
