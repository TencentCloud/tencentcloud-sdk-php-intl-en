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
 * Response structure of the quota modification API.
 *
 * @method boolean getSuccess() Obtain <p>Whether the modification is successful.</p><p>Enumeration values:</p><ul><li>true: Modification succeeded</li><li>false: Modification failed</li></ul>
 * @method void setSuccess(boolean $Success) Set <p>Whether the modification is successful.</p><p>Enumeration values:</p><ul><li>true: Modification succeeded</li><li>false: Modification failed</li></ul>
 * @method boolean getSourceChanged() Obtain <p>Whether the Source field is modified.</p><p>Enumeration values:</p><ul><li>true: The Source field is modified</li><li>false: The Source field is not modified</li></ul>
 * @method void setSourceChanged(boolean $SourceChanged) Set <p>Whether the Source field is modified.</p><p>Enumeration values:</p><ul><li>true: The Source field is modified</li><li>false: The Source field is not modified</li></ul>
 */
class AIGWModifyAIQuotaResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether the modification is successful.</p><p>Enumeration values:</p><ul><li>true: Modification succeeded</li><li>false: Modification failed</li></ul>
     */
    public $Success;

    /**
     * @var boolean <p>Whether the Source field is modified.</p><p>Enumeration values:</p><ul><li>true: The Source field is modified</li><li>false: The Source field is not modified</li></ul>
     */
    public $SourceChanged;

    /**
     * @param boolean $Success <p>Whether the modification is successful.</p><p>Enumeration values:</p><ul><li>true: Modification succeeded</li><li>false: Modification failed</li></ul>
     * @param boolean $SourceChanged <p>Whether the Source field is modified.</p><p>Enumeration values:</p><ul><li>true: The Source field is modified</li><li>false: The Source field is not modified</li></ul>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("SourceChanged",$param) and $param["SourceChanged"] !== null) {
            $this->SourceChanged = $param["SourceChanged"];
        }
    }
}
