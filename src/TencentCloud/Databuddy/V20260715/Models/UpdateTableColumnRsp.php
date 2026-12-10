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
 * Response to modifying table field description.
 *
 * @method boolean getResult() Obtain Overall result. true indicates all operations succeeded.
 * @method void setResult(boolean $Result) Set Overall result. true indicates all operations succeeded.
 * @method array getFailedColumns() Obtain List of failed fields (in partial success scenarios). It is empty when all operations succeed.
 * @method void setFailedColumns(array $FailedColumns) Set List of failed fields (in partial success scenarios). It is empty when all operations succeed.
 */
class UpdateTableColumnRsp extends AbstractModel
{
    /**
     * @var boolean Overall result. true indicates all operations succeeded.
     */
    public $Result;

    /**
     * @var array List of failed fields (in partial success scenarios). It is empty when all operations succeed.
     */
    public $FailedColumns;

    /**
     * @param boolean $Result Overall result. true indicates all operations succeeded.
     * @param array $FailedColumns List of failed fields (in partial success scenarios). It is empty when all operations succeed.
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
        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("FailedColumns",$param) and $param["FailedColumns"] !== null) {
            $this->FailedColumns = [];
            foreach ($param["FailedColumns"] as $key => $value){
                $obj = new ColumnErrorMessages();
                $obj->deserialize($value);
                array_push($this->FailedColumns, $obj);
            }
        }
    }
}
