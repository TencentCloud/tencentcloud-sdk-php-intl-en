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
 * SyncLogAnalysisAccessConfig request structure.
 *
 * @method integer getSyncMode() Obtain <p>Synchronization mode.</p>
 * @method void setSyncMode(integer $SyncMode) Set <p>Synchronization mode.</p>
 * @method array getTargetAppIds() Obtain <p>Target appID.</p>
 * @method void setTargetAppIds(array $TargetAppIds) Set <p>Target appID.</p>
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 */
class SyncLogAnalysisAccessConfigRequest extends AbstractModel
{
    /**
     * @var integer <p>Synchronization mode.</p>
     */
    public $SyncMode;

    /**
     * @var array <p>Target appID.</p>
     */
    public $TargetAppIds;

    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @param integer $SyncMode <p>Synchronization mode.</p>
     * @param array $TargetAppIds <p>Target appID.</p>
     * @param array $MemberId <p>Member id of the group account.</p>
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
        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("TargetAppIds",$param) and $param["TargetAppIds"] !== null) {
            $this->TargetAppIds = $param["TargetAppIds"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
