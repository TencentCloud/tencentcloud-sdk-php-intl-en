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
 * IsolateInstance request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method array getInstanceIdList() Obtain <p>Instance ID array, for example, [&quot;cynosdbbmysql-ins-asd&quot;,&quot;cynosdbmysql-ins-zxc&quot;]</p>
 * @method void setInstanceIdList(array $InstanceIdList) Set <p>Instance ID array, for example, [&quot;cynosdbbmysql-ins-asd&quot;,&quot;cynosdbmysql-ins-zxc&quot;]</p>
 * @method string getDbType() Obtain <p>This parameter is deprecated.</p>
 * @method void setDbType(string $DbType) Set <p>This parameter is deprecated.</p>
 * @method array getIsolateReasonTypes() Obtain <p>Reason type for instance return</p>
 * @method void setIsolateReasonTypes(array $IsolateReasonTypes) Set <p>Reason type for instance return</p>
 * @method string getIsolateReason() Obtain <p>Additional information about the instance return reason</p>
 * @method void setIsolateReason(string $IsolateReason) Set <p>Additional information about the instance return reason</p>
 * @method boolean getSaveBackup() Obtain <p>Retain backups</p>
 * @method void setSaveBackup(boolean $SaveBackup) Set <p>Retain backups</p>
 * @method boolean getImmediateRecycleRo() Obtain <p>Immediately and permanently delete the read-only instance</p>
 * @method void setImmediateRecycleRo(boolean $ImmediateRecycleRo) Set <p>Immediately and permanently delete the read-only instance</p>
 */
class IsolateInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var array <p>Instance ID array, for example, [&quot;cynosdbbmysql-ins-asd&quot;,&quot;cynosdbmysql-ins-zxc&quot;]</p>
     */
    public $InstanceIdList;

    /**
     * @var string <p>This parameter is deprecated.</p>
     */
    public $DbType;

    /**
     * @var array <p>Reason type for instance return</p>
     */
    public $IsolateReasonTypes;

    /**
     * @var string <p>Additional information about the instance return reason</p>
     */
    public $IsolateReason;

    /**
     * @var boolean <p>Retain backups</p>
     */
    public $SaveBackup;

    /**
     * @var boolean <p>Immediately and permanently delete the read-only instance</p>
     */
    public $ImmediateRecycleRo;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param array $InstanceIdList <p>Instance ID array, for example, [&quot;cynosdbbmysql-ins-asd&quot;,&quot;cynosdbmysql-ins-zxc&quot;]</p>
     * @param string $DbType <p>This parameter is deprecated.</p>
     * @param array $IsolateReasonTypes <p>Reason type for instance return</p>
     * @param string $IsolateReason <p>Additional information about the instance return reason</p>
     * @param boolean $SaveBackup <p>Retain backups</p>
     * @param boolean $ImmediateRecycleRo <p>Immediately and permanently delete the read-only instance</p>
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

        if (array_key_exists("InstanceIdList",$param) and $param["InstanceIdList"] !== null) {
            $this->InstanceIdList = $param["InstanceIdList"];
        }

        if (array_key_exists("DbType",$param) and $param["DbType"] !== null) {
            $this->DbType = $param["DbType"];
        }

        if (array_key_exists("IsolateReasonTypes",$param) and $param["IsolateReasonTypes"] !== null) {
            $this->IsolateReasonTypes = $param["IsolateReasonTypes"];
        }

        if (array_key_exists("IsolateReason",$param) and $param["IsolateReason"] !== null) {
            $this->IsolateReason = $param["IsolateReason"];
        }

        if (array_key_exists("SaveBackup",$param) and $param["SaveBackup"] !== null) {
            $this->SaveBackup = $param["SaveBackup"];
        }

        if (array_key_exists("ImmediateRecycleRo",$param) and $param["ImmediateRecycleRo"] !== null) {
            $this->ImmediateRecycleRo = $param["ImmediateRecycleRo"];
        }
    }
}
