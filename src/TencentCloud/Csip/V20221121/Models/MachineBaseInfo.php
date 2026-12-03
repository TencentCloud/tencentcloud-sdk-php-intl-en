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
 * Machine basic information
 *
 * @method integer getAppId() Obtain <p>Account AppID.</p>
 * @method void setAppId(integer $AppId) Set <p>Account AppID.</p>
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getInstanceName() Obtain <p>Instance name.</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name.</p>
 * @method string getOsInfo() Obtain <p>Operating system information.</p>
 * @method void setOsInfo(string $OsInfo) Set <p>Operating system information.</p>
 * @method string getPrivateIP() Obtain <p>Private IP address.</p>
 * @method void setPrivateIP(string $PrivateIP) Set <p>Private IP address.</p>
 * @method string getQuuid() Obtain <p>Host unique identifier</p>
 * @method void setQuuid(string $Quuid) Set <p>Host unique identifier</p>
 * @method string getWanIp() Obtain <p>Public network IP</p>
 * @method void setWanIp(string $WanIp) Set <p>Public network IP</p>
 */
class MachineBaseInfo extends AbstractModel
{
    /**
     * @var integer <p>Account AppID.</p>
     */
    public $AppId;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceName;

    /**
     * @var string <p>Operating system information.</p>
     */
    public $OsInfo;

    /**
     * @var string <p>Private IP address.</p>
     */
    public $PrivateIP;

    /**
     * @var string <p>Host unique identifier</p>
     */
    public $Quuid;

    /**
     * @var string <p>Public network IP</p>
     */
    public $WanIp;

    /**
     * @param integer $AppId <p>Account AppID.</p>
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $InstanceName <p>Instance name.</p>
     * @param string $OsInfo <p>Operating system information.</p>
     * @param string $PrivateIP <p>Private IP address.</p>
     * @param string $Quuid <p>Host unique identifier</p>
     * @param string $WanIp <p>Public network IP</p>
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

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("OsInfo",$param) and $param["OsInfo"] !== null) {
            $this->OsInfo = $param["OsInfo"];
        }

        if (array_key_exists("PrivateIP",$param) and $param["PrivateIP"] !== null) {
            $this->PrivateIP = $param["PrivateIP"];
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("WanIp",$param) and $param["WanIp"] !== null) {
            $this->WanIp = $param["WanIp"];
        }
    }
}
