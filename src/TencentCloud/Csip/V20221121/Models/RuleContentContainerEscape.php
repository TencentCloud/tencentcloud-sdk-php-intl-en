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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Container escape allowlist rule (ContentType=container_escape): process path + process command line. The command line is required and only the allow action is supported.
 *
 * @method string getProcessPath() Obtain <p>Process path (regular expression, optional).</p>
 * @method void setProcessPath(string $ProcessPath) Set <p>Process path (regular expression, optional).</p>
 * @method string getCmdLine() Obtain <p>Process command line (regular expression, required).</p>
 * @method void setCmdLine(string $CmdLine) Set <p>Process command line (regular expression, required).</p>
 */
class RuleContentContainerEscape extends AbstractModel
{
    /**
     * @var string <p>Process path (regular expression, optional).</p>
     */
    public $ProcessPath;

    /**
     * @var string <p>Process command line (regular expression, required).</p>
     */
    public $CmdLine;

    /**
     * @param string $ProcessPath <p>Process path (regular expression, optional).</p>
     * @param string $CmdLine <p>Process command line (regular expression, required).</p>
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
        if (array_key_exists("ProcessPath",$param) and $param["ProcessPath"] !== null) {
            $this->ProcessPath = $param["ProcessPath"];
        }

        if (array_key_exists("CmdLine",$param) and $param["CmdLine"] !== null) {
            $this->CmdLine = $param["CmdLine"];
        }
    }
}
