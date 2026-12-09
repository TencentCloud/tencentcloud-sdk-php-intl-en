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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Description of tag pairs bound when creating a resource workspace.
 *
 * @method string getResourceType() Obtain Resource Type Associated with Tag
 * @method void setResourceType(string $ResourceType) Set Resource Type Associated with Tag
 * @method array getTags() Obtain List of Tag Pairs
 * @method void setTags(array $Tags) Set List of Tag Pairs
 */
class TagSpecification extends AbstractModel
{
    /**
     * @var string Resource Type Associated with Tag
     */
    public $ResourceType;

    /**
     * @var array List of Tag Pairs
     */
    public $Tags;

    /**
     * @param string $ResourceType Resource Type Associated with Tag
     * @param array $Tags List of Tag Pairs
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
