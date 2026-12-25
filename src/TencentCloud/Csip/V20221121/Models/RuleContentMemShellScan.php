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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Memory trojan scan allowlist rule content: regular expressions for 5 matching fields (empty means the field is not restricted), fields are combined by LogicalSymbol; at least one must be filled in.
 *
 * @method integer getLogicalSymbol() Obtain <p>Logical operator for memory trojan scan rule matching fields</p><p>Valid values:</p><ul><li>0: and, all filled regular expressions must be matched</li><li>1: or, any filled regular expression must be matched</li></ul>
 * @method void setLogicalSymbol(integer $LogicalSymbol) Set <p>Logical operator for memory trojan scan rule matching fields</p><p>Valid values:</p><ul><li>0: and, all filled regular expressions must be matched</li><li>1: or, any filled regular expression must be matched</li></ul>
 * @method string getClassNameRegexp() Obtain <p>Regular expression for class name matching</p>
 * @method void setClassNameRegexp(string $ClassNameRegexp) Set <p>Regular expression for class name matching</p>
 * @method string getSuperClassNameRegexp() Obtain <p>Regular expression for parent class name matching</p>
 * @method void setSuperClassNameRegexp(string $SuperClassNameRegexp) Set <p>Regular expression for parent class name matching</p>
 * @method string getInterfacesRegexp() Obtain <p>Regular expression for inherited interface matching</p>
 * @method void setInterfacesRegexp(string $InterfacesRegexp) Set <p>Regular expression for inherited interface matching</p>
 * @method string getAnnotationsRegexp() Obtain <p>Regular expression for annotation matching</p>
 * @method void setAnnotationsRegexp(string $AnnotationsRegexp) Set <p>Regular expression for annotation matching</p>
 * @method string getLoaderClassNameRegexp() Obtain <p>Class loader to which it belongs</p>
 * @method void setLoaderClassNameRegexp(string $LoaderClassNameRegexp) Set <p>Class loader to which it belongs</p>
 */
class RuleContentMemShellScan extends AbstractModel
{
    /**
     * @var integer <p>Logical operator for memory trojan scan rule matching fields</p><p>Valid values:</p><ul><li>0: and, all filled regular expressions must be matched</li><li>1: or, any filled regular expression must be matched</li></ul>
     */
    public $LogicalSymbol;

    /**
     * @var string <p>Regular expression for class name matching</p>
     */
    public $ClassNameRegexp;

    /**
     * @var string <p>Regular expression for parent class name matching</p>
     */
    public $SuperClassNameRegexp;

    /**
     * @var string <p>Regular expression for inherited interface matching</p>
     */
    public $InterfacesRegexp;

    /**
     * @var string <p>Regular expression for annotation matching</p>
     */
    public $AnnotationsRegexp;

    /**
     * @var string <p>Class loader to which it belongs</p>
     */
    public $LoaderClassNameRegexp;

    /**
     * @param integer $LogicalSymbol <p>Logical operator for memory trojan scan rule matching fields</p><p>Valid values:</p><ul><li>0: and, all filled regular expressions must be matched</li><li>1: or, any filled regular expression must be matched</li></ul>
     * @param string $ClassNameRegexp <p>Regular expression for class name matching</p>
     * @param string $SuperClassNameRegexp <p>Regular expression for parent class name matching</p>
     * @param string $InterfacesRegexp <p>Regular expression for inherited interface matching</p>
     * @param string $AnnotationsRegexp <p>Regular expression for annotation matching</p>
     * @param string $LoaderClassNameRegexp <p>Class loader to which it belongs</p>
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
        if (array_key_exists("LogicalSymbol",$param) and $param["LogicalSymbol"] !== null) {
            $this->LogicalSymbol = $param["LogicalSymbol"];
        }

        if (array_key_exists("ClassNameRegexp",$param) and $param["ClassNameRegexp"] !== null) {
            $this->ClassNameRegexp = $param["ClassNameRegexp"];
        }

        if (array_key_exists("SuperClassNameRegexp",$param) and $param["SuperClassNameRegexp"] !== null) {
            $this->SuperClassNameRegexp = $param["SuperClassNameRegexp"];
        }

        if (array_key_exists("InterfacesRegexp",$param) and $param["InterfacesRegexp"] !== null) {
            $this->InterfacesRegexp = $param["InterfacesRegexp"];
        }

        if (array_key_exists("AnnotationsRegexp",$param) and $param["AnnotationsRegexp"] !== null) {
            $this->AnnotationsRegexp = $param["AnnotationsRegexp"];
        }

        if (array_key_exists("LoaderClassNameRegexp",$param) and $param["LoaderClassNameRegexp"] !== null) {
            $this->LoaderClassNameRegexp = $param["LoaderClassNameRegexp"];
        }
    }
}
