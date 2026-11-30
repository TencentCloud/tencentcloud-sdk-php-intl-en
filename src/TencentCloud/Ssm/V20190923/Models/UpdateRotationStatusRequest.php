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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateRotationStatus request structure.
 *
 * @method string getSecretName() Obtain Name of the cloud product credential.
 * @method void setSecretName(string $SecretName) Set Name of the cloud product credential.
 * @method boolean getEnableRotation() Obtain Indicates whether rotation is enabled.
true -- rotation is enabled;
false -- rotation is disabled.
 * @method void setEnableRotation(boolean $EnableRotation) Set Indicates whether rotation is enabled.
true -- rotation is enabled;
false -- rotation is disabled.
 * @method integer getFrequency() Obtain Rotation period in days. Valid range: 30 to 365.
 * @method void setFrequency(integer $Frequency) Set Rotation period in days. Valid range: 30 to 365.
 * @method string getRotationBeginTime() Obtain User-defined expected rotation start time in the format of 2006-01-02 15:04:05.
If EnableRotation is true and RotationBeginTime is not specified, the current time is used by default.
 * @method void setRotationBeginTime(string $RotationBeginTime) Set User-defined expected rotation start time in the format of 2006-01-02 15:04:05.
If EnableRotation is true and RotationBeginTime is not specified, the current time is used by default.
 */
class UpdateRotationStatusRequest extends AbstractModel
{
    /**
     * @var string Name of the cloud product credential.
     */
    public $SecretName;

    /**
     * @var boolean Indicates whether rotation is enabled.
true -- rotation is enabled;
false -- rotation is disabled.
     */
    public $EnableRotation;

    /**
     * @var integer Rotation period in days. Valid range: 30 to 365.
     */
    public $Frequency;

    /**
     * @var string User-defined expected rotation start time in the format of 2006-01-02 15:04:05.
If EnableRotation is true and RotationBeginTime is not specified, the current time is used by default.
     */
    public $RotationBeginTime;

    /**
     * @param string $SecretName Name of the cloud product credential.
     * @param boolean $EnableRotation Indicates whether rotation is enabled.
true -- rotation is enabled;
false -- rotation is disabled.
     * @param integer $Frequency Rotation period in days. Valid range: 30 to 365.
     * @param string $RotationBeginTime User-defined expected rotation start time in the format of 2006-01-02 15:04:05.
If EnableRotation is true and RotationBeginTime is not specified, the current time is used by default.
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
        if (array_key_exists("SecretName",$param) and $param["SecretName"] !== null) {
            $this->SecretName = $param["SecretName"];
        }

        if (array_key_exists("EnableRotation",$param) and $param["EnableRotation"] !== null) {
            $this->EnableRotation = $param["EnableRotation"];
        }

        if (array_key_exists("Frequency",$param) and $param["Frequency"] !== null) {
            $this->Frequency = $param["Frequency"];
        }

        if (array_key_exists("RotationBeginTime",$param) and $param["RotationBeginTime"] !== null) {
            $this->RotationBeginTime = $param["RotationBeginTime"];
        }
    }
}
