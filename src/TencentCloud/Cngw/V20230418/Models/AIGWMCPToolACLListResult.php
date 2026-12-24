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
 * ACL status of all tools under the AI gateway mcp server.
 *
 * @method string getACLType() Obtain <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method void setACLType(string $ACLType) Set <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method array getDataList() Obtain <p>Data list.</p>
 * @method void setDataList(array $DataList) Set <p>Data list.</p>
 * @method integer getTotalCount() Obtain <p>Count.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Count.</p>
 */
class AIGWMCPToolACLListResult extends AbstractModel
{
    /**
     * @var string <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
     */
    public $ACLType;

    /**
     * @var array <p>Data list.</p>
     */
    public $DataList;

    /**
     * @var integer <p>Count.</p>
     */
    public $TotalCount;

    /**
     * @param string $ACLType <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
     * @param array $DataList <p>Data list.</p>
     * @param integer $TotalCount <p>Count.</p>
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
        if (array_key_exists("ACLType",$param) and $param["ACLType"] !== null) {
            $this->ACLType = $param["ACLType"];
        }

        if (array_key_exists("DataList",$param) and $param["DataList"] !== null) {
            $this->DataList = [];
            foreach ($param["DataList"] as $key => $value){
                $obj = new AIGWMCPToolACLItem();
                $obj->deserialize($value);
                array_push($this->DataList, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
