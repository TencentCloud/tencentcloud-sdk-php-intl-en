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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Projects bound to the database.
 *
 * @method string getBindingId() Obtain <p>Binding record ID.</p>
 * @method void setBindingId(string $BindingId) Set <p>Binding record ID.</p>
 * @method string getProjectId() Obtain <p>Project ID.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID.</p>
 * @method string getAlias() Obtain <p>Environment variable prefix.</p>
 * @method void setAlias(string $Alias) Set <p>Environment variable prefix.</p>
 * @method string getCreatedOn() Obtain <p>Binding time in ISO 8601 format.</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Binding time in ISO 8601 format.</p>
 */
class DatabaseBinding extends AbstractModel
{
    /**
     * @var string <p>Binding record ID.</p>
     */
    public $BindingId;

    /**
     * @var string <p>Project ID.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Environment variable prefix.</p>
     */
    public $Alias;

    /**
     * @var string <p>Binding time in ISO 8601 format.</p>
     */
    public $CreatedOn;

    /**
     * @param string $BindingId <p>Binding record ID.</p>
     * @param string $ProjectId <p>Project ID.</p>
     * @param string $Alias <p>Environment variable prefix.</p>
     * @param string $CreatedOn <p>Binding time in ISO 8601 format.</p>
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
        if (array_key_exists("BindingId",$param) and $param["BindingId"] !== null) {
            $this->BindingId = $param["BindingId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }
    }
}
