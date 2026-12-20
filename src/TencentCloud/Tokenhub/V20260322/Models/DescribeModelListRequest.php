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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeModelList request structure.
 *
 * @method array getModelIds() Obtain <p>Model ID list. Supports up to 10, duplicates not supported.</p>
 * @method void setModelIds(array $ModelIds) Set <p>Model ID list. Supports up to 10, duplicates not supported.</p>
 * @method array getModelNames() Obtain <p>Model name list. A maximum of 10, duplicates not supported.</p>
 * @method void setModelNames(array $ModelNames) Set <p>Model name list. A maximum of 10, duplicates not supported.</p>
 * @method array getModelTypes() Obtain <p>Model type list, filter models of the specified type. A maximum of 10, no support for duplicates. Values: Text, Vision, Multimodal, Speech, Embedding.</p>
 * @method void setModelTypes(array $ModelTypes) Set <p>Model type list, filter models of the specified type. A maximum of 10, no support for duplicates. Values: Text, Vision, Multimodal, Speech, Embedding.</p>
 * @method array getTags() Obtain <p>Model tag</p>
 * @method void setTags(array $Tags) Set <p>Model tag</p>
 * @method integer getLimit() Obtain <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
 * @method integer getOffset() Obtain <p>Offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. Default value: 0.</p>
 */
class DescribeModelListRequest extends AbstractModel
{
    /**
     * @var array <p>Model ID list. Supports up to 10, duplicates not supported.</p>
     */
    public $ModelIds;

    /**
     * @var array <p>Model name list. A maximum of 10, duplicates not supported.</p>
     */
    public $ModelNames;

    /**
     * @var array <p>Model type list, filter models of the specified type. A maximum of 10, no support for duplicates. Values: Text, Vision, Multimodal, Speech, Embedding.</p>
     */
    public $ModelTypes;

    /**
     * @var array <p>Model tag</p>
     */
    public $Tags;

    /**
     * @var integer <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @param array $ModelIds <p>Model ID list. Supports up to 10, duplicates not supported.</p>
     * @param array $ModelNames <p>Model name list. A maximum of 10, duplicates not supported.</p>
     * @param array $ModelTypes <p>Model type list, filter models of the specified type. A maximum of 10, no support for duplicates. Values: Text, Vision, Multimodal, Speech, Embedding.</p>
     * @param array $Tags <p>Model tag</p>
     * @param integer $Limit <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
     * @param integer $Offset <p>Offset. Default value: 0.</p>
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
        if (array_key_exists("ModelIds",$param) and $param["ModelIds"] !== null) {
            $this->ModelIds = $param["ModelIds"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("ModelTypes",$param) and $param["ModelTypes"] !== null) {
            $this->ModelTypes = $param["ModelTypes"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
