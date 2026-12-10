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
 * Brief field information, used when batch modifying table field descriptions.
 *
 * @method string getName() Obtain Field name.
 * @method void setName(string $Name) Set Field name.
 * @method string getType() Obtain Field type
 * @method void setType(string $Type) Set Field type
 * @method string getComment() Obtain Description configuration
 * @method void setComment(string $Comment) Set Description configuration
 */
class ColumnBrief extends AbstractModel
{
    /**
     * @var string Field name.
     */
    public $Name;

    /**
     * @var string Field type
     */
    public $Type;

    /**
     * @var string Description configuration
     */
    public $Comment;

    /**
     * @param string $Name Field name.
     * @param string $Type Field type
     * @param string $Comment Description configuration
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
