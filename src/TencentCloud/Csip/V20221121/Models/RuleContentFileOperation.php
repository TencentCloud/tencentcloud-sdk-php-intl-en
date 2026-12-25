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
 * EDR file operation rules (ContentType=file_operation, added for high-risk command aggregation and noise reduction).
 *
 * @method RuleContentProcessInfo getProcess() Obtain <p>Command line information of the current process (optional; if not configured, this dimension is not used for matching).</p>
 * @method void setProcess(RuleContentProcessInfo $Process) Set <p>Command line information of the current process (optional; if not configured, this dimension is not used for matching).</p>
 * @method RuleContentProcessInfo getParentProcess() Obtain <p>Command line information of the parent process (optional; if not configured, this dimension is not used for matching).</p>
 * @method void setParentProcess(RuleContentProcessInfo $ParentProcess) Set <p>Command line information of the parent process (optional; if not configured, this dimension is not used for matching).</p>
 * @method string getFilePath() Obtain <p>Target file path (regular expression).</p>
 * @method void setFilePath(string $FilePath) Set <p>Target file path (regular expression).</p>
 * @method array getFileActions() Obtain <p>Action list (multiple selections are in OR relationship): read, write, rename, delete, truncate.</p>
 * @method void setFileActions(array $FileActions) Set <p>Action list (multiple selections are in OR relationship): read, write, rename, delete, truncate.</p>
 */
class RuleContentFileOperation extends AbstractModel
{
    /**
     * @var RuleContentProcessInfo <p>Command line information of the current process (optional; if not configured, this dimension is not used for matching).</p>
     */
    public $Process;

    /**
     * @var RuleContentProcessInfo <p>Command line information of the parent process (optional; if not configured, this dimension is not used for matching).</p>
     */
    public $ParentProcess;

    /**
     * @var string <p>Target file path (regular expression).</p>
     */
    public $FilePath;

    /**
     * @var array <p>Action list (multiple selections are in OR relationship): read, write, rename, delete, truncate.</p>
     */
    public $FileActions;

    /**
     * @param RuleContentProcessInfo $Process <p>Command line information of the current process (optional; if not configured, this dimension is not used for matching).</p>
     * @param RuleContentProcessInfo $ParentProcess <p>Command line information of the parent process (optional; if not configured, this dimension is not used for matching).</p>
     * @param string $FilePath <p>Target file path (regular expression).</p>
     * @param array $FileActions <p>Action list (multiple selections are in OR relationship): read, write, rename, delete, truncate.</p>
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
        if (array_key_exists("Process",$param) and $param["Process"] !== null) {
            $this->Process = new RuleContentProcessInfo();
            $this->Process->deserialize($param["Process"]);
        }

        if (array_key_exists("ParentProcess",$param) and $param["ParentProcess"] !== null) {
            $this->ParentProcess = new RuleContentProcessInfo();
            $this->ParentProcess->deserialize($param["ParentProcess"]);
        }

        if (array_key_exists("FilePath",$param) and $param["FilePath"] !== null) {
            $this->FilePath = $param["FilePath"];
        }

        if (array_key_exists("FileActions",$param) and $param["FileActions"] !== null) {
            $this->FileActions = $param["FileActions"];
        }
    }
}
