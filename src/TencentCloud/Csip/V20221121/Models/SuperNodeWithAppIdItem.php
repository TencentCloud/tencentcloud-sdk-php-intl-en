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
 * Super Node Unique ID
 *
 * @method integer getAppId() Obtain <p>User ID</p>
 * @method void setAppId(integer $AppId) Set <p>User ID</p>
 * @method string getNodeUniqueID() Obtain <p>Unique ID of the super node</p>
 * @method void setNodeUniqueID(string $NodeUniqueID) Set <p>Unique ID of the super node</p>
 */
class SuperNodeWithAppIdItem extends AbstractModel
{
    /**
     * @var integer <p>User ID</p>
     */
    public $AppId;

    /**
     * @var string <p>Unique ID of the super node</p>
     */
    public $NodeUniqueID;

    /**
     * @param integer $AppId <p>User ID</p>
     * @param string $NodeUniqueID <p>Unique ID of the super node</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("NodeUniqueID",$param) and $param["NodeUniqueID"] !== null) {
            $this->NodeUniqueID = $param["NodeUniqueID"];
        }
    }
}
