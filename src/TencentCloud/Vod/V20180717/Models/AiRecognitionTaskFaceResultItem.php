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
 * Face recognition result
 *
 * @method string getId() Obtain Unique ID of the person.
 * @method void setId(string $Id) Set Unique ID of the person.
 * @method string getType() Obtain Type of the person library, indicating which person library the recognized person comes from:
<li>Default: default person library;</li>
<li>UserDefine: user-defined character library.</li>
 * @method void setType(string $Type) Set Type of the person library, indicating which person library the recognized person comes from:
<li>Default: default person library;</li>
<li>UserDefine: user-defined character library.</li>
 * @method string getName() Obtain Character name.
 * @method void setName(string $Name) Set Character name.
 * @method array getSegmentSet() Obtain Result set of segments where the character appears.
 * @method void setSegmentSet(array $SegmentSet) Set Result set of segments where the character appears.
 */
class AiRecognitionTaskFaceResultItem extends AbstractModel
{
    /**
     * @var string Unique ID of the person.
     */
    public $Id;

    /**
     * @var string Type of the person library, indicating which person library the recognized person comes from:
<li>Default: default person library;</li>
<li>UserDefine: user-defined character library.</li>
     */
    public $Type;

    /**
     * @var string Character name.
     */
    public $Name;

    /**
     * @var array Result set of segments where the character appears.
     */
    public $SegmentSet;

    /**
     * @param string $Id Unique ID of the person.
     * @param string $Type Type of the person library, indicating which person library the recognized person comes from:
<li>Default: default person library;</li>
<li>UserDefine: user-defined character library.</li>
     * @param string $Name Character name.
     * @param array $SegmentSet Result set of segments where the character appears.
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("SegmentSet",$param) and $param["SegmentSet"] !== null) {
            $this->SegmentSet = [];
            foreach ($param["SegmentSet"] as $key => $value){
                $obj = new AiRecognitionTaskFaceSegmentItem();
                $obj->deserialize($value);
                array_push($this->SegmentSet, $obj);
            }
        }
    }
}
