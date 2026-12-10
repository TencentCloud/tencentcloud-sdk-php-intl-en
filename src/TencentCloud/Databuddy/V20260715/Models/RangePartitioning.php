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
 * Range partition policy
 *
 * @method string getFieldName() Obtain Partition field
 * @method void setFieldName(string $FieldName) Set Partition field
 * @method array getAssignments() Obtain Partition
 * @method void setAssignments(array $Assignments) Set Partition
 */
class RangePartitioning extends AbstractModel
{
    /**
     * @var string Partition field
     */
    public $FieldName;

    /**
     * @var array Partition
     */
    public $Assignments;

    /**
     * @param string $FieldName Partition field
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
        if (array_key_exists("FieldName",$param) and $param["FieldName"] !== null) {
            $this->FieldName = $param["FieldName"];
        }

        if (array_key_exists("Assignments",$param) and $param["Assignments"] !== null) {
            $this->Assignments = [];
            foreach ($param["Assignments"] as $key => $value){
                $obj = new RangePartition();
                $obj->deserialize($value);
                array_push($this->Assignments, $obj);
            }
        }
    }
}
