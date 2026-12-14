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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 
 *
 * @method string getModel() Obtain 
 * @method void setModel(string $Model) Set 
 * @method string getPromptMode() Obtain 
 * @method void setPromptMode(string $PromptMode) Set 
 */
class CharacterSceneConfig extends AbstractModel
{
    /**
     * @var string 
     */
    public $Model;

    /**
     * @var string 
     */
    public $PromptMode;

    /**
     * @param string $Model 
     * @param string $PromptMode 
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("PromptMode",$param) and $param["PromptMode"] !== null) {
            $this->PromptMode = $param["PromptMode"];
        }
    }
}
