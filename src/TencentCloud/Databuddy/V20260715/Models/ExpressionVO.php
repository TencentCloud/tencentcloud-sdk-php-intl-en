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
 * Expression field
 *
 * @method string getColName() Obtain Field name
 * @method void setColName(string $ColName) Set Field name
 * @method string getColType() Obtain Field type
 * @method void setColType(string $ColType) Set Field type
 * @method string getExpression() Obtain Expression
 * @method void setExpression(string $Expression) Set Expression
 */
class ExpressionVO extends AbstractModel
{
    /**
     * @var string Field name
     */
    public $ColName;

    /**
     * @var string Field type
     */
    public $ColType;

    /**
     * @var string Expression
     */
    public $Expression;

    /**
     * @param string $ColName Field name
     * @param string $ColType Field type
     * @param string $Expression Expression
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
        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }
    }
}
