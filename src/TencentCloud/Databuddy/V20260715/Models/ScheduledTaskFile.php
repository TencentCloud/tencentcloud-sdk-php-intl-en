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
 * Files referenced in scheduled task prompts
 *
 * @method string getFileId() Obtain <p>File identifier, consistent with the FileId in the placeholder [file:FileId/Name] in the Prompt; Only [A-Za-z0-9._-] is supported</p>
 * @method void setFileId(string $FileId) Set <p>File identifier, consistent with the FileId in the placeholder [file:FileId/Name] in the Prompt; Only [A-Za-z0-9._-] is supported</p>
 * @method string getName() Obtain <p>File name, consistent with the Name in the placeholder [file:FileId/Name] in the Prompt</p>
 * @method void setName(string $Name) Set <p>File name, consistent with the Name in the placeholder [file:FileId/Name] in the Prompt</p>
 * @method string getCosUrl() Obtain <p>Downloadable COS URL (signature allowed), used only for one-time writing to the sandbox</p>
 * @method void setCosUrl(string $CosUrl) Set <p>Downloadable COS URL (signature allowed), used only for one-time writing to the sandbox</p>
 */
class ScheduledTaskFile extends AbstractModel
{
    /**
     * @var string <p>File identifier, consistent with the FileId in the placeholder [file:FileId/Name] in the Prompt; Only [A-Za-z0-9._-] is supported</p>
     */
    public $FileId;

    /**
     * @var string <p>File name, consistent with the Name in the placeholder [file:FileId/Name] in the Prompt</p>
     */
    public $Name;

    /**
     * @var string <p>Downloadable COS URL (signature allowed), used only for one-time writing to the sandbox</p>
     */
    public $CosUrl;

    /**
     * @param string $FileId <p>File identifier, consistent with the FileId in the placeholder [file:FileId/Name] in the Prompt; Only [A-Za-z0-9._-] is supported</p>
     * @param string $Name <p>File name, consistent with the Name in the placeholder [file:FileId/Name] in the Prompt</p>
     * @param string $CosUrl <p>Downloadable COS URL (signature allowed), used only for one-time writing to the sandbox</p>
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
        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("CosUrl",$param) and $param["CosUrl"] !== null) {
            $this->CosUrl = $param["CosUrl"];
        }
    }
}
