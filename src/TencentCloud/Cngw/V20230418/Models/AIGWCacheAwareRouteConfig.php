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
 * Cache-aware routing
 *
 * @method array getCandidates() Obtain <p>List of model services for prefix cache-aware routing.</p>
 * @method void setCandidates(array $Candidates) Set <p>List of model services for prefix cache-aware routing.</p>
 */
class AIGWCacheAwareRouteConfig extends AbstractModel
{
    /**
     * @var array <p>List of model services for prefix cache-aware routing.</p>
     */
    public $Candidates;

    /**
     * @param array $Candidates <p>List of model services for prefix cache-aware routing.</p>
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
        if (array_key_exists("Candidates",$param) and $param["Candidates"] !== null) {
            $this->Candidates = [];
            foreach ($param["Candidates"] as $key => $value){
                $obj = new AIGWCacheAwareRouteCandidate();
                $obj->deserialize($value);
                array_push($this->Candidates, $obj);
            }
        }
    }
}
