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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Incremental migration origin server configuration.
 *
 * @method IncrementalMigrationHttpOriginInfo getOriginInfo() Obtain Origin server information.
 * @method void setOriginInfo(IncrementalMigrationHttpOriginInfo $OriginInfo) Set Origin server information.
 * @method IncrementalMigrationHttpOriginParameter getOriginParameter() Obtain Origin parameters.
 * @method void setOriginParameter(IncrementalMigrationHttpOriginParameter $OriginParameter) Set Origin parameters.
 * @method string getMode() Obtain Origin-pull mode. Valid values:
<li>SYNC: Sync origin-pull;</li>
<li>ASYNC: asynchronous origin-pull.</li>If left blank, the default value is `SYNC` sync origin-pull.
 * @method void setMode(string $Mode) Set Origin-pull mode. Valid values:
<li>SYNC: Sync origin-pull;</li>
<li>ASYNC: asynchronous origin-pull.</li>If left blank, the default value is `SYNC` sync origin-pull.
 * @method IncrementalMigrationHttpOriginCondition getOriginCondition() Obtain Origin-pull condition.
 * @method void setOriginCondition(IncrementalMigrationHttpOriginCondition $OriginCondition) Set Origin-pull condition.
 */
class IncrementalMigrationHttpOriginConfig extends AbstractModel
{
    /**
     * @var IncrementalMigrationHttpOriginInfo Origin server information.
     */
    public $OriginInfo;

    /**
     * @var IncrementalMigrationHttpOriginParameter Origin parameters.
     */
    public $OriginParameter;

    /**
     * @var string Origin-pull mode. Valid values:
<li>SYNC: Sync origin-pull;</li>
<li>ASYNC: asynchronous origin-pull.</li>If left blank, the default value is `SYNC` sync origin-pull.
     */
    public $Mode;

    /**
     * @var IncrementalMigrationHttpOriginCondition Origin-pull condition.
     */
    public $OriginCondition;

    /**
     * @param IncrementalMigrationHttpOriginInfo $OriginInfo Origin server information.
     * @param IncrementalMigrationHttpOriginParameter $OriginParameter Origin parameters.
     * @param string $Mode Origin-pull mode. Valid values:
<li>SYNC: Sync origin-pull;</li>
<li>ASYNC: asynchronous origin-pull.</li>If left blank, the default value is `SYNC` sync origin-pull.
     * @param IncrementalMigrationHttpOriginCondition $OriginCondition Origin-pull condition.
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
        if (array_key_exists("OriginInfo",$param) and $param["OriginInfo"] !== null) {
            $this->OriginInfo = new IncrementalMigrationHttpOriginInfo();
            $this->OriginInfo->deserialize($param["OriginInfo"]);
        }

        if (array_key_exists("OriginParameter",$param) and $param["OriginParameter"] !== null) {
            $this->OriginParameter = new IncrementalMigrationHttpOriginParameter();
            $this->OriginParameter->deserialize($param["OriginParameter"]);
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("OriginCondition",$param) and $param["OriginCondition"] !== null) {
            $this->OriginCondition = new IncrementalMigrationHttpOriginCondition();
            $this->OriginCondition->deserialize($param["OriginCondition"]);
        }
    }
}
