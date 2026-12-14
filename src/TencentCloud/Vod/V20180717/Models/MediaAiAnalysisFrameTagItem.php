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
 * Information about intelligent frame-by-frame labeling results.
 *
 * @method string getTag() Obtain Frame-by-frame label name.
 * @method void setTag(string $Tag) Set Frame-by-frame label name.
 * @method array getCategorySet() Obtain List of categories for the frame-by-frame label name. CategorySet.N represents the (N+1)th level category.
For example, if Tag is "tower", CategorySet contains two elements: CategorySet.0 is "scene", and CategorySet.1 is "building", indicating that the frame-by-frame label is "tower", with the level-1 category being "scene" and the level-2 category being "building".
 * @method void setCategorySet(array $CategorySet) Set List of categories for the frame-by-frame label name. CategorySet.N represents the (N+1)th level category.
For example, if Tag is "tower", CategorySet contains two elements: CategorySet.0 is "scene", and CategorySet.1 is "building", indicating that the frame-by-frame label is "tower", with the level-1 category being "scene" and the level-2 category being "building".
 * @method float getConfidence() Obtain Confidence score of the frame-by-frame label. Valid values: 0–100.
 * @method void setConfidence(float $Confidence) Set Confidence score of the frame-by-frame label. Valid values: 0–100.
 */
class MediaAiAnalysisFrameTagItem extends AbstractModel
{
    /**
     * @var string Frame-by-frame label name.
     */
    public $Tag;

    /**
     * @var array List of categories for the frame-by-frame label name. CategorySet.N represents the (N+1)th level category.
For example, if Tag is "tower", CategorySet contains two elements: CategorySet.0 is "scene", and CategorySet.1 is "building", indicating that the frame-by-frame label is "tower", with the level-1 category being "scene" and the level-2 category being "building".
     */
    public $CategorySet;

    /**
     * @var float Confidence score of the frame-by-frame label. Valid values: 0–100.
     */
    public $Confidence;

    /**
     * @param string $Tag Frame-by-frame label name.
     * @param array $CategorySet List of categories for the frame-by-frame label name. CategorySet.N represents the (N+1)th level category.
For example, if Tag is "tower", CategorySet contains two elements: CategorySet.0 is "scene", and CategorySet.1 is "building", indicating that the frame-by-frame label is "tower", with the level-1 category being "scene" and the level-2 category being "building".
     * @param float $Confidence Confidence score of the frame-by-frame label. Valid values: 0–100.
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
        if (array_key_exists("Tag",$param) and $param["Tag"] !== null) {
            $this->Tag = $param["Tag"];
        }

        if (array_key_exists("CategorySet",$param) and $param["CategorySet"] !== null) {
            $this->CategorySet = $param["CategorySet"];
        }

        if (array_key_exists("Confidence",$param) and $param["Confidence"] !== null) {
            $this->Confidence = $param["Confidence"];
        }
    }
}
