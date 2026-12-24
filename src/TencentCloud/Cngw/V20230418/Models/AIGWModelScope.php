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
 * Available scope of AI gateway models
 *
 * @method string getScopeType() Obtain <p>Scope type.</p><p>Enumeration values:</p><ul><li>ALL: Allow all access</li><li>ALLOWLIST: List of models allowed to access</li><li>MAG: Model access group</li></ul>
 * @method void setScopeType(string $ScopeType) Set <p>Scope type.</p><p>Enumeration values:</p><ul><li>ALL: Allow all access</li><li>ALLOWLIST: List of models allowed to access</li><li>MAG: Model access group</li></ul>
 * @method array getAllowList() Obtain <p>List of models allowed to access. Set this parameter when ScopeType=ALLOWLIST.</p>
 * @method void setAllowList(array $AllowList) Set <p>List of models allowed to access. Set this parameter when ScopeType=ALLOWLIST.</p>
 * @method array getMagRefs() Obtain <p>Model access group. Set this parameter when ScopeType=MAG.</p>
 * @method void setMagRefs(array $MagRefs) Set <p>Model access group. Set this parameter when ScopeType=MAG.</p>
 * @method array getAllowedModels() Obtain <p>List of models and providers allowed to access. If set, this list is used as the model scope.</p>
 * @method void setAllowedModels(array $AllowedModels) Set <p>List of models and providers allowed to access. If set, this list is used as the model scope.</p>
 * @method AIGWTimeWindowConfig getTimeWindow() Obtain <p>Unified time window for the ALL or MAG scope. This parameter is mutually exclusive with ModelTimeWindows.</p>
 * @method void setTimeWindow(AIGWTimeWindowConfig $TimeWindow) Set <p>Unified time window for the ALL or MAG scope. This parameter is mutually exclusive with ModelTimeWindows.</p>
 * @method array getModelTimeWindows() Obtain <p>Time window for each model and provider combination within the ALLOWLIST scope.</p>
 * @method void setModelTimeWindows(array $ModelTimeWindows) Set <p>Time window for each model and provider combination within the ALLOWLIST scope.</p>
 */
class AIGWModelScope extends AbstractModel
{
    /**
     * @var string <p>Scope type.</p><p>Enumeration values:</p><ul><li>ALL: Allow all access</li><li>ALLOWLIST: List of models allowed to access</li><li>MAG: Model access group</li></ul>
     */
    public $ScopeType;

    /**
     * @var array <p>List of models allowed to access. Set this parameter when ScopeType=ALLOWLIST.</p>
     */
    public $AllowList;

    /**
     * @var array <p>Model access group. Set this parameter when ScopeType=MAG.</p>
     */
    public $MagRefs;

    /**
     * @var array <p>List of models and providers allowed to access. If set, this list is used as the model scope.</p>
     */
    public $AllowedModels;

    /**
     * @var AIGWTimeWindowConfig <p>Unified time window for the ALL or MAG scope. This parameter is mutually exclusive with ModelTimeWindows.</p>
     */
    public $TimeWindow;

    /**
     * @var array <p>Time window for each model and provider combination within the ALLOWLIST scope.</p>
     */
    public $ModelTimeWindows;

    /**
     * @param string $ScopeType <p>Scope type.</p><p>Enumeration values:</p><ul><li>ALL: Allow all access</li><li>ALLOWLIST: List of models allowed to access</li><li>MAG: Model access group</li></ul>
     * @param array $AllowList <p>List of models allowed to access. Set this parameter when ScopeType=ALLOWLIST.</p>
     * @param array $MagRefs <p>Model access group. Set this parameter when ScopeType=MAG.</p>
     * @param array $AllowedModels <p>List of models and providers allowed to access. If set, this list is used as the model scope.</p>
     * @param AIGWTimeWindowConfig $TimeWindow <p>Unified time window for the ALL or MAG scope. This parameter is mutually exclusive with ModelTimeWindows.</p>
     * @param array $ModelTimeWindows <p>Time window for each model and provider combination within the ALLOWLIST scope.</p>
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
        if (array_key_exists("ScopeType",$param) and $param["ScopeType"] !== null) {
            $this->ScopeType = $param["ScopeType"];
        }

        if (array_key_exists("AllowList",$param) and $param["AllowList"] !== null) {
            $this->AllowList = $param["AllowList"];
        }

        if (array_key_exists("MagRefs",$param) and $param["MagRefs"] !== null) {
            $this->MagRefs = $param["MagRefs"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }

        if (array_key_exists("TimeWindow",$param) and $param["TimeWindow"] !== null) {
            $this->TimeWindow = new AIGWTimeWindowConfig();
            $this->TimeWindow->deserialize($param["TimeWindow"]);
        }

        if (array_key_exists("ModelTimeWindows",$param) and $param["ModelTimeWindows"] !== null) {
            $this->ModelTimeWindows = [];
            foreach ($param["ModelTimeWindows"] as $key => $value){
                $obj = new AIGWModelTimeWindow();
                $obj->deserialize($value);
                array_push($this->ModelTimeWindows, $obj);
            }
        }
    }
}
