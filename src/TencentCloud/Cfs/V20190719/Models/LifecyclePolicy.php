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
 * Lifecycle management policy information
 *
 * @method string getCreateTime() Obtain <p>Time when the lifecycle management policy was created.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Time when the lifecycle management policy was created.</p>
 * @method string getLifecyclePolicyID() Obtain <p>Lifecycle management policy ID.</p>
 * @method void setLifecyclePolicyID(string $LifecyclePolicyID) Set <p>Lifecycle management policy ID.</p>
 * @method string getLifecyclePolicyName() Obtain <p>Lifecycle management policy name.</p>
 * @method void setLifecyclePolicyName(string $LifecyclePolicyName) Set <p>Lifecycle management policy name.</p>
 * @method array getLifecycleRules() Obtain <p>List of management rules associated with the lifecycle management policy.</p>
 * @method void setLifecycleRules(array $LifecycleRules) Set <p>List of management rules associated with the lifecycle management policy.</p>
 * @method array getPaths() Obtain <p>List of absolute paths of directories associated with the lifecycle management policy.</p>
 * @method void setPaths(array $Paths) Set <p>List of absolute paths of directories associated with the lifecycle management policy.</p>
 */
class LifecyclePolicy extends AbstractModel
{
    /**
     * @var string <p>Time when the lifecycle management policy was created.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Lifecycle management policy ID.</p>
     */
    public $LifecyclePolicyID;

    /**
     * @var string <p>Lifecycle management policy name.</p>
     */
    public $LifecyclePolicyName;

    /**
     * @var array <p>List of management rules associated with the lifecycle management policy.</p>
     */
    public $LifecycleRules;

    /**
     * @var array <p>List of absolute paths of directories associated with the lifecycle management policy.</p>
     */
    public $Paths;

    /**
     * @param string $CreateTime <p>Time when the lifecycle management policy was created.</p>
     * @param string $LifecyclePolicyID <p>Lifecycle management policy ID.</p>
     * @param string $LifecyclePolicyName <p>Lifecycle management policy name.</p>
     * @param array $LifecycleRules <p>List of management rules associated with the lifecycle management policy.</p>
     * @param array $Paths <p>List of absolute paths of directories associated with the lifecycle management policy.</p>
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
        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("LifecyclePolicyID",$param) and $param["LifecyclePolicyID"] !== null) {
            $this->LifecyclePolicyID = $param["LifecyclePolicyID"];
        }

        if (array_key_exists("LifecyclePolicyName",$param) and $param["LifecyclePolicyName"] !== null) {
            $this->LifecyclePolicyName = $param["LifecyclePolicyName"];
        }

        if (array_key_exists("LifecycleRules",$param) and $param["LifecycleRules"] !== null) {
            $this->LifecycleRules = [];
            foreach ($param["LifecycleRules"] as $key => $value){
                $obj = new LifecycleRule();
                $obj->deserialize($value);
                array_push($this->LifecycleRules, $obj);
            }
        }

        if (array_key_exists("Paths",$param) and $param["Paths"] !== null) {
            $this->Paths = [];
            foreach ($param["Paths"] as $key => $value){
                $obj = new PathInfo();
                $obj->deserialize($value);
                array_push($this->Paths, $obj);
            }
        }
    }
}
