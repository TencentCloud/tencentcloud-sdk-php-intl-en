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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * General result of resource creation.
 *
 * @method string getID() Obtain <p>Corresponding id value.</p>
 * @method void setID(string $ID) Set <p>Corresponding id value.</p>
 * @method boolean getSuccess() Obtain <p>Whether it is successful.</p>
 * @method void setSuccess(boolean $Success) Set <p>Whether it is successful.</p>
 * @method AIGWAISourceProbeInfo getProbe() Obtain <p>Connectivity retest result when the database source is created/modified.</p>
 * @method void setProbe(AIGWAISourceProbeInfo $Probe) Set <p>Connectivity retest result when the database source is created/modified.</p>
 */
class CNAPIGwCreateCommonResult extends AbstractModel
{
    /**
     * @var string <p>Corresponding id value.</p>
     */
    public $ID;

    /**
     * @var boolean <p>Whether it is successful.</p>
     */
    public $Success;

    /**
     * @var AIGWAISourceProbeInfo <p>Connectivity retest result when the database source is created/modified.</p>
     */
    public $Probe;

    /**
     * @param string $ID <p>Corresponding id value.</p>
     * @param boolean $Success <p>Whether it is successful.</p>
     * @param AIGWAISourceProbeInfo $Probe <p>Connectivity retest result when the database source is created/modified.</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Probe",$param) and $param["Probe"] !== null) {
            $this->Probe = new AIGWAISourceProbeInfo();
            $this->Probe->deserialize($param["Probe"]);
        }
    }
}
