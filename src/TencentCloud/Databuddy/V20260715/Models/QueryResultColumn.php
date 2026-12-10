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
 * Field information of SQL script execution results.
 *
 * @method string getColumnName() Obtain Field name.
 * @method void setColumnName(string $ColumnName) Set Field name.
 * @method string getColumnType() Obtain Field type
 * @method void setColumnType(string $ColumnType) Set Field type
 * @method string getComment() Obtain Field comment (optional)
 * @method void setComment(string $Comment) Set Field comment (optional)
 */
class QueryResultColumn extends AbstractModel
{
    /**
     * @var string Field name.
     */
    public $ColumnName;

    /**
     * @var string Field type
     */
    public $ColumnType;

    /**
     * @var string Field comment (optional)
     */
    public $Comment;

    /**
     * @param string $ColumnName Field name.
     * @param string $ColumnType Field type
     * @param string $Comment Field comment (optional)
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
        if (array_key_exists("ColumnName",$param) and $param["ColumnName"] !== null) {
            $this->ColumnName = $param["ColumnName"];
        }

        if (array_key_exists("ColumnType",$param) and $param["ColumnType"] !== null) {
            $this->ColumnType = $param["ColumnType"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
