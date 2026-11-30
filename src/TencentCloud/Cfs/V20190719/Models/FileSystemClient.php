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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * File System Client Information
 *
 * @method string getCfsVip() Obtain File System IP Address
 * @method void setCfsVip(string $CfsVip) Set File System IP Address
 * @method string getClientIp() Obtain Client IP Address
 * @method void setClientIp(string $ClientIp) Set Client IP Address
 * @method string getVpcId() Obtain VPCID That File System Belongs to
 * @method void setVpcId(string $VpcId) Set VPCID That File System Belongs to
 * @method string getZone() Obtain AZ name, for example, ap-beijing-1. For more information, see [Overview](https://www.tencentcloud.com/document/api/582/38144?from_cn_redirect=1).
 * @method void setZone(string $Zone) Set AZ name, for example, ap-beijing-1. For more information, see [Overview](https://www.tencentcloud.com/document/api/582/38144?from_cn_redirect=1).
 * @method string getZoneName() Obtain AZ Chinese name.
 * @method void setZoneName(string $ZoneName) Set AZ Chinese name.
 * @method string getMountDirectory() Obtain Path Information About File System Mounted to the Client
 * @method void setMountDirectory(string $MountDirectory) Set Path Information About File System Mounted to the Client
 */
class FileSystemClient extends AbstractModel
{
    /**
     * @var string File System IP Address
     */
    public $CfsVip;

    /**
     * @var string Client IP Address
     */
    public $ClientIp;

    /**
     * @var string VPCID That File System Belongs to
     */
    public $VpcId;

    /**
     * @var string AZ name, for example, ap-beijing-1. For more information, see [Overview](https://www.tencentcloud.com/document/api/582/38144?from_cn_redirect=1).
     */
    public $Zone;

    /**
     * @var string AZ Chinese name.
     */
    public $ZoneName;

    /**
     * @var string Path Information About File System Mounted to the Client
     */
    public $MountDirectory;

    /**
     * @param string $CfsVip File System IP Address
     * @param string $ClientIp Client IP Address
     * @param string $VpcId VPCID That File System Belongs to
     * @param string $Zone AZ name, for example, ap-beijing-1. For more information, see [Overview](https://www.tencentcloud.com/document/api/582/38144?from_cn_redirect=1).
     * @param string $ZoneName AZ Chinese name.
     * @param string $MountDirectory Path Information About File System Mounted to the Client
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
        if (array_key_exists("CfsVip",$param) and $param["CfsVip"] !== null) {
            $this->CfsVip = $param["CfsVip"];
        }

        if (array_key_exists("ClientIp",$param) and $param["ClientIp"] !== null) {
            $this->ClientIp = $param["ClientIp"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("ZoneName",$param) and $param["ZoneName"] !== null) {
            $this->ZoneName = $param["ZoneName"];
        }

        if (array_key_exists("MountDirectory",$param) and $param["MountDirectory"] !== null) {
            $this->MountDirectory = $param["MountDirectory"];
        }
    }
}
