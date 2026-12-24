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
 * Result of deleting a custom guardrail policy.
 *
 * @method boolean getSuccess() Obtain <p>Whether plugin projection cleanup is completed and the policy is deleted. If false, the policy is retained for retry, and FailedResources should be checked.</p>
 * @method void setSuccess(boolean $Success) Set <p>Whether plugin projection cleanup is completed and the policy is deleted. If false, the policy is retained for retry, and FailedResources should be checked.</p>
 * @method array getFailedResources() Obtain <p>Business resources that failed projection cleanup.</p>
 * @method void setFailedResources(array $FailedResources) Set <p>Business resources that failed projection cleanup.</p>
 */
class DeleteAIGWCustomGuardrailPolicyResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether plugin projection cleanup is completed and the policy is deleted. If false, the policy is retained for retry, and FailedResources should be checked.</p>
     */
    public $Success;

    /**
     * @var array <p>Business resources that failed projection cleanup.</p>
     */
    public $FailedResources;

    /**
     * @param boolean $Success <p>Whether plugin projection cleanup is completed and the policy is deleted. If false, the policy is retained for retry, and FailedResources should be checked.</p>
     * @param array $FailedResources <p>Business resources that failed projection cleanup.</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("FailedResources",$param) and $param["FailedResources"] !== null) {
            $this->FailedResources = [];
            foreach ($param["FailedResources"] as $key => $value){
                $obj = new CustomGuardrailSyncFailure();
                $obj->deserialize($value);
                array_push($this->FailedResources, $obj);
            }
        }
    }
}
