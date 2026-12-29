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
 * Image Layer Information
 *
 * @method integer getLayerIndex() Obtain <p>Image layer serial number.</p>
 * @method void setLayerIndex(integer $LayerIndex) Set <p>Image layer serial number.</p>
 * @method string getLayerId() Obtain <p>Image layer id.</p>
 * @method void setLayerId(string $LayerId) Set <p>Image layer id.</p>
 * @method string getLayerCmd() Obtain <p>Image layer command line.</p>
 * @method void setLayerCmd(string $LayerCmd) Set <p>Image layer command line.</p>
 * @method integer getSize() Obtain <p>Image layer size.</p>
 * @method void setSize(integer $Size) Set <p>Image layer size.</p>
 * @method string getLayerCreateTime() Obtain <p>Image layer creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLayerCreateTime(string $LayerCreateTime) Set <p>Image layer creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 */
class LocalImageLayer extends AbstractModel
{
    /**
     * @var integer <p>Image layer serial number.</p>
     */
    public $LayerIndex;

    /**
     * @var string <p>Image layer id.</p>
     */
    public $LayerId;

    /**
     * @var string <p>Image layer command line.</p>
     */
    public $LayerCmd;

    /**
     * @var integer <p>Image layer size.</p>
     */
    public $Size;

    /**
     * @var string <p>Image layer creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LayerCreateTime;

    /**
     * @param integer $LayerIndex <p>Image layer serial number.</p>
     * @param string $LayerId <p>Image layer id.</p>
     * @param string $LayerCmd <p>Image layer command line.</p>
     * @param integer $Size <p>Image layer size.</p>
     * @param string $LayerCreateTime <p>Image layer creation time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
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
        if (array_key_exists("LayerIndex",$param) and $param["LayerIndex"] !== null) {
            $this->LayerIndex = $param["LayerIndex"];
        }

        if (array_key_exists("LayerId",$param) and $param["LayerId"] !== null) {
            $this->LayerId = $param["LayerId"];
        }

        if (array_key_exists("LayerCmd",$param) and $param["LayerCmd"] !== null) {
            $this->LayerCmd = $param["LayerCmd"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("LayerCreateTime",$param) and $param["LayerCreateTime"] !== null) {
            $this->LayerCreateTime = $param["LayerCreateTime"];
        }
    }
}
