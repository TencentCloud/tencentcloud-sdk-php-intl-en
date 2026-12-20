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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Custom log fields in a real-time log shipping task. Fields support custom naming and value expression configuration. For details, see [Custom log field expressions]().
 *
 * @method string getName() Obtain <p>Custom log field name. It can contain 1 to 100 characters, including letters, digits, and underscores (_), and must start with a letter. The name must be unique.</p>
 * @method void setName(string $Name) Set <p>Custom log field name. It can contain 1 to 100 characters, including letters, digits, and underscores (_), and must start with a letter. The name must be unique.</p>
 * @method string getExpression() Obtain <p>Value expression of the custom log field. The expression can contain up to 4 KB of characters. For syntax details, see <a href="">Custom log field expressions</a>.</p>
 * @method void setExpression(string $Expression) Set <p>Value expression of the custom log field. The expression can contain up to 4 KB of characters. For syntax details, see <a href="">Custom log field expressions</a>.</p>
 * @method boolean getEnabled() Obtain <p>Whether to ship this field. If this parameter is not specified, the field is not shipped.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to ship this field. If this parameter is not specified, the field is not shipped.</p>
 */
class CustomExpressionField extends AbstractModel
{
    /**
     * @var string <p>Custom log field name. It can contain 1 to 100 characters, including letters, digits, and underscores (_), and must start with a letter. The name must be unique.</p>
     */
    public $Name;

    /**
     * @var string <p>Value expression of the custom log field. The expression can contain up to 4 KB of characters. For syntax details, see <a href="">Custom log field expressions</a>.</p>
     */
    public $Expression;

    /**
     * @var boolean <p>Whether to ship this field. If this parameter is not specified, the field is not shipped.</p>
     */
    public $Enabled;

    /**
     * @param string $Name <p>Custom log field name. It can contain 1 to 100 characters, including letters, digits, and underscores (_), and must start with a letter. The name must be unique.</p>
     * @param string $Expression <p>Value expression of the custom log field. The expression can contain up to 4 KB of characters. For syntax details, see <a href="">Custom log field expressions</a>.</p>
     * @param boolean $Enabled <p>Whether to ship this field. If this parameter is not specified, the field is not shipped.</p>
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

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
