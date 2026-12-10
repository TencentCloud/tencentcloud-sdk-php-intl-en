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
 * YAML operation details
 *
 * @method string getName() Obtain Name.
 * @method void setName(string $Name) Set Name.
 * @method string getItemType() Obtain Type.
 * @method void setItemType(string $ItemType) Set Type.
 * @method string getOperationType() Obtain Operation.
 * @method void setOperationType(string $OperationType) Set Operation.
 * @method boolean getSuccess() Obtain Successful Request
 * @method void setSuccess(boolean $Success) Set Successful Request
 * @method string getErrorMessage() Obtain Error.
 * @method void setErrorMessage(string $ErrorMessage) Set Error.
 * @method string getId() Obtain ID
 * @method void setId(string $Id) Set ID
 */
class YamlDetail extends AbstractModel
{
    /**
     * @var string Name.
     */
    public $Name;

    /**
     * @var string Type.
     */
    public $ItemType;

    /**
     * @var string Operation.
     */
    public $OperationType;

    /**
     * @var boolean Successful Request
     */
    public $Success;

    /**
     * @var string Error.
     */
    public $ErrorMessage;

    /**
     * @var string ID
     */
    public $Id;

    /**
     * @param string $Name Name.
     * @param string $ItemType Type.
     * @param string $OperationType Operation.
     * @param boolean $Success Successful Request
     * @param string $ErrorMessage Error.
     * @param string $Id ID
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

        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }
    }
}
