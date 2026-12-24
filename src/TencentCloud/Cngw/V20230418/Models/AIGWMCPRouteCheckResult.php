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
 * Validation result of the MCP routing rule.
 *
 * @method string getConflictRouteId() Obtain <p>Conflicting route ID.</p>
 * @method void setConflictRouteId(string $ConflictRouteId) Set <p>Conflicting route ID.</p>
 * @method boolean getIsConflict() Obtain <p>Whether there is a conflict.</p><p>Enumeration values:</p><ul><li>true: Conflict</li><li>false: No conflict</li></ul>
 * @method void setIsConflict(boolean $IsConflict) Set <p>Whether there is a conflict.</p><p>Enumeration values:</p><ul><li>true: Conflict</li><li>false: No conflict</li></ul>
 * @method string getReason() Obtain <p>Reason for the conflict.</p>
 * @method void setReason(string $Reason) Set <p>Reason for the conflict.</p>
 */
class AIGWMCPRouteCheckResult extends AbstractModel
{
    /**
     * @var string <p>Conflicting route ID.</p>
     */
    public $ConflictRouteId;

    /**
     * @var boolean <p>Whether there is a conflict.</p><p>Enumeration values:</p><ul><li>true: Conflict</li><li>false: No conflict</li></ul>
     */
    public $IsConflict;

    /**
     * @var string <p>Reason for the conflict.</p>
     */
    public $Reason;

    /**
     * @param string $ConflictRouteId <p>Conflicting route ID.</p>
     * @param boolean $IsConflict <p>Whether there is a conflict.</p><p>Enumeration values:</p><ul><li>true: Conflict</li><li>false: No conflict</li></ul>
     * @param string $Reason <p>Reason for the conflict.</p>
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
        if (array_key_exists("ConflictRouteId",$param) and $param["ConflictRouteId"] !== null) {
            $this->ConflictRouteId = $param["ConflictRouteId"];
        }

        if (array_key_exists("IsConflict",$param) and $param["IsConflict"] !== null) {
            $this->IsConflict = $param["IsConflict"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
