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
 * Output of an AIGC image generation task.
 *
 * @method array getFileInfos() Obtain <p>Information of the output file of an AIGC image generation task.</p>
 * @method void setFileInfos(array $FileInfos) Set <p>Information of the output file of an AIGC image generation task.</p>
 * @method AigcImageTaskUsage getUsage() Obtain <p>Usage of AIGC image generation tasks.</p>
 * @method void setUsage(AigcImageTaskUsage $Usage) Set <p>Usage of AIGC image generation tasks.</p>
 * @method AigcImageTaskSvgUsage getSvgUsage() Obtain <p>Average usage of AIGC image generation tasks.</p>
 * @method void setSvgUsage(AigcImageTaskSvgUsage $SvgUsage) Set <p>Average usage of AIGC image generation tasks.</p>
 */
class AigcImageTaskOutput extends AbstractModel
{
    /**
     * @var array <p>Information of the output file of an AIGC image generation task.</p>
     */
    public $FileInfos;

    /**
     * @var AigcImageTaskUsage <p>Usage of AIGC image generation tasks.</p>
     */
    public $Usage;

    /**
     * @var AigcImageTaskSvgUsage <p>Average usage of AIGC image generation tasks.</p>
     */
    public $SvgUsage;

    /**
     * @param array $FileInfos <p>Information of the output file of an AIGC image generation task.</p>
     * @param AigcImageTaskUsage $Usage <p>Usage of AIGC image generation tasks.</p>
     * @param AigcImageTaskSvgUsage $SvgUsage <p>Average usage of AIGC image generation tasks.</p>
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
        if (array_key_exists("FileInfos",$param) and $param["FileInfos"] !== null) {
            $this->FileInfos = [];
            foreach ($param["FileInfos"] as $key => $value){
                $obj = new AigcImageTaskOutputFileInfo();
                $obj->deserialize($value);
                array_push($this->FileInfos, $obj);
            }
        }

        if (array_key_exists("Usage",$param) and $param["Usage"] !== null) {
            $this->Usage = new AigcImageTaskUsage();
            $this->Usage->deserialize($param["Usage"]);
        }

        if (array_key_exists("SvgUsage",$param) and $param["SvgUsage"] !== null) {
            $this->SvgUsage = new AigcImageTaskSvgUsage();
            $this->SvgUsage->deserialize($param["SvgUsage"]);
        }
    }
}
