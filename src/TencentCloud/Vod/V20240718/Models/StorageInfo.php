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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Storage information of the professional edition application.
 *
 * @method string getBucketId() Obtain Bucket ID.
 * @method void setBucketId(string $BucketId) Set Bucket ID.
 * @method string getStorageName() Obtain Storage name.
 * @method void setStorageName(string $StorageName) Set Storage name.
 * @method string getStorageRegion() Obtain Storage region.
 * @method void setStorageRegion(string $StorageRegion) Set Storage region.
 * @method string getInternetAccessDomainStatus() Obtain Storage state of the public network origin server access domain. Valid values:
<li>ONLINE: in effect;</li>
<li>DEPLOYING: Deployment in progress.</li>
 * @method void setInternetAccessDomainStatus(string $InternetAccessDomainStatus) Set Storage state of the public network origin server access domain. Valid values:
<li>ONLINE: in effect;</li>
<li>DEPLOYING: Deployment in progress.</li>
 * @method string getInternetAccessDomain() Obtain Access domain of the public network origin server.
 * @method void setInternetAccessDomain(string $InternetAccessDomain) Set Access domain of the public network origin server.
 * @method string getCreateTime() Obtain Creation time of the storage.
 * @method void setCreateTime(string $CreateTime) Set Creation time of the storage.
 */
class StorageInfo extends AbstractModel
{
    /**
     * @var string Bucket ID.
     */
    public $BucketId;

    /**
     * @var string Storage name.
     */
    public $StorageName;

    /**
     * @var string Storage region.
     */
    public $StorageRegion;

    /**
     * @var string Storage state of the public network origin server access domain. Valid values:
<li>ONLINE: in effect;</li>
<li>DEPLOYING: Deployment in progress.</li>
     */
    public $InternetAccessDomainStatus;

    /**
     * @var string Access domain of the public network origin server.
     */
    public $InternetAccessDomain;

    /**
     * @var string Creation time of the storage.
     */
    public $CreateTime;

    /**
     * @param string $BucketId Bucket ID.
     * @param string $StorageName Storage name.
     * @param string $StorageRegion Storage region.
     * @param string $InternetAccessDomainStatus Storage state of the public network origin server access domain. Valid values:
<li>ONLINE: in effect;</li>
<li>DEPLOYING: Deployment in progress.</li>
     * @param string $InternetAccessDomain Access domain of the public network origin server.
     * @param string $CreateTime Creation time of the storage.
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
        if (array_key_exists("BucketId",$param) and $param["BucketId"] !== null) {
            $this->BucketId = $param["BucketId"];
        }

        if (array_key_exists("StorageName",$param) and $param["StorageName"] !== null) {
            $this->StorageName = $param["StorageName"];
        }

        if (array_key_exists("StorageRegion",$param) and $param["StorageRegion"] !== null) {
            $this->StorageRegion = $param["StorageRegion"];
        }

        if (array_key_exists("InternetAccessDomainStatus",$param) and $param["InternetAccessDomainStatus"] !== null) {
            $this->InternetAccessDomainStatus = $param["InternetAccessDomainStatus"];
        }

        if (array_key_exists("InternetAccessDomain",$param) and $param["InternetAccessDomain"] !== null) {
            $this->InternetAccessDomain = $param["InternetAccessDomain"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
