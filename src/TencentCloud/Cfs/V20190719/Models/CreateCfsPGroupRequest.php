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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateCfsPGroup request structure.
 *
 * @method string getName() Obtain Permission group name. It supports 1–64 characters and can only include Chinese characters, letters, digits, underscores, or hyphens.
 * @method void setName(string $Name) Set Permission group name. It supports 1–64 characters and can only include Chinese characters, letters, digits, underscores, or hyphens.
 * @method string getDescInfo() Obtain Permission group description information. It supports 1–255 characters.
 * @method void setDescInfo(string $DescInfo) Set Permission group description information. It supports 1–255 characters.
 */
class CreateCfsPGroupRequest extends AbstractModel
{
    /**
     * @var string Permission group name. It supports 1–64 characters and can only include Chinese characters, letters, digits, underscores, or hyphens.
     */
    public $Name;

    /**
     * @var string Permission group description information. It supports 1–255 characters.
     */
    public $DescInfo;

    /**
     * @param string $Name Permission group name. It supports 1–64 characters and can only include Chinese characters, letters, digits, underscores, or hyphens.
     * @param string $DescInfo Permission group description information. It supports 1–255 characters.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DescInfo",$param) and $param["DescInfo"] !== null) {
            $this->DescInfo = $param["DescInfo"];
        }
    }
}
