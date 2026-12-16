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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SetInstanceServerlessQuota request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method array getServerlessQuotaConfigs() Obtain <p>SLS specification configuration of the instance.</p>
 * @method void setServerlessQuotaConfigs(array $ServerlessQuotaConfigs) Set <p>SLS specification configuration of the instance.</p>
 */
class SetInstanceServerlessQuotaRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var array <p>SLS specification configuration of the instance.</p>
     */
    public $ServerlessQuotaConfigs;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param array $ServerlessQuotaConfigs <p>SLS specification configuration of the instance.</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("ServerlessQuotaConfigs",$param) and $param["ServerlessQuotaConfigs"] !== null) {
            $this->ServerlessQuotaConfigs = [];
            foreach ($param["ServerlessQuotaConfigs"] as $key => $value){
                $obj = new ServerlessQuotaConfig();
                $obj->deserialize($value);
                array_push($this->ServerlessQuotaConfigs, $obj);
            }
        }
    }
}
