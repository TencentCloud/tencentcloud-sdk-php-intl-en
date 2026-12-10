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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * List partition policy.
 *
 * @method array getFiledNames() Obtain Partition field.
 * @method void setFiledNames(array $FiledNames) Set Partition field.
 * @method array getAssignments() Obtain Partition
 * @method void setAssignments(array $Assignments) Set Partition
 */
class ListPartitioning extends AbstractModel
{
    /**
     * @var array Partition field.
     */
    public $FiledNames;

    /**
     * @var array Partition
     */
    public $Assignments;

    /**
     * @param array $FiledNames Partition field.
     * @param array $Assignments Partition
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
        if (array_key_exists("FiledNames",$param) and $param["FiledNames"] !== null) {
            $this->FiledNames = $param["FiledNames"];
        }

        if (array_key_exists("Assignments",$param) and $param["Assignments"] !== null) {
            $this->Assignments = [];
            foreach ($param["Assignments"] as $key => $value){
                $obj = new ListPartition();
                $obj->deserialize($value);
                array_push($this->Assignments, $obj);
            }
        }
    }
}
