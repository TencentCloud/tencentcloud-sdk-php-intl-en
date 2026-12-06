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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifySubtitleTemplate request structure.
 *
 * @method SubtitleTemplate getSubtitleTemplate() Obtain <p>Live subtitling template.</p>
 * @method void setSubtitleTemplate(SubtitleTemplate $SubtitleTemplate) Set <p>Live subtitling template.</p>
 */
class ModifySubtitleTemplateRequest extends AbstractModel
{
    /**
     * @var SubtitleTemplate <p>Live subtitling template.</p>
     */
    public $SubtitleTemplate;

    /**
     * @param SubtitleTemplate $SubtitleTemplate <p>Live subtitling template.</p>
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
        if (array_key_exists("SubtitleTemplate",$param) and $param["SubtitleTemplate"] !== null) {
            $this->SubtitleTemplate = new SubtitleTemplate();
            $this->SubtitleTemplate->deserialize($param["SubtitleTemplate"]);
        }
    }
}
